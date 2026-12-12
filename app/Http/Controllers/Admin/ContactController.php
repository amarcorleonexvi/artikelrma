<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Available contact types.
     *
     * @var array<string, string>
     */
    public const TYPES = [
        'email' => 'Email',
        'instagram' => 'Instagram',
        'whatsapp' => 'WhatsApp',
        'website' => 'Website',
        'other' => 'Lainnya',
    ];

    /**
     * Display a listing of all contacts for admin management.
     */
    public function index(): View
    {
        $contacts = Contact::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15);

        return view('admin.contacts.index', [
            'contacts' => $contacts,
            'types' => self::TYPES,
        ]);
    }

    /**
     * Show the form for creating a new contact.
     */
    public function create(): View
    {
        return view('admin.contacts.create', [
            'types' => self::TYPES,
        ]);
    }

    /**
     * Store a newly created contact in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateContact($request);

        Contact::create($validated);

        return redirect()
            ->route('admin.contacts.index')
            ->with('status', 'Kontak berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an existing contact.
     */
    public function edit(Contact $contact): View
    {
        return view('admin.contacts.edit', [
            'contact' => $contact,
            'types' => self::TYPES,
        ]);
    }

    /**
     * Update the specified contact in storage.
     */
    public function update(Request $request, Contact $contact): RedirectResponse
    {
        $validated = $this->validateContact($request);

        $contact->update($validated);

        return redirect()
            ->route('admin.contacts.index')
            ->with('status', 'Kontak berhasil diperbarui.');
    }

    /**
     * Remove the specified contact from storage.
     */
    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()
            ->route('admin.contacts.index')
            ->with('status', 'Kontak berhasil dihapus.');
    }

    /**
     * Validate and normalize contact request attributes.
     *
     * @return array<string, mixed>
     */
    private function validateContact(Request $request): array
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', Rule::in(array_keys(self::TYPES))],
            'value' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
