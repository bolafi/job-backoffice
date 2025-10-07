<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyCreateRequest;
use App\Http\Requests\CompanyUpdateRequest;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{

    public $industries = ['Technology', 'Finance', 'Healthcare', 'Education', 'Retail', 'others'];
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Active
        $query = Company::latest();

        // Archived
        if ($request->input('archived') == 'true') {
            $query->onlyTrashed();
        }

        $companies = $query->paginate(10)->onEachSide(1);
        return view('company.index', compact('companies'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $industries = $this->industries;

        return view('company.create', compact('industries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CompanyCreateRequest $request)
    {
        $validated = $request->validated();

        // Create Owner
        $owner = User::create([
            'name' => $validated['owner_name'],
            'email' => $validated['owner_email'],
            'password' => Hash::make($validated['owner_password']),
            'role' => 'company-owner',
        ]);
        // Return error if owner creation fails
        if (!$owner) {
            return redirect()->route('companies.create')->with('error', 'Failed to create owner.');
        }

        Company::create([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'industry' => $validated['industry'],
            'website' => $validated['website'],
            'ownerId' => $owner->id, // Associate the owner with the company
        ]);

        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id = null)
    {
        $company = $this->getCompany($id);

        return view('company.show', compact('company'));

    }


    public function edit(string $id = null)
    {
        $company = $this->getCompany($id);
        $industries = $this->industries;
        return view('company.edit', compact('company', 'industries'));
    }


    public function update(CompanyUpdateRequest $request, string $id = null)
    {
        $validated = $request->validated();
        $company = $this->getCompany($id);

        // Update company
        $company->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'industry' => $validated['industry'],
            'website' => $validated['website'],
        ]);

        // Update Owner
        $ownerData = [];
        $ownerData['name'] = $validated['owner_name'];

        if ($validated['owner_password']) {
            $ownerData['password'] = Hash::make($validated['owner_password']);
        }

        $company->owner->update($ownerData);

        // if role is company-owner
        if (auth()->user()->role == 'company-owner') {
            return redirect()->route('my-company.show')->with('success', 'company updated successfully.');
        }

        if ($request->query('redirectToList') == 'false') {
            return redirect()->route('companies.show', $id)->with('success', 'company updated successfully.');
        }

        return redirect()->route('companies.index')->with('success', 'company updated successfully.');
    }

    public function destroy(string $id)
    {
        $company = Company::findOrFail($id);

        $company->delete();
        return redirect()->route('companies.index')->with('success', 'company deleted successfully.');
    }

    public function restore(string $id)
    {
        $company = Company::withTrashed()->findOrFail($id);
        $company->restore();
        return redirect()->route('companies.index', ['archived' => 'true'])->with('success', 'company restored successfully.');
    }

    private function getCompany(string $id = null)
    {
        if ($id) {
            return Company::findOrFail($id);
        }
        return Company::where('ownerId', auth()->user()->id)->first();
    }
}
