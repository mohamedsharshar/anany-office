<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class InvestmentRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
    }

    public function test_investment_request_submission_succeeds(): void
    {
        $response = $this->post('/investment-request', [
            'name' => 'Investor Name',
            'email' => 'investor@example.com',
            'phone' => '0501234567',
            'company' => 'Investment Company',
            'investment_amount' => '100000',
            'message' => 'Interested in investment opportunities.',
        ]);

        $response->assertRedirect();
        
        $this->assertDatabaseHas('investment_requests', [
            'name' => 'Investor Name',
            'email' => 'investor@example.com',
        ]);
    }

    public function test_investment_request_fails_without_name(): void
    {
        $response = $this->post('/investment-request', [
            'email' => 'investor@example.com',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_investment_request_fails_without_email(): void
    {
        $response = $this->post('/investment-request', [
            'name' => 'Investor Name',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
