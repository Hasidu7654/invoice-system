<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Company;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        $clients = Client::with('company')->latest()->paginate(10);
        return view('clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        $companies = Company::all();
        // Allow selecting any client-role user, creating One-to-Many potential
        $orphanUsers = \App\Models\User::where('role', 'client')->get();
        return view('clients.create', compact('companies', 'orphanUsers'));
    }

    public function store(StoreClientRequest $request)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        
        $data = $request->validated();
        $client = Client::create($data);

        // 1. Link to Existing User if selected
        if ($request->filled('existing_user_id')) {
            $user = \App\Models\User::find($request->input('existing_user_id'));
            if ($user) {
                // One User can have multiple clients, so we just link it
                $client->user_id = $user->id;
                $client->save();
                // Ensure user is active?
                $user->update(['is_active' => true]); 
                return redirect()->route('clients.index')
                    ->with('success', "Client created and linked to existing user '{$user->name}'.");
            }
        }

        // 2. Create New User if requested
        if ($request->has('create_user') && $client->email) {
            // Check if user exists by email (prevent duplicate)
            $user = \App\Models\User::where('email', $client->email)->first();
            
            if (!$user) {
                // Generate random password or use default
                $password = \Illuminate\Support\Str::random(10);
                
                $user = \App\Models\User::create([
                    'name' => $client->name,
                    'email' => $client->email,
                    'password' => \Illuminate\Support\Facades\Hash::make($password),
                    'role' => 'client',
                    'is_active' => true,
                ]);

                $client->user_id = $user->id;
                $client->save();

                return redirect()->route('clients.index')
                    ->with('success', "Client created with User Account. Password: {$password}");
            } else {
                 // Fallback: Found user by email, link it
                 $client->user_id = $user->id;
                 $client->save();
                 return redirect()->route('clients.index')
                    ->with('success', 'Client created and linked to existing user (matched by email).');
            }
        }

        return redirect()->route('clients.index')
            ->with('success', 'Client created successfully.');
    }

    // ... (show, edit, update, destroy kept implicitly or we just append new methods)

    public function toggleAccess(Client $client)
    {
        if (!auth()->user()->isAdmin()) abort(403);

        if ($client->user) {
            $client->user->update(['is_active' => !$client->user->is_active]);
            $status = $client->user->is_active ? 'enabled' : 'disabled';
            return back()->with('success', "Access {$status} for {$client->name}.");
        }

        return back()->with('error', 'No user account linked to this client.');
    }

    public function resetPassword(Client $client)
    {
        if (!auth()->user()->isAdmin()) abort(403);

        if ($client->user) {
            $password = \Illuminate\Support\Str::random(10);
            $client->user->update(['password' => \Illuminate\Support\Facades\Hash::make($password)]);
            
            return back()->with('success', "Password reset successfully. New Password: {$password}");
        }

        return back()->with('error', 'No user account linked to this client.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        return view('clients.show', compact('client'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        $companies = Company::all();
        return view('clients.edit', compact('client', 'companies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        $client->update($request->validated());

        return redirect()->route('clients.index')
            ->with('success', 'Client updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        $client->delete();

        return redirect()->route('clients.index')
            ->with('success', 'Client deleted successfully');
    }
}
