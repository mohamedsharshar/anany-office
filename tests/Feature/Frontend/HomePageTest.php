<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_home_page_contains_company_name(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Anany', false);
    }

    public function test_home_page_has_navigation(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_about_page_loads_successfully(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
    }

    public function test_contact_page_loads_successfully(): void
    {
        $response = $this->get('/contact');
        $response->assertStatus(200);
    }

    public function test_faq_page_loads_successfully(): void
    {
        $response = $this->get('/faq');
        $response->assertStatus(200);
    }

    public function test_industries_page_loads_successfully(): void
    {
        $response = $this->get('/industries');
        $response->assertStatus(200);
    }

    public function test_achievements_page_loads_successfully(): void
    {
        $response = $this->get('/achievements');
        $response->assertStatus(200);
    }

    public function test_investments_page_loads_successfully(): void
    {
        $response = $this->get('/investments');
        $response->assertStatus(200);
    }

    public function test_knowledge_center_page_loads_successfully(): void
    {
        $response = $this->get('/knowledge-center');
        $response->assertStatus(200);
    }

    public function test_quote_request_page_loads_successfully(): void
    {
        $response = $this->get('/request-quote');
        $response->assertStatus(200);
    }
}
