<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ServicesPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_audit_service_page_loads(): void
    {
        $response = $this->get('/services/audit');
        $response->assertStatus(200);
    }

    public function test_tax_service_page_loads(): void
    {
        $response = $this->get('/services/tax');
        $response->assertStatus(200);
    }

    public function test_corporate_service_page_loads(): void
    {
        $response = $this->get('/services/corporate');
        $response->assertStatus(200);
    }

    public function test_advisory_service_page_loads(): void
    {
        $response = $this->get('/services/advisory');
        $response->assertStatus(200);
    }

    public function test_legal_service_page_loads(): void
    {
        $response = $this->get('/services/legal');
        $response->assertStatus(200);
    }

    public function test_advanced_service_page_loads(): void
    {
        $response = $this->get('/services/advanced');
        $response->assertStatus(200);
    }

    public function test_iso_training_page_loads(): void
    {
        $response = $this->get('/services/iso-training');
        $response->assertStatus(200);
    }

    public function test_iso_category_quality_loads(): void
    {
        $response = $this->get('/services/iso-training/quality');
        $response->assertStatus(200);
    }

    public function test_iso_category_environment_loads(): void
    {
        $response = $this->get('/services/iso-training/environment');
        $response->assertStatus(200);
    }

    public function test_iso_category_cybersecurity_loads(): void
    {
        $response = $this->get('/services/iso-training/cybersecurity');
        $response->assertStatus(200);
    }

    public function test_invalid_iso_category_returns_404(): void
    {
        $response = $this->get('/services/iso-training/invalid-category');
        $response->assertStatus(404);
    }
}
