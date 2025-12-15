<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Employee;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = Company::orderBy('created_at', 'desc')->paginate(5);
        return view('companies.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Trim the company name
        $request->merge(['name' => trim($request->name)]);
        
        $existingCompany = Company::whereRaw('LOWER(name) = ?', [strtolower($request->name)])->first();
        if ($existingCompany) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['name' => 'This company name already exists. Company names must be unique.']);
        }
        
        $rules = [
            'name' => 'required|string|max:255|unique:companies,name',
            'email' => 'required|email|max:100',
            'website' => ['required', 'max:255', 'regex:/^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/i'],
            'status' => 'required|in:1,2',
        ];

        $messages = [
            'name.required' => 'Company name is required.',
            'name.string' => 'Company name must be a valid string.',
            'name.max' => 'Company name must not exceed 255 characters.',
            'name.unique' => 'This company name already exists. Company names must be unique.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email must not exceed 100 characters.',
            'website.required' => 'Website is required.',
            'website.regex' => 'Please enter a valid website domain (e.g., example.com or www.example.com).',
            'website.max' => 'Website must not exceed 255 characters.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be either Active or Inactive.',
        ];

        $validated = $request->validate($rules, $messages);

        Company::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'website' => trim($validated['website']),
            'status' => $validated['status'],
        ]);

        return redirect()->route('companies.index')
            ->with('success', 'Company added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $company = Company::findOrFail($id);
        return view('companies.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $company = Company::findOrFail($id);
        
        $request->merge(['name' => trim($request->name)]);
        
        $existingCompany = Company::whereRaw('LOWER(name) = ?', [strtolower($request->name)])
            ->where('id', '!=', $id)
            ->first();
        if ($existingCompany) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['name' => 'This company name already exists. Company names must be unique.']);
        }
        
        $rules = [
            'name' => 'required|string|max:255|unique:companies,name,' . $id,
            'email' => 'required|email|max:100',
            'website' => ['required', 'max:255', 'regex:/^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/i'],
            'status' => 'required|in:1,2',
        ];

        $messages = [
            'name.required' => 'Company name is required.',
            'name.string' => 'Company name must be a valid string.',
            'name.max' => 'Company name must not exceed 255 characters.',
            'name.unique' => 'This company name already exists. Company names must be unique.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email must not exceed 100 characters.',
            'website.required' => 'Website is required.',
            'website.regex' => 'Please enter a valid website domain (e.g., example.com or www.example.com).',
            'website.max' => 'Website must not exceed 255 characters.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be either Active or Inactive.',
        ];

        $validated = $request->validate($rules, $messages);

        $company->update([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'website' => trim($validated['website']),
            'status' => $validated['status'],
        ]);

        return redirect()->route('companies.index')
            ->with('success', 'Company updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $company = Company::findOrFail($id);
        
        // Check if company has employees
        if ($company->employees()->count() > 0) {
            return redirect()->route('companies.index')
                ->with('error', 'Cannot delete company. It has associated employees.');
        }
        
        $company->delete();

        return redirect()->route('companies.index')
            ->with('success', 'Company deleted successfully!');
    }
}
