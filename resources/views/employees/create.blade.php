@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="breadcrumb-container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('dashboard') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>
                    </svg>
                    Dashboard
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('employees.index') }}">Employees</a>
            </li>
            <li class="breadcrumb-item active">Add New Employee</li>
        </ol>
    </nav>

    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-3 mb-md-0">
                    <h1 class="h3 mb-1">Add New Employee</h1>
                    <p class="text-muted mb-0">Fill in the employee information below</p>
                </div>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" class="me-2">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Back to Employees
                </a>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h5 class="alert-heading mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" class="me-2">
                            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                        </svg>
                        Please fix the following errors:
                    </h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data" id="employeeForm" novalidate>
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="first_name" class="form-label">
                                    First Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       id="first_name" 
                                       name="first_name" 
                                       class="form-control @error('first_name') is-invalid @enderror" 
                                       value="{{ old('first_name') }}" 
                                       required 
                                       autofocus
                                       maxlength="255">
                                <div class="invalid-feedback" id="first_name_error"></div>
                                @error('first_name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="last_name" class="form-label">
                                    Last Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       id="last_name" 
                                       name="last_name" 
                                       class="form-control @error('last_name') is-invalid @enderror" 
                                       value="{{ old('last_name') }}" 
                                       required
                                       maxlength="255">
                                <div class="invalid-feedback" id="last_name_error"></div>
                                @error('last_name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="email" class="form-label">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       id="email" 
                                       name="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" 
                                       required
                                       maxlength="100">
                                <div class="invalid-feedback" id="email_error"></div>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone_no" class="form-label">
                                    Phone Number <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       id="phone_no" 
                                       name="phone_no" 
                                       class="form-control @error('phone_no') is-invalid @enderror" 
                                       value="{{ old('phone_no') }}" 
                                       required
                                       maxlength="20"
                                       pattern="[0-9+\-\s()]+">
                                <div class="invalid-feedback" id="phone_no_error"></div>
                                @error('phone_no')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Format: +1234567890 or (123) 456-7890</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="company_id" class="form-label">
                                    Company <span class="text-danger">*</span>
                                </label>
                                <select id="company_id" 
                                        name="company_id" 
                                        class="form-select @error('company_id') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Select a Company --</option>
                                    @foreach($companies as $company)
                                        <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback" id="company_id_error"></div>
                                @error('company_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select id="status" 
                                        name="status" 
                                        class="form-select @error('status') is-invalid @enderror" 
                                        required>
                                    <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="2" {{ old('status') == '2' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                <div class="invalid-feedback" id="status_error"></div>
                                @error('status')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="profile_image" class="form-label">Profile Image</label>
                                <input type="file" 
                                       id="profile_image" 
                                       name="profile_image" 
                                       class="form-control @error('profile_image') is-invalid @enderror" 
                                       accept="image/jpeg,image/png,image/jpg,image/gif">
                                <div class="invalid-feedback" id="profile_image_error"></div>
                                @error('profile_image')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted d-block mt-1">
                                    Optional. Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB. Image will be resized to 100x100 pixels.
                                </small>
                                <div id="image-preview" class="mt-3"></div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary" id="submitBtn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" class="me-2">
                                            <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/>
                                        </svg>
                                        Add Employee
                                    </button>
                                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('employeeForm');
    const imageInput = document.getElementById('profile_image');
    const imagePreview = document.getElementById('image-preview');
    
    // Image preview
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        const errorDiv = document.getElementById('profile_image_error');
        
        if (file) {
            // Validate file size (2MB = 2097152 bytes)
            if (file.size > 2097152) {
                imageInput.classList.add('is-invalid');
                errorDiv.textContent = 'Profile image size must not exceed 2MB.';
                imagePreview.innerHTML = '';
                return;
            }
            
            // Validate file type
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                imageInput.classList.add('is-invalid');
                errorDiv.textContent = 'Profile image must be jpeg, png, jpg, or gif.';
                imagePreview.innerHTML = '';
                return;
            }
            
            imageInput.classList.remove('is-invalid');
            errorDiv.textContent = '';
            
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.innerHTML = `
                    <div class="border rounded p-2 d-inline-block">
                        <img src="${e.target.result}" alt="Preview" class="img-thumbnail" style="max-width: 100px; max-height: 100px; object-fit: cover;">
                        <p class="small text-muted mb-0 mt-2">Preview (will be resized to 100x100)</p>
                    </div>
                `;
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.innerHTML = '';
        }
    });

    // Front-end validation
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        let isValid = true;
        
        // Reset previous validation
        form.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        form.querySelectorAll('.invalid-feedback').forEach(el => {
            el.textContent = '';
        });
        
        // Validate First Name
        const firstName = document.getElementById('first_name');
        if (!firstName.value.trim()) {
            showError(firstName, 'first_name_error', 'First name is required.');
            isValid = false;
        } else if (firstName.value.trim().length > 255) {
            showError(firstName, 'first_name_error', 'First name must not exceed 255 characters.');
            isValid = false;
        }
        
        // Validate Last Name
        const lastName = document.getElementById('last_name');
        if (!lastName.value.trim()) {
            showError(lastName, 'last_name_error', 'Last name is required.');
            isValid = false;
        } else if (lastName.value.trim().length > 255) {
            showError(lastName, 'last_name_error', 'Last name must not exceed 255 characters.');
            isValid = false;
        }
        
        // Validate Email
        const email = document.getElementById('email');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!email.value.trim()) {
            showError(email, 'email_error', 'Email is required.');
            isValid = false;
        } else if (!emailRegex.test(email.value)) {
            showError(email, 'email_error', 'Please enter a valid email address.');
            isValid = false;
        } else if (email.value.length > 100) {
            showError(email, 'email_error', 'Email must not exceed 100 characters.');
            isValid = false;
        }
        
        // Validate Phone
        const phone = document.getElementById('phone_no');
        if (!phone.value.trim()) {
            showError(phone, 'phone_no_error', 'Phone number is required.');
            isValid = false;
        } else if (phone.value.length > 20) {
            showError(phone, 'phone_no_error', 'Phone number must not exceed 20 characters.');
            isValid = false;
        }
        
        // Validate Company
        const company = document.getElementById('company_id');
        if (!company.value) {
            showError(company, 'company_id_error', 'Company selection is required.');
            isValid = false;
        }
        
        // Validate Status
        const status = document.getElementById('status');
        if (!status.value) {
            showError(status, 'status_error', 'Status is required.');
            isValid = false;
        }
        
        // Validate Profile Image (if provided)
        if (imageInput.files.length > 0) {
            const file = imageInput.files[0];
            if (file.size > 2097152) {
                showError(imageInput, 'profile_image_error', 'Profile image size must not exceed 2MB.');
                isValid = false;
            }
            const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                showError(imageInput, 'profile_image_error', 'Profile image must be jpeg, png, jpg, or gif.');
                isValid = false;
            }
        }
        
        if (isValid) {
            form.submit();
        } else {
            // Scroll to first error
            const firstError = form.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        }
    });
    
    // Real-time validation on blur
    const inputs = form.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(input);
        });
        
        input.addEventListener('input', function() {
            if (input.classList.contains('is-invalid')) {
                validateField(input);
            }
        });
    });
    
    function validateField(field) {
        const errorDiv = document.getElementById(field.id + '_error');
        
        switch(field.id) {
            case 'first_name':
                if (!field.value.trim()) {
                    showError(field, 'first_name_error', 'First name is required.');
                } else if (field.value.trim().length > 255) {
                    showError(field, 'first_name_error', 'First name must not exceed 255 characters.');
                } else {
                    clearError(field, 'first_name_error');
                }
                break;
                
            case 'last_name':
                if (!field.value.trim()) {
                    showError(field, 'last_name_error', 'Last name is required.');
                } else if (field.value.trim().length > 255) {
                    showError(field, 'last_name_error', 'Last name must not exceed 255 characters.');
                } else {
                    clearError(field, 'last_name_error');
                }
                break;
                
            case 'email':
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!field.value.trim()) {
                    showError(field, 'email_error', 'Email is required.');
                } else if (!emailRegex.test(field.value)) {
                    showError(field, 'email_error', 'Please enter a valid email address.');
                } else if (field.value.length > 255) {
                    showError(field, 'email_error', 'Email must not exceed 100 characters.');
                } else {
                    clearError(field, 'email_error');
                }
                break;
                
            case 'phone_no':
                if (!field.value.trim()) {
                    showError(field, 'phone_no_error', 'Phone number is required.');
                } else if (field.value.length > 20) {
                    showError(field, 'phone_no_error', 'Phone number must not exceed 20 characters.');
                } else {
                    clearError(field, 'phone_no_error');
                }
                break;
                
            case 'company_id':
                if (!field.value) {
                    showError(field, 'company_id_error', 'Company selection is required.');
                } else {
                    clearError(field, 'company_id_error');
                }
                break;
                
            case 'status':
                if (!field.value) {
                    showError(field, 'status_error', 'Status is required.');
                } else {
                    clearError(field, 'status_error');
                }
                break;
        }
    }
    
    function showError(field, errorId, message) {
        field.classList.add('is-invalid');
        const errorDiv = document.getElementById(errorId);
        if (errorDiv) {
            errorDiv.textContent = message;
        }
    }
    
    function clearError(field, errorId) {
        field.classList.remove('is-invalid');
        const errorDiv = document.getElementById(errorId);
        if (errorDiv) {
            errorDiv.textContent = '';
        }
    }
});
</script>
@endsection

