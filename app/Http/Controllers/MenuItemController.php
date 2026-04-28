<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function index(Request $request): View
    {
        $menuItems = MenuItem::query()
            ->search($request->string('search')->toString())
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('menu-items.index', [
            'menuItems' => $menuItems,
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function create(): View
    {
        return view('menu-items.create', [
            'menuItem' => new MenuItem(),
        ]);
    }

    public function store(StoreMenuItemRequest $request): RedirectResponse
    {
        $menuItem = MenuItem::create([
            ...$request->validated(),
            'uuid' => (string) Str::uuid(),
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('menu-items.show', $menuItem)
            ->with('status', 'Menu item created successfully.');
    }

    public function show(MenuItem $menuItem): View
    {
        $menuItem->load('packages');

        return view('menu-items.show', compact('menuItem'));
    }

    public function edit(MenuItem $menuItem): View
    {
        return view('menu-items.edit', compact('menuItem'));
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $menuItem->update($request->validated());

        return redirect()
            ->route('menu-items.show', $menuItem)
            ->with('status', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->delete();

        return redirect()
            ->route('menu-items.index')
            ->with('status', 'Menu item deleted successfully.');
    }
}