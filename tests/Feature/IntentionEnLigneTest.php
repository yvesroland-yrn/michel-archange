<?php

namespace Tests\Feature;

use App\Models\Intention;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IntentionEnLigneTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_intention_en_ligne_accessible(): void
    {
        $response = $this->get(route('intentions.en-ligne.create'));

        $response->assertStatus(200);
        $response->assertSee("Intention de Messe en Ligne");
        $response->assertSee('GeniusPay');
        $response->assertSee('Action de grâce');
    }

    public function test_accueil_affiche_les_boutons_intention_de_messe(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Intention de messe');
        $response->assertSee('Demander une intention de messe');
        $response->assertSee('fab-intention-container');
        $response->assertSee('modalIntentionFlottante');
    }

    public function test_soumission_intention_en_ligne_redirige_vers_geniuspay(): void
    {
        Http::fake([
            'https://geniuspay.ci/api/v1/merchant/payments' => Http::response([
                'success' => true,
                'message' => 'Sandbox payment initiated successfully',
                'data' => [
                    'id' => 9999,
                    'reference' => 'SANDBOX_TEST12345',
                    'checkout_url' => 'https://geniuspay.ci/checkout/SANDBOX_TEST12345',
                ],
            ], 200),
        ]);

        $postData = [
            'demandeur' => 'Jean-Eudes Kouassi',
            'telephone' => '+2250701020304',
            'email' => 'jean@example.com',
            'type' => 'action_grace',
            'intention' => 'En action de grâce pour une nouvelle promotion professionnelle.',
            'date_messe' => now()->addDays(3)->format('Y-m-d'),
            'jour_messe_detaille' => 'dimanche_9h',
            'offrande' => 5000,
        ];

        $response = $this->post(route('intentions.en-ligne.store'), $postData);

        $response->assertRedirect('https://geniuspay.ci/checkout/SANDBOX_TEST12345');

        $this->assertDatabaseHas('intentions', [
            'demandeur' => 'Jean-Eudes Kouassi',
            'telephone' => '+2250701020304',
            'email' => 'jean@example.com',
            'origine' => 'en_ligne',
            'paiement_statut' => 'en_attente',
            'paiement_reference' => 'SANDBOX_TEST12345',
            'offrande' => 5000,
        ]);
    }

    public function test_validation_rejette_offrande_inferieure_a_3000(): void
    {
        $postData = [
            'demandeur' => 'Jean-Eudes Kouassi',
            'telephone' => '+2250701020304',
            'type' => 'action_grace',
            'intention' => 'Test intention offrande minimale.',
            'date_messe' => now()->addDays(3)->format('Y-m-d'),
            'offrande' => 2000,
        ];

        $response = $this->post(route('intentions.en-ligne.store'), $postData);
        $response->assertSessionHasErrors('offrande');
    }

    public function test_succes_valide_paiement_et_affiche_recu(): void
    {
        $token = 'test_token_' . uniqid();
        $intention = Intention::create([
            'demandeur' => 'Marie-Claire Bamba',
            'telephone' => '+2250505050505',
            'email' => 'marie@example.com',
            'type' => 'repos_eternel',
            'intention' => 'Pour le repos de l\'âme de Papa Bamba.',
            'offrande' => 3000,
            'date_messe' => now()->addDays(2)->format('Y-m-d'),
            'statut' => 'en_attente',
            'origine' => 'en_ligne',
            'paiement_statut' => 'en_attente',
            'paiement_reference' => 'SANDBOX_REF_789',
            'recu_numero' => Intention::prochainRecu(),
            'recu_token' => $token,
        ]);

        Http::fake([
            'https://geniuspay.ci/api/v1/merchant/payments/SANDBOX_REF_789' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 1234,
                    'reference' => 'SANDBOX_REF_789',
                    'status' => 'completed',
                    'payment_method' => 'orange_money',
                ],
            ], 200),
        ]);

        $response = $this->get(route('intentions.en-ligne.succes', ['token' => $token]));
        $response->assertRedirect(route('intentions.en-ligne.recu', ['token' => $token]));

        $this->assertEquals('paye', $intention->fresh()->paiement_statut);
        $this->assertEquals('orange_money', $intention->fresh()->paiement_methode);

        // Affichage de la page de reçu en ligne
        $recuResponse = $this->get(route('intentions.en-ligne.recu', ['token' => $token]));
        $recuResponse->assertStatus(200);
        $recuResponse->assertSee($intention->recu_numero);
        $recuResponse->assertSee('Marie-Claire Bamba');
        $recuResponse->assertSee('3 000');
        $recuResponse->assertSee('SANDBOX_REF_789');
    }

    public function test_generation_recu_pdf(): void
    {
        $token = 'test_pdf_' . uniqid();
        $intention = Intention::create([
            'demandeur' => 'Pauline Yao',
            'telephone' => '+2250102030405',
            'type' => 'action_grace',
            'intention' => 'Remerciements au Seigneur.',
            'offrande' => 2000,
            'date_messe' => now()->addDay()->format('Y-m-d'),
            'statut' => 'en_attente',
            'origine' => 'en_ligne',
            'paiement_statut' => 'paye',
            'paiement_reference' => 'SANDBOX_PDF_123',
            'recu_numero' => Intention::prochainRecu(),
            'recu_token' => $token,
        ]);

        $response = $this->get(route('intentions.en-ligne.pdf', ['token' => $token]));
        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
    }

    public function test_admin_peut_filtrer_intentions_en_ligne(): void
    {
        $admin = User::create([
            'name' => 'Secrétaire Paroissial',
            'email' => 'secretaire@paroisse.ci',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'permissions' => ['intentions'],
        ]);

        Intention::create([
            'demandeur' => 'Fidèle En Ligne',
            'telephone' => '+2250102030405',
            'type' => 'action_grace',
            'intention' => 'Prière spéciale en ligne.',
            'offrande' => 5000,
            'date_messe' => now()->addDay()->format('Y-m-d'),
            'statut' => 'en_attente',
            'origine' => 'en_ligne',
            'paiement_statut' => 'paye',
            'paiement_reference' => 'SANDBOX_ONLINE_1',
            'recu_numero' => Intention::prochainRecu(),
            'recu_token' => 'token_online_1',
        ]);

        $response = $this->actingAs($admin)->get(route('intentions.index', ['filtre' => 'en_ligne']));

        $response->assertStatus(200);
        $response->assertSee('Fidèle En Ligne');
        $response->assertSee('En ligne');
        $response->assertSee('Payé');
        $response->assertSee('Faites en ligne');
    }

    public function test_webhook_geniuspay_met_a_jour_statut(): void
    {
        $intention = Intention::create([
            'demandeur' => 'Client Webhook',
            'telephone' => '+2250700000000',
            'type' => 'autre',
            'intention' => 'Intention webhook test.',
            'offrande' => 2000,
            'date_messe' => now()->addDay()->format('Y-m-d'),
            'statut' => 'en_attente',
            'origine' => 'en_ligne',
            'paiement_statut' => 'en_attente',
            'paiement_reference' => 'SANDBOX_WEBHOOK_999',
            'recu_numero' => Intention::prochainRecu(),
            'recu_token' => 'token_webhook_999',
        ]);

        $webhookPayload = [
            'event' => 'payment.completed',
            'data' => [
                'reference' => 'SANDBOX_WEBHOOK_999',
                'status' => 'completed',
                'amount' => 2000,
                'payment_method' => 'wave',
            ],
        ];

        $response = $this->postJson(route('webhook.geniuspay'), $webhookPayload);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $this->assertEquals('paye', $intention->fresh()->paiement_statut);
        $this->assertEquals('wave', $intention->fresh()->paiement_methode);
    }
}
