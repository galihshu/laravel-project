@extends('layouts.app')

@section('title', 'Employee Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-person-badge"></i> Employee Details</h5>
                <div>
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 text-center">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                            <i class="bi bi-person-fill display-1 text-primary"></i>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h3 class="mb-3">{{ $employee->name }}</h3>
                        <p class="mb-2"><strong>Position:</strong> {{ $employee->position }}</p>
                        <p class="mb-2"><strong>Department:</strong> {{ $employee->department }}</p>
                        <p class="mb-2">
                            <strong>Status:</strong> 
                            <span class="badge bg-{{ $employee->status == 'active' ? 'success' : ($employee->status == 'inactive' ? 'warning' : 'danger') }}">
                                {{ ucfirst($employee->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="bi bi-info-circle"></i> Contact Information</h5>
                        <p class="mb-2"><strong>Email:</strong> {{ $employee->email }}</p>
                        <p class="mb-2"><strong>Phone:</strong> {{ $employee->phone }}</p>
                        @if($employee->address)
                            <p class="mb-2"><strong>Address:</strong><br>{{ nl2br($employee->address) }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="bi bi-briefcase"></i> Employment Details</h5>
                        <p class="mb-2"><strong>Salary:</strong> ${{ number_format($employee->salary, 2) }}</p>
                        <p class="mb-2"><strong>Hire Date:</strong> {{ $employee->hire_date->format('F d, Y') }}</p>
                        <p class="mb-2"><strong>Years of Service:</strong> {{ $employee->hire_date->diffInYears(now()) }} years</p>
                    </div>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to List
                    </a>
                    <div>
                        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning me-2">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this employee?')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
