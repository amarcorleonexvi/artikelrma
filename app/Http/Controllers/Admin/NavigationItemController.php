<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NavigationItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NavigationItemController extends Controller
{
    /**
     * Display all navigation items.
     */
    public function index(): View
    {
        $items = NavigationItem::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15);

        return view('admin.navigations.index', [
            'items' => $items,
        ]);
    }

    /**
     * Show the form for creating a new navigation item.
     */
    public function create(): View
    {
        return view('admin.navigations.create');
    }

    /**
     * Store a newly created navigation item.
     */
    public function store(Request $request): RedirectResponse
    {
        NavigationItem::create($this->validateItem($request));

        return redirect()
            ->route('admin.navigations.index')
            ->with('status', 'Menu navigasi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a navigation item.
     */
    public function edit(NavigationItem $navigation): View
    {
        return view('admin.navigations.edit', [
            'item' => $navigation,
        ]);
    }

    /**
     * Update a navigation item.
     */
    public function update(Request $request, NavigationItem $navigation): RedirectResponse
    {
        $navigation->update($this->validateItem($request));

        return redirect()
            ->route('admin.navigations.index')
            ->with('status', 'Menu navigasi berhasil diperbarui.');
    }

    /**
     * Delete a navigation item.
     */
    public function destroy(NavigationItem $navigation): RedirectResponse
    {
        $navigation->delete();

        return redirect()
            ->route('admin.navigations.index')
            ->with('status', 'Menu navigasi berhasil dihapus.');
    }

    /**
     * Validate and normalize navigation item attributes.
     *
     * @return array<string, mixed>
     */
    private function validateItem(Request $request): array
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['open_in_new_tab'] = $request->boolean('open_in_new_tab');
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
