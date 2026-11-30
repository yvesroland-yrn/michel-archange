<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_are_present_on_web_responses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_sql_injection_payloads_in_search_are_treated_as_literal_strings(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $payloads = [
            "' OR '1'='1",
            "'; DROP TABLE users; --",
            "' UNION SELECT id, name, email, password FROM users --",
            "admin' --",
            "1' or '1'='1' /*",
            "%' OR 1=1 #",
        ];

        foreach ($payloads as $payload) {
            // Test intentions search
            $response = $this->actingAs($admin)->get('/intentions?q=' . urlencode($payload));
            $response->assertStatus(200);

            // Test fideles search
            $response = $this->actingAs($admin)->get('/fideles?q=' . urlencode($payload));
            $response->assertStatus(200);

            // Test casuels search
            $response = $this->actingAs($admin)->get('/casuels?q=' . urlencode($payload));
            $response->assertStatus(200);

            // Test deniers-culte search
            $response = $this->actingAs($admin)->get('/deniers-culte?q=' . urlencode($payload));
            $response->assertStatus(200);
        }

        // Verify users table is intact
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_contact_form_has_rate_limiting(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $response = $this->post('/contact/envoyer', [
                'nom' => 'Jean Test',
                'telephone' => '0102030405',
                'sujet' => 'Question',
                'message' => 'Ceci est un test de message.',
            ]);
            $response->assertStatus(302);
        }

        // 6th attempt should be blocked by throttle (429 Too Many Requests)
        $blockedResponse = $this->post('/contact/envoyer', [
            'nom' => 'Jean Test',
            'telephone' => '0102030405',
            'sujet' => 'Question',
            'message' => 'Ceci est un test de message.',
        ]);

        $blockedResponse->assertStatus(429);
    }

    public function test_guest_cannot_access_protected_admin_routes(): void
    {
        $response = $this->get('/tableau-de-bord');
        $response->assertRedirect('/connexion');

        $response = $this->get('/intentions');
        $response->assertRedirect('/connexion');

        $response = $this->get('/users');
        $response->assertRedirect('/connexion');
    }
}
