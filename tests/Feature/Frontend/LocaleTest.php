<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;

class LocaleTest extends TestCase
{
    public function test_new_visitors_default_to_arabic_locale(): void
    {
        $response = $this->get('/about');

        $response->assertOk();
        $response->assertSessionHas('locale', 'ar');
        $response->assertSessionHas('locale_selected', false);
        $this->assertSame('ar', app()->getLocale());
    }

    public function test_unconfirmed_session_locale_falls_back_to_default_arabic(): void
    {
        $response = $this->withSession([
            'locale' => 'en',
        ])->get('/about');

        $response->assertOk();
        $response->assertSessionHas('locale', 'ar');
        $response->assertSessionHas('locale_selected', false);
        $this->assertSame('ar', app()->getLocale());
    }

    public function test_can_switch_to_english_locale(): void
    {
        $response = $this->get('/locale/en');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'en');
        $response->assertSessionHas('locale_selected', true);
    }

    public function test_can_switch_to_arabic_locale(): void
    {
        $response = $this->get('/locale/ar');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'ar');
        $response->assertSessionHas('locale_selected', true);
    }

    public function test_invalid_locale_does_not_change_session(): void
    {
        $response = $this->get('/locale/fr');

        $response->assertRedirect();
        $response->assertSessionHas('locale', 'ar');
        $response->assertSessionHas('locale_selected', false);
    }
}
