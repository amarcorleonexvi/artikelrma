<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_displays_only_active_contacts_ordered_by_sort_order(): void
    {
        Contact::create([
            'label' => 'Instagram',
            'type' => 'instagram',
            'value' => '@artikelrma',
            'url' => 'https://instagram.com/artikelrma',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Contact::create([
            'label' => 'Email Tersembunyi',
            'type' => 'email',
            'value' => 'secret@artikelrma.test',
            'is_active' => false,
            'sort_order' => 2,
        ]);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('@artikelrma')
            ->assertSee('https://instagram.com/artikelrma')
            ->assertDontSee('secret@artikelrma.test');
    }

    public function test_guest_and_regular_user_cannot_manage_contacts(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $contact = Contact::create([
            'label' => 'Email',
            'type' => 'email',
            'value' => 'halo@artikelrma.test',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->get(route('admin.contacts.index'))->assertRedirect(route('login'));
        $this->post(route('admin.contacts.store'), [])->assertRedirect(route('login'));

        $this->actingAs($user)
            ->get(route('admin.contacts.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->put(route('admin.contacts.update', $contact), [
                'label' => 'Email',
                'type' => 'email',
                'value' => 'hack@example.com',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->delete(route('admin.contacts.destroy', $contact))
            ->assertForbidden();
    }

    public function test_admin_can_crud_footer_contacts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.contacts.store'), [
                'label' => 'Email',
                'type' => 'email',
                'value' => 'kontak@artikelrma.test',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.contacts.index'));

        $contact = Contact::where('value', 'kontak@artikelrma.test')->firstOrFail();
        $this->assertTrue($contact->is_active);
        $this->assertSame('mailto:kontak@artikelrma.test', $contact->resolvedUrl());

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('kontak@artikelrma.test');

        $this->actingAs($admin)
            ->put(route('admin.contacts.update', $contact), [
                'label' => 'Instagram',
                'type' => 'instagram',
                'value' => '@artikelrma.id',
                'url' => 'https://instagram.com/artikelrma.id',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.contacts.index'));

        $contact->refresh();
        $this->assertSame('@artikelrma.id', $contact->value);

        $this->actingAs($admin)
            ->delete(route('admin.contacts.destroy', $contact))
            ->assertRedirect(route('admin.contacts.index'));

        $this->assertDatabaseMissing('contacts', ['id' => $contact->id]);
    }
}
