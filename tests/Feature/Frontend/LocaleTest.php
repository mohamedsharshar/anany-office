<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;

class LocaleTest extends TestCase
{
    public function test_can_switch_to_english_locale(): void
    {
        $response = $this->get('/locale/en');
        
        $response->assertRedirect();
        $response->assertSessionHas('locale', 'en');
    }

    public function test_can_switch_to_arabic_locale(): void
    {
        $response = $this->get('/locale/ar');
        
        $response->assertRedirect();
        $response->assertSessionHas('locale', 'ar');
    }

    public function test_invalid_locale_does_not_change_session(): void
    {
        $response = $this->get('/locale/fr');
        
        $response->assertRedirect();
        $response->assertSessionMissing('locale');
    }
}
