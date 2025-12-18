<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QuoteRequestTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_submit_a_quote_request()
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->create('document.pdf', 100);

        $response = $this->post('/request-quote', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '1234567890',
            'company' => 'Acme Corp',
            'service_type' => 'Audit',
            'message' => 'I need a quote.',
            'file' => $file,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(); // because we didn't ask for JSON

        $this->assertDatabaseHas('quote_requests', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'company' => 'Acme Corp',
        ]);

        // Clean up
        \App\Models\QuoteRequest::where('email', 'john@example.com')->delete();
    }

    /** @test */
    public function it_validates_required_fields()
    {
        $response = $this->post('/request-quote', []);

        $response->assertSessionHasErrors(['name', 'email', 'phone']);
    }
}
