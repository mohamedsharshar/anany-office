<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Faq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

class FaqManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        
        Role::create(['name' => 'admin']);
        
        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');
    }

    public function test_admin_can_view_faqs_list(): void
    {
        Faq::factory()->count(5)->create();
        
        $response = $this->actingAs($this->admin)->get('/admin/faqs');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_view_create_faq_form(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/faqs/create');
        
        $response->assertStatus(200);
    }

    public function test_admin_can_create_faq(): void
    {
        $response = $this->actingAs($this->admin)
            ->from('/admin/faqs/create')
            ->post('/admin/faqs', [
                'question_ar' => 'سؤال تجريبي؟',
                'question_en' => 'Test question?',
                'answer_ar' => 'إجابة تجريبية',
                'answer_en' => 'Test answer',
                'category_id' => 'audit',
                'order' => 1,
                'is_active' => true,
            ]);
        
        $response->assertRedirect('/admin/faqs');
        
        $this->assertDatabaseHas('faqs', [
            'question_ar' => 'سؤال تجريبي؟',
            'category_id' => 'audit',
        ]);
    }

    public function test_admin_can_edit_faq(): void
    {
        $faq = Faq::factory()->create();
        
        $response = $this->actingAs($this->admin)->get("/admin/faqs/{$faq->id}/edit");
        
        $response->assertStatus(200);
    }

    public function test_admin_can_update_faq(): void
    {
        $faq = Faq::factory()->create();
        
        $response = $this->actingAs($this->admin)
            ->from("/admin/faqs/{$faq->id}/edit")
            ->put("/admin/faqs/{$faq->id}", [
                'question_ar' => 'سؤال محدث؟',
                'question_en' => 'Updated question?',
                'answer_ar' => 'إجابة محدثة',
                'answer_en' => 'Updated answer',
                'category_id' => 'tax',
                'order' => 2,
                'is_active' => true,
            ]);
        
        $response->assertRedirect('/admin/faqs');
        
        $this->assertDatabaseHas('faqs', [
            'id' => $faq->id,
            'question_ar' => 'سؤال محدث؟',
            'category_id' => 'tax',
        ]);
    }

    public function test_admin_can_delete_faq(): void
    {
        $faq = Faq::factory()->create();
        
        $response = $this->actingAs($this->admin)
            ->from('/admin/faqs')
            ->delete("/admin/faqs/{$faq->id}");
        
        $response->assertRedirect('/admin/faqs');
        
        $this->assertDatabaseMissing('faqs', [
            'id' => $faq->id,
        ]);
    }

    public function test_admin_can_toggle_faq_active_status(): void
    {
        $faq = Faq::factory()->create(['is_active' => true]);
        
        $response = $this->actingAs($this->admin)
            ->post("/admin/faqs/{$faq->id}/toggle-active");
        
        $response->assertJson(['success' => true]);
        
        $faq->refresh();
        $this->assertFalse((bool) $faq->is_active);
    }

    public function test_faq_validation_requires_question_ar(): void
    {
        $response = $this->actingAs($this->admin)
            ->from('/admin/faqs/create')
            ->post('/admin/faqs', [
                'question_en' => 'Test question?',
                'answer_ar' => 'إجابة',
                'answer_en' => 'Answer',
            ]);
        
        $response->assertSessionHasErrors('question_ar');
    }

    public function test_faq_validation_requires_answer_ar(): void
    {
        $response = $this->actingAs($this->admin)
            ->from('/admin/faqs/create')
            ->post('/admin/faqs', [
                'question_ar' => 'سؤال؟',
                'question_en' => 'Question?',
                'answer_en' => 'Answer',
            ]);
        
        $response->assertSessionHasErrors('answer_ar');
    }
}
