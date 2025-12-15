@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="dashboard-header mb-4">
        <h1>Dashboard</h1>
        <p class="text-muted">Welcome back, <strong>{{ Auth::guard('admin')->user()->email }}</strong></p>
    </div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" class="me-2">
                <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 2.04 4.907a.75.75 0 0 0-1.06 1.061l5.523 5.52a.75.75 0 0 0 1.071-.03l5.99-5.99a.75.75 0 0 0-.022-1.08z"/>
            </svg>
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="dashboard-cards">
        <a href="{{ route('companies.index') }}" class="dashboard-card-link">
            <div class="dashboard-card">
                <div class="card-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" viewBox="0 0 16 16">
                        <path d="M1.5 0A1.5 1.5 0 0 0 0 1.5v13A1.5 1.5 0 0 0 1.5 16h13a1.5 1.5 0 0 0 1.5-1.5V1.5A1.5 1.5 0 0 0 14.5 0h-13zm1 2h3v1h-3V2zm0 3h3v1h-3V5zm0 3h3v1h-3V8zm3 3h-3v-1h3v1zm4 0h-3v-1h3v1zm0-3h-3v-1h3v1zm0-3h-3V5h3v1zm3 3h-3v-1h3v1zm0-3h-3V5h3v1z"/>
                    </svg>
                </div>
                <div class="card-content">
                    <h3>Companies</h3>
                    <p class="card-number">{{ $companyCount ?? 0 }}</p>
                </div>
            </div>
        </a>

        <a href="{{ route('employees.index') }}" class="dashboard-card-link">
            <div class="dashboard-card">
                <div class="card-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" viewBox="0 0 16 16">
                        <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8Zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.629 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022ZM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816ZM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0Zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z"/>
                    </svg>
                </div>
                <div class="card-content">
                    <h3>Employees</h3>
                    <p class="card-number">{{ $employeeCount ?? 0 }}</p>
                </div>
            </div>
        </a>

    </div>
</div>
@endsection

