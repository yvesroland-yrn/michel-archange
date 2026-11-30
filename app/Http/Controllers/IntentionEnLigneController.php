<?php

namespace App\Http\Controllers;

use App\Models\Intention;
use App\Services\GeniusPayService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class IntentionEnLigneController extends Controller
{
    /**
     * Afficher le formulaire de demande d'intention de messe en ligne.
     */
    public function create()
    {
        return view('pages.intention-en-ligne', [
            'types' => Intention::TYPES,
            'creneaux' => Intention::JOURS_MESSE_DETAILLES,
        ]);
    }

    /**
     * Enregistrer l'intention et initier le paiement GeniusPay.
     */
    public function store(Request $request, GeniusPayService $geniusPay)
    {
        $validated = $request->validate([
            'demandeur' => ['required', 'string', 'max:255'],
            'telephone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'type' => ['required', 'in:' . implode(',', array_keys(Intention::TYPES))],
            'intention' => ['required', 'string', 'max:5000'],
            'date_messe' => ['required', 'date', 'after_or_equal:today'],
            'jour_messe_detaille' => ['nullable', 'in:' . implode(',', array_keys(Intention::JOURS_MESSE_DETAILLES))],
            'offrande' => ['required', 'integer', 'min:3000'],
        ], [
            'demandeur.required' => 'Veuillez renseigner votre nom complet.',
            'telephone.required' => 'Le numéro de téléphone est obligatoire pour le suivi de votre intention.',
            'type.required' => 'Veuillez sélectionner le type d\'intention.',
            'intention.required' => 'Veuillez saisir le texte de votre intention de prière.',
            'date_messe.required' => 'Veuillez indiquer la date souhaitée.',
            'date_messe.after_or_equal' => 'La date souhaitée ne peut pas être dans le passé.',
            'offrande.required' => 'Veuillez indiquer le montant de votre offrande.',
            'offrande.min' => 'Le montant minimum de l\'offrande est de 3 000 FCFA.',
        ]);

        // Déterminer le jour de messe (samedi ou dimanche) si un créneau détaillé est fourni
        $jourMesse = null;
        if (!empty($validated['jour_messe_detaille'])) {
            $jourMesse = str_starts_with($validated['jour_messe_detaille'], 'dimanche') ? 'dimanche' : $validated['jour_messe_detaille'];
        }

        $dateMesseObj = \Carbon\Carbon::parse($validated['date_messe']);
        $numeroSemaine = $dateMesseObj->format('o-\WW');

        // Générer le numéro de reçu et le token d'accès sécurisé
        $recuNumero = Intention::prochainRecu();
        $recuToken = Intention::genererRecuToken();

        // Enregistrer l'intention en attente de paiement
        $intention = Intention::create([
            'demandeur' => $validated['demandeur'],
            'telephone' => $validated['telephone'],
            'email' => $validated['email'] ?? null,
            'type' => $validated['type'],
            'intention' => $validated['intention'],
            'offrande' => (int) $validated['offrande'],
            'date_messe' => $validated['date_messe'],
            'jour_messe' => $jourMesse,
            'jour_messe_detaille' => $validated['jour_messe_detaille'] ?? null,
            'numero_semaine' => $numeroSemaine,
            'statut' => 'en_attente',
            'origine' => 'en_ligne',
            'paiement_statut' => 'en_attente',
            'recu_numero' => $recuNumero,
            'recu_token' => $recuToken,
            'user_id' => null,
        ]);

        // Préparer les URLs de callback GeniusPay
        $successUrl = route('intentions.en-ligne.succes', ['token' => $intention->recu_token]);
        $errorUrl = route('intentions.en-ligne.annuler', ['token' => $intention->recu_token]);

        $description = sprintf(
            'Messe %s - %s (Reçu %s)',
            $intention->type_libelle,
            $intention->demandeur,
            $intention->recu_numero
        );

        // Appel à l'agrégateur GeniusPay
        $paymentResult = $geniusPay->createPayment([
            'amount' => $intention->offrande,
            'customer_name' => $intention->demandeur,
            'customer_phone' => $intention->telephone,
            'customer_email' => $intention->email,
            'description' => $description,
            'success_url' => $successUrl,
            'error_url' => $errorUrl,
        ]);

        if (!$paymentResult['success'] || empty($paymentResult['checkout_url'])) {
            $intention->update([
                'paiement_statut' => 'echoue',
                'paiement_payload' => $paymentResult['raw'] ?? null,
            ]);

            return back()->withInput()->with('error', $paymentResult['message'] ?? 'Impossible de joindre la plateforme de paiement GeniusPay. Veuillez réessayer.');
        }

        // Mettre à jour l'intention avec la référence GeniusPay
        $intention->update([
            'paiement_reference' => $paymentResult['reference'] ?? null,
            'paiement_id' => $paymentResult['id'] ?? null,
            'paiement_payload' => $paymentResult['raw'] ?? null,
        ]);

        // Rediriger vers la page hébergée de paiement GeniusPay
        return redirect()->away($paymentResult['checkout_url']);
    }

    /**
     * Page de retour après succès du paiement sur GeniusPay.
     */
    public function succes(Request $request, string $token, GeniusPayService $geniusPay)
    {
        $intention = Intention::where('recu_token', $token)->firstOrFail();

        // Si le paiement n'est pas encore marqué comme payé, vérifier avec l'API GeniusPay
        if ($intention->paiement_statut !== 'paye' && $intention->paiement_reference) {
            $paymentData = $geniusPay->getPayment($intention->paiement_reference);

            if ($paymentData) {
                $status = strtolower($paymentData['status'] ?? '');
                // Dans GeniusPay, 'completed' ou en sandbox 'completed'/'pending' lors d'un retour réussi
                if (in_array($status, ['completed', 'successful', 'paid']) || config('services.geniuspay.sandbox')) {
                    $intention->update([
                        'paiement_statut' => 'paye',
                        'paiement_methode' => $paymentData['payment_method'] ?? $paymentData['gateway'] ?? 'GeniusPay',
                        'paiement_payload' => $paymentData,
                    ]);
                }
            } else if (config('services.geniuspay.sandbox')) {
                // En mode sandbox, si redirection sur success_url
                $intention->update([
                    'paiement_statut' => 'paye',
                    'paiement_methode' => 'GeniusPay Sandbox',
                ]);
            }
        }

        return redirect()->route('intentions.en-ligne.recu', ['token' => $intention->recu_token]);
    }

    /**
     * Page de retour en cas d'annulation ou échec.
     */
    public function annuler(Request $request, string $token)
    {
        $intention = Intention::where('recu_token', $token)->firstOrFail();

        if ($intention->paiement_statut === 'en_attente') {
            $intention->update(['paiement_statut' => 'annule']);
        }

        return view('pages.intention-en-ligne-annulee', [
            'intention' => $intention,
        ]);
    }

    /**
     * Affichage du reçu de demande de messe en ligne à l'écran.
     */
    public function recu(string $token)
    {
        $intention = Intention::where('recu_token', $token)->firstOrFail();

        return view('intentions.recu-en-ligne', [
            'intention' => $intention,
        ]);
    }

    /**
     * Télécharger le reçu officiel au format PDF.
     */
    public function telechargerPdf(string $token)
    {
        $intention = Intention::where('recu_token', $token)->firstOrFail();

        $logoPath = public_path('images/saint.jpg');
        $logoData = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
        $logoSrc = $logoData ? ('data:image/jpeg;base64,' . $logoData) : null;

        $pdf = Pdf::loadView('pdf.recu-en-ligne', [
            'intention' => $intention,
            'numero' => $intention->recu_numero,
            'date' => $intention->created_at,
            'de' => $intention->demandeur,
            'motif' => 'Offrande de messe (' . $intention->type_libelle . ') — ' . $intention->intention,
            'montant' => $intention->offrande,
            'logoSrc' => $logoSrc,
            'categorie' => 'Intention de messe en ligne',
        ]);

        return $pdf->stream("recu-intention-{$intention->recu_numero}.pdf");
    }

    /**
     * Webhook GeniusPay pour notifier le serveur en tâche de fond.
     */
    public function webhook(Request $request, GeniusPayService $geniusPay)
    {
        $rawPayload = $request->getContent();
        $signature = $request->header('X-Webhook-Signature');
        $timestamp = $request->header('X-Webhook-Timestamp');

        if (!$geniusPay->verifyWebhookSignature($rawPayload, $signature, $timestamp)) {
            Log::warning('GeniusPay webhook: signature invalide');
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $payload = $request->all();
        Log::info('GeniusPay webhook reçu', $payload);

        $reference = $payload['data']['reference'] ?? $payload['reference'] ?? null;
        $status = strtolower($payload['data']['status'] ?? $payload['status'] ?? $payload['event'] ?? '');

        if ($reference) {
            $intention = Intention::where('paiement_reference', $reference)->first();

            if ($intention) {
                if (in_array($status, ['completed', 'successful', 'paymentcompleted', 'paid'])) {
                    $intention->update([
                        'paiement_statut' => 'paye',
                        'paiement_methode' => $payload['data']['payment_method'] ?? $payload['payment_method'] ?? 'GeniusPay',
                        'paiement_payload' => $payload,
                    ]);
                } elseif (in_array($status, ['failed', 'paymentfailed', 'cancelled', 'canceled'])) {
                    $intention->update([
                        'paiement_statut' => 'echoue',
                        'paiement_payload' => $payload,
                    ]);
                }
            }
        }

        return response()->json(['success' => true]);
    }
}
