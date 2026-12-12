<?php

namespace Tests\Feature;

use App\Mail\ContactReplyMail;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminUsersModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdminUser(): User
    {
        return User::factory()->create([
            'name' => 'Admin Tester',
            'email' => 'users-admin-' . uniqid() . '@n7realestate.com.au',
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_users_index_show_mark_read_reply_and_destroy(): void
    {
        Mail::fake();

        $admin = $this->createAdminUser();
        $contact = Contact::create([
            'type' => 'contact',
            'name' => 'Sarah Jenkins',
            'email' => 'sarah@example.com',
            'phone' => '0412 345 678',
            'subject' => 'Property Inspection',
            'message' => 'Can I book an inspection this Saturday?',
            'is_read' => false,
        ]);

        // Index
        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Sarah Jenkins')
            ->assertSee('sarah@example.com');

        // Mark read AJAX
        $this->actingAs($admin)
            ->postJson(route('admin.users.mark-read', $contact))
            ->assertOk()
            ->assertJson(['success' => true, 'is_read' => true]);

        $this->assertTrue($contact->fresh()->is_read);

        // Show JSON
        $contact->update(['is_read' => false]);
        $this->actingAs($admin)
            ->getJson(route('admin.users.show', $contact))
            ->assertOk()
            ->assertJsonPath('user.email', 'sarah@example.com');

        $this->assertTrue($contact->fresh()->is_read);

        // Reply
        $this->actingAs($admin)
            ->postJson(route('admin.users.reply', $contact), [
                'reply_message' => 'Yes, Saturday at 10 AM works great!',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        Mail::assertSent(ContactReplyMail::class, function ($mail) use ($contact) {
            return $mail->hasTo($contact->email)
                && $mail->replyMessage === 'Yes, Saturday at 10 AM works great!';
        });

        $this->assertNotNull($contact->fresh()->replied_at);

        // Destroy
        $this->actingAs($admin)
            ->deleteJson(route('admin.users.destroy', $contact))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }

    public function test_newsletter_form_creates_contact_record(): void
    {
        $this->post(route('newsletter.subscribe'), [
            'email' => 'subscriber@example.com',
        ])->assertRedirect();

        $this->assertDatabaseHas('contacts', [
            'type' => 'newsletter',
            'email' => 'subscriber@example.com',
        ]);
    }
}

