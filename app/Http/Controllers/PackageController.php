<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachPackageMenuItemRequest;
use App\Http\Requests\StorePackageRequest;
use App\Http\Requests\UpdatePackageRequest;
use App\Models\MenuItem;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $packages = Package::query()
            ->search($request->string('search')->toString())
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('packages.index', [
            'packages' => $packages,
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function create(): View
    {
        return view('packages.create', [
            'package' => new Package(),
        ]);
    }

    public function store(StorePackageRequest $request): RedirectResponse
    {
        $package = Package::create([
            ...$request->validated(),
            'uuid' => (string) Str::uuid(),
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('packages.show', $package)
            ->with('status', 'Package created successfully.');
    }

    public function show(Package $package): View
    {
        $package->load(['menuItems']);

        return view('packages.show', [
            'package' => $package,
            'availableMenuItems' => MenuItem::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function edit(Package $package): View
    {
        return view('packages.edit', compact('package'));
    }

    public function update(UpdatePackageRequest $request, Package $package): RedirectResponse
    {
        $package->update($request->validated());

        return redirect()
            ->route('packages.show', $package)
            ->with('status', 'Package updated successfully.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return redirect()
            ->route('packages.index')
            ->with('status', 'Package deleted successfully.');
    }

    public function attachItem(AttachPackageMenuItemRequest $request, Package $package): RedirectResponse
    {
        DB::transaction(function () use ($request, $package) {
            $package->menuItems()->syncWithoutDetaching([
                $request->validated('menu_item_id') => [
                    'quantity' => $request->validated('quantity'),
                    'meta' => $request->validated('meta'),
                ],
            ]);
        });

        return back()->with('status', 'Menu item attached to package.');
    }

    public function detachItem(Package $package, MenuItem $menuItem): RedirectResponse
    {
        $package->menuItems()->detach($menuItem->id);

        return back()->with('status', 'Menu item detached from package.');
    }
}