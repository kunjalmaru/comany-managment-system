<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with('company')->orderBy('created_at', 'desc')->paginate(5);
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $companies = Company::where('status', 1)->orderBy('name')->get();
        return view('employees.create', compact('companies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation rules
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'company_id' => [
                'required',
                'exists:companies,id',
                function ($attribute, $value, $fail) {
                    $company = Company::find($value);
                    if ($company && $company->status != 1) {
                        $fail('Employees can only be added to active companies.');
                    }
                },
            ],
            'email' => 'required|email|unique:employees,email|max:100',
            'phone_no' => 'required|string|max:20',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:1,2',
        ];

        // Custom validation messages
        $messages = [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'company_id.required' => 'Company selection is required.',
            'company_id.exists' => 'Selected company does not exist.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email must not exceed 100 characters.',
            'email.unique' => 'This email is already registered.',
            'phone_no.required' => 'Phone number is required.',
            'profile_image.image' => 'Profile image must be an image file.',
            'profile_image.mimes' => 'Profile image must be jpeg, png, jpg, or gif.',
            'profile_image.max' => 'Profile image size must not exceed 2MB.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be either Active or Inactive.',
        ];

        $validated = $request->validate($rules, $messages);

        // Handle profile image upload
        $profileImagePath = null;
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            
            // Generate filename: currenttime_employee
            $filename = time() . '_employee.' . $image->getClientOriginalExtension();
            
            // Create employee directory if it doesn't exist
            $directory = 'employee';
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            
            // Resize and store image using GD library
            $imagePath = $image->getRealPath();
            $imageInfo = getimagesize($imagePath);
            $mimeType = $imageInfo['mime'];
            
            // Create image resource based on mime type
            switch ($mimeType) {
                case 'image/jpeg':
                    $sourceImage = imagecreatefromjpeg($imagePath);
                    break;
                case 'image/png':
                    $sourceImage = imagecreatefrompng($imagePath);
                    break;
                case 'image/gif':
                    $sourceImage = imagecreatefromgif($imagePath);
                    break;
                default:
                    $sourceImage = imagecreatefromjpeg($imagePath);
            }
            
            // Create new 100x100 image
            $newImage = imagecreatetruecolor(100, 100);
            
            // Preserve transparency for PNG and GIF
            if ($mimeType == 'image/png' || $mimeType == 'image/gif') {
                imagealphablending($newImage, false);
                imagesavealpha($newImage, true);
                $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
                imagefilledrectangle($newImage, 0, 0, 100, 100, $transparent);
            }
            
            // Resize image
            imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, 100, 100, $imageInfo[0], $imageInfo[1]);
            
            // Save resized image to temporary location
            $tempPath = sys_get_temp_dir() . '/' . $filename;
            switch ($mimeType) {
                case 'image/jpeg':
                    imagejpeg($newImage, $tempPath, 90);
                    break;
                case 'image/png':
                    imagepng($newImage, $tempPath, 9);
                    break;
                case 'image/gif':
                    imagegif($newImage, $tempPath);
                    break;
            }
            
            // Store resized image
            $path = $directory . '/' . $filename;
            Storage::disk('public')->put($path, file_get_contents($tempPath));
            
            // Clean up
            imagedestroy($sourceImage);
            imagedestroy($newImage);
            @unlink($tempPath);
            
            $profileImagePath = $path;
        }

        // Create employee
        Employee::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'company_id' => $validated['company_id'],
            'email' => $validated['email'],
            'phone_no' => $validated['phone_no'],
            'profile_image' => $profileImagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);
        
        // Get active companies
        $companies = Company::where('status', 1)->orderBy('name')->get();
        
        // If employee's current company is inactive, add it to the list so it's visible
        if ($employee->company && $employee->company->status != 1) {
            $companies->prepend($employee->company);
        }
        
        return view('employees.edit', compact('employee', 'companies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);
        
        // Validation rules
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'company_id' => [
                'required',
                'exists:companies,id',
                function ($attribute, $value, $fail) {
                    $company = Company::find($value);
                    if ($company && $company->status != 1) {
                        $fail('Employees can only be added to active companies.');
                    }
                },
            ],
            'email' => 'required|email|unique:employees,email,' . $id . '|max:100',
            'phone_no' => 'required|string|max:20',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:1,2',
        ];

        // Custom validation messages
        $messages = [
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'company_id.required' => 'Company selection is required.',
            'company_id.exists' => 'Selected company does not exist.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Email must not exceed 100 characters.',
            'email.unique' => 'This email is already registered.',
            'phone_no.required' => 'Phone number is required.',
            'profile_image.image' => 'Profile image must be an image file.',
            'profile_image.mimes' => 'Profile image must be jpeg, png, jpg, or gif.',
            'profile_image.max' => 'Profile image size must not exceed 2MB.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be either Active or Inactive.',
        ];

        $validated = $request->validate($rules, $messages);

        // Handle profile image upload
        $profileImagePath = $employee->profile_image;
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($employee->profile_image && Storage::disk('public')->exists($employee->profile_image)) {
                Storage::disk('public')->delete($employee->profile_image);
            }
            
            $image = $request->file('profile_image');
            $filename = time() . '_employee.' . $image->getClientOriginalExtension();
            $directory = 'employee';
            
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            
            // Resize and store image using GD library
            $imagePath = $image->getRealPath();
            $imageInfo = getimagesize($imagePath);
            $mimeType = $imageInfo['mime'];
            
            switch ($mimeType) {
                case 'image/jpeg':
                    $sourceImage = imagecreatefromjpeg($imagePath);
                    break;
                case 'image/png':
                    $sourceImage = imagecreatefrompng($imagePath);
                    break;
                case 'image/gif':
                    $sourceImage = imagecreatefromgif($imagePath);
                    break;
                default:
                    $sourceImage = imagecreatefromjpeg($imagePath);
            }
            
            $newImage = imagecreatetruecolor(100, 100);
            
            if ($mimeType == 'image/png' || $mimeType == 'image/gif') {
                imagealphablending($newImage, false);
                imagesavealpha($newImage, true);
                $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
                imagefilledrectangle($newImage, 0, 0, 100, 100, $transparent);
            }
            
            imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, 100, 100, $imageInfo[0], $imageInfo[1]);
            
            $tempPath = sys_get_temp_dir() . '/' . $filename;
            switch ($mimeType) {
                case 'image/jpeg':
                    imagejpeg($newImage, $tempPath, 90);
                    break;
                case 'image/png':
                    imagepng($newImage, $tempPath, 9);
                    break;
                case 'image/gif':
                    imagegif($newImage, $tempPath);
                    break;
            }
            
            $path = $directory . '/' . $filename;
            Storage::disk('public')->put($path, file_get_contents($tempPath));
            
            imagedestroy($sourceImage);
            imagedestroy($newImage);
            @unlink($tempPath);
            
            $profileImagePath = $path;
        }

        // Update employee
        $employee->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'company_id' => $validated['company_id'],
            'email' => $validated['email'],
            'phone_no' => $validated['phone_no'],
            'profile_image' => $profileImagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        
        // Delete profile image if exists
        if ($employee->profile_image && Storage::disk('public')->exists($employee->profile_image)) {
            Storage::disk('public')->delete($employee->profile_image);
        }
        
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully!');
    }
}
