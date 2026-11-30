<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeniusPayService
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $apiSecret;
    protected ?string $webhookSecret;
    protected bool $sandbox;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.geniuspay.base_url', 'https://geniuspay.ci/api/v1/merchant'), '/');
        $this->apiKey = trim((string) config('services.geniuspay.api_key'));
        $this->apiSecret = trim((string) config('services.geniuspay.api_secret'));
        $this->webhookSecret = config('services.geniuspay.webhook_secret') ? trim((string) config('services.geniuspay.webhook_secret')) : null;
        $this->sandbox = (bool) config('services.geniuspay.sandbox', true);
    }

    /**
     * Initier un paiement GeniusPay et obtenir l'URL de checkout hébergée.
     *
     * @param array{
     *     amount: int,
     *     customer_name: string,
     *     customer_phone?: ?string,
     *     customer_email?: ?string,
     *     description?: ?string,
     *     success_url: string,
     *     error_url: string
     * } $data
     * @return array{
     *     success: bool,
     *     checkout_url?: string,
     *     reference?: string,
     *     id?: int|string,
     *     message?: string,
     *     raw?: array
     * }
     */
    public function createPayment(array $data): array
    {
        $payload = [
            'amount' => (int) $data['amount'],
            'currency' => 'XOF',
            'description' => $data['description'] ?? 'Offrande d\'intention de messe',
            'customer' => [
                'name' => $data['customer_name'],
                'email' => !empty($data['customer_email']) ? $data['customer_email'] : null,
                'phone' => !empty($data['customer_phone']) ? $data['customer_phone'] : null,
            ],
            'success_url' => $data['success_url'],
            'error_url' => $data['error_url'],
        ];

        try {
            $client = Http::timeout(30);
            if ($this->sandbox || app()->environment('local', 'testing')) {
                $client = $client->withoutVerifying();
            }

            $response = $client->withHeaders([
                'X-API-Key' => $this->apiKey,
                'X-API-Secret' => $this->apiSecret,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
            ->post($this->baseUrl . '/payments', $payload);

            $result = $response->json();

            if ($response->successful() && !empty($result['success']) && !empty($result['data']['checkout_url'])) {
                return [
                    'success' => true,
                    'checkout_url' => $result['data']['checkout_url'],
                    'reference' => $result['data']['reference'] ?? null,
                    'id' => $result['data']['id'] ?? null,
                    'raw' => $result,
                ];
            }

            Log::error('GeniusPay payment creation failed', [
                'status' => $response->status(),
                'payload' => $payload,
                'response' => $result ?? $response->body(),
            ]);

            return [
                'success' => false,
                'message' => $result['message'] ?? 'Impossible d\'initialiser le paiement GeniusPay.',
                'raw' => $result,
            ];
        } catch (\Throwable $e) {
            Log::error('GeniusPay payment exception: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'Une erreur de communication est survenue avec la passerelle de paiement: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Récupérer les détails d'un paiement via sa référence unique.
     *
     * @param string $reference
     * @return array|null
     */
    public function getPayment(string $reference): ?array
    {
        try {
            $client = Http::timeout(20);
            if ($this->sandbox || app()->environment('local', 'testing')) {
                $client = $client->withoutVerifying();
            }

            $response = $client->withHeaders([
                'X-API-Key' => $this->apiKey,
                'X-API-Secret' => $this->apiSecret,
                'Accept' => 'application/json',
            ])
            ->get($this->baseUrl . '/payments/' . urlencode($reference));

            if ($response->successful()) {
                $data = $response->json();
                return $data['data'] ?? null;
            }

            Log::warning('GeniusPay getPayment failed', [
                'reference' => $reference,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        } catch (\Throwable $e) {
            Log::error('GeniusPay getPayment exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Vérifier la signature d'un webhook GeniusPay.
     */
    public function verifyWebhookSignature(string $rawPayload, ?string $signature, ?string $timestamp = null): bool
    {
        if (empty($this->webhookSecret)) {
            // Si aucun secret n'est configuré en sandbox, on accepte avec un log d'avertissement
            Log::info('GeniusPay webhook received without webhook_secret configured.');
            return true;
        }

        if (empty($signature)) {
            return false;
        }

        // Signature HMAC-SHA256
        $expectedSignature = hash_hmac('sha256', $rawPayload, $this->webhookSecret);
        return hash_equals($expectedSignature, $signature);
    }
}
