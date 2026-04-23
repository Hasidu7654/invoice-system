<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Company;
use Illuminate\Http\Request;

class ClientProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = auth()->user();
        
        // Handle Multiple Clients context
        $selectedClientId = $request->query('client_id');
        if ($selectedClientId) {
            $client = $user->clients()->where('id', $selectedClientId)->first();
            if (!$client) abort(404);
        } else {
            $client = $user->clients()->first();
        }

        if (!$client) {
            // New user Logic: Check if there is an existing client with this email to link
            $existingClient = Client::where('email', $user->email)->first();
            
            if ($existingClient && !$existingClient->user_id) {
                // Link it
                $existingClient->update(['user_id' => $user->id]);
                return redirect()->route('client.profile.show')
                    ->with('success', 'Your account has been linked to your client profile.');
            }
        }
        
        // Pass all clients for the switcher
        $allClients = $user->clients;

        return view('client.profile', compact('client', 'allClients'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        
        // Identify which client to update
        $clientId = $request->input('id');
        $client = null;
        
        if ($clientId) {
            $client = $user->clients()->where('id', $clientId)->first();
            if (!$client) abort(403, 'Unauthorized access to this client profile.');
        } else {
            // Default to first if not specified (legacy behavior/single profile)
            $client = $user->clients()->first();
        }

        $validated = $request->validate([
            'business_name' => 'required|string|max:255',
            'company_reg_number' => 'nullable|string|max:255',
            'Vat_number' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'social_media_url' => 'nullable|url|max:255',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $validated;

        // Handle Image Uploads
        if ($request->hasFile('company_logo')) {
            $data['company_logo'] = $this->uploadAndResizeImage($request->file('company_logo'));
        }

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $this->uploadAndResizeImage($request->file('profile_photo'));
        }

        if ($client) {
            $client->update($data);
        } else {
            // Create new profile if none exists
            $defaultCompany = Company::first();
            Client::create(array_merge($data, [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'linked_company_id' => $defaultCompany->id ?? 1,
            ]));
        }

        return redirect()->route('client.profile.show', ['client_id' => $client ? $client->id : null])
            ->with('success', 'Profile updated successfully.');
    }

    private function uploadAndResizeImage($file)
    {
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $path = 'uploads/' . $filename;
        
        // Store the original file first to ensuring accessibility
        $file->storeAs('uploads', $filename, 'public');
        
        // Resize using Intervention Image
        try {
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $image = $manager->read(storage_path('app/public/' . $path));
            $image->resize(300, 300);
            $image->save(storage_path('app/public/' . $path));
        } catch (\Exception $e) {
            // Fallback if resizing fails or driver missing, just keep original
            \Illuminate\Support\Facades\Log::warning('Image resize failed: ' . $e->getMessage());
        }

        return $path;
    }
}
