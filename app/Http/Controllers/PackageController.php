<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        return view('packages.index', [
            'package' => new Package(['is_available' => true]),
            'packages' => Package::orderByDesc('is_available')
                ->orderBy('duration_days')
                ->paginate(15),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Package::create($this->validatePackage($request, new Package));

        return to_route('packages.index')
            ->with('success', 'Paket membership ditambahkan.');
    }

    public function edit(Package $package): View
    {
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $package->update($this->validatePackage($request, $package));

        return to_route('packages.index')
            ->with('success', 'Paket membership diperbarui.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $hasPayments = Payment::where('package_id', $package->id)->exists();

        if ($hasPayments) {
            return to_route('packages.index')
                ->with('error', 'Paket tidak dapat dihapus karena sudah memiliki riwayat pembayaran.');
        }

        $package->delete();

        return to_route('packages.index')
            ->with('success', 'Paket membership berhasil dihapus.');
    }

    private function validatePackage(Request $request, Package $package): array
    {
        $name = Rule::unique('packages', 'name');

        if ($package->exists) {
            $name->ignore($package);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:120', $name],
            'duration_days' => ['required', 'integer', 'between:1,3650'],
            'price' => ['required', 'integer', 'between:1,1000000000'],
            'is_available' => ['required', 'boolean'],
        ]);
    }
}