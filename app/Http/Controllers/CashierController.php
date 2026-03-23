<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;

class CashierController extends Controller
{
    /**
     * Display a listing of the cashiers.
     */
    public function index(Request $request)
    {
        $query = User::role('kasir');

        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        }

        $cashiers = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('cashiers.index', compact('cashiers', 'search'));
    }

    /**
     * Show the form for creating a new cashier.
     */
    public function create()
    {
        return view('cashiers.create');
    }

    /**
     * Store a newly created cashier in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:users,name'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $cashier = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        $cashier->assignRole('kasir');

        return redirect()->route('cashiers.index')
                         ->with('success', 'Kasir berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified cashier.
     */
    public function edit(User $cashier)
    {
        // Ensure user is a cashier
        if (!$cashier->hasRole('kasir')) {
            abort(404);
        }

        return view('cashiers.edit', compact('cashier'));
    }

    /**
     * Update the specified cashier in storage.
     */
    public function update(Request $request, User $cashier)
    {
        // Ensure user is a cashier
        if (!$cashier->hasRole('kasir')) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:users,name,' . $cashier->id],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $cashier->update([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
        ]);

        if (!empty($validated['password'])) {
            $cashier->update([
                'password' => Hash::make($validated['password']),
            ]);
        }

        return redirect()->route('cashiers.index')
                         ->with('success', 'Data kasir berhasil diperbarui.');
    }

    /**
     * Remove the specified cashier from storage.
     */
    public function destroy(User $cashier)
    {
        // Ensure user is a cashier
        if (!$cashier->hasRole('kasir')) {
            abort(404);
        }

        // Prevent deleting yourself if you're a cashier (shouldn't happen, but safety check)
        if ($cashier->id === auth()->id()) {
            return redirect()->route('cashiers.index')
                             ->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $cashier->delete();

        return redirect()->route('cashiers.index')
                         ->with('success', 'Kasir berhasil dihapus.');
    }
}


