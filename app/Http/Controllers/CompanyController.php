<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        $companies = Company::latest()->paginate(10);
        return view('companies.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        return view('companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompanyRequest $request)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $this->uploadAndResizeImage($request->file('logo'));
        }

        Company::create($data);

        return redirect()->route('companies.index')
            ->with('success', 'Company created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        return view('companies.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        return view('companies.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCompanyRequest $request, Company $company)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($company->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $data['logo_path'] = $this->uploadAndResizeImage($request->file('logo'));
        }

        $company->update($data);

        return redirect()->route('companies.index')
            ->with('success', 'Company updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
         if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }
        if ($company->logo_path) {
            Storage::disk('public')->delete($company->logo_path);
        }
        
        $company->delete();

        return redirect()->route('companies.index')
            ->with('success', 'Company deleted successfully');
    }


    private function uploadAndResizeImage($file)
    {
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $path = 'company_logos/' . $filename;
        
        // Store the original file first
        $file->storeAs('company_logos', $filename, 'public');
        
        // Resize using Intervention Image
        try {
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $image = $manager->read(storage_path('app/public/' . $path));
            $image->resize(300, 300); // Resize to max 300x300
            $image->save(storage_path('app/public/' . $path));
        } catch (\Exception $e) {
            // Fallback: log error and keep original
            \Illuminate\Support\Facades\Log::warning('Company Logo resize failed: ' . $e->getMessage());
        }

        return $path;
    }
    public function getDetails(Company $company)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        return response()->json([
            'default_notes' => $company->default_notes,
            'default_terms' => $company->default_terms,
            'default_payment_details' => $company->default_payment_details,
        ]);
    }
}
