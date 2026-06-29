@extends('layouts.app')

@section('title', 'Manage Administrators')

@section('content')
<style>
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }
</style>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <h1 style="color: #003366; margin: 0;">
            <i class='bx bx-user-circle'></i> Manage Administrators
        </h1>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class='bx bx-user-plus'></i> Add New Admin
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                <i class='bx bx-arrow-back'></i> Back to Dashboard
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success" style="background: #d4edda; border: 1px solid #28a745; border-radius: 10px; padding: 1rem; margin-bottom: 2rem;">
            <i class='bx bx-check-circle' style="color: #28a745;"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error" style="background: #f8d7da; border: 1px solid #dc3545; border-radius: 10px; padding: 1rem; margin-bottom: 2rem;">
            <i class='bx bx-error-circle' style="color: #dc3545;"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        @if($admins->count() > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid #003366;">
                            <th style="padding: 1rem; text-align: left;">#</th>
                            <th style="padding: 1rem; text-align: left;">Name</th>
                            <th style="padding: 1rem; text-align: left;">Email</th>
                            <th style="padding: 1rem; text-align: left;">Work ID</th>
                            <th style="padding: 1rem; text-align: left;">Created At</th>
                            <th style="padding: 1rem; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $index => $admin)
                        <tr style="border-bottom: 1px solid #ddd;">
                            <td style="padding: 1rem;">{{ $admins->firstItem() + $index }}</td>
                            <td style="padding: 1rem;">
                                <strong>{{ $admin->name }}</strong>
                                @if($admin->id == auth()->id())
                                    <span style="background: #28a745; color: white; padding: 0.2rem 0.5rem; border-radius: 20px; font-size: 0.7rem; margin-left: 0.5rem;">You</span>
                                @endif
                            </td>
                            <td style="padding: 1rem;">{{ $admin->email }}</td>
                            <td style="padding: 1rem;">
                                <span style="background: #e9ecef; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                                    {{ $admin->student_id }}
                                </span>
                            </td>
                            <td style="padding: 1rem;">{{ $admin->created_at->format('M d, Y') }}</td>
                            <td style="padding: 1rem; text-align: center;">
                                <div class="action-buttons">
                                    <!-- View Button -->
                                    <a href="{{ route('admin.users.show', $admin) }}" class="btn btn-info btn-sm" style="background: #17a2b8; color: white; display: inline-flex; align-items: center; gap: 0.3rem;">
                                        <i class='bx bx-show'></i> View
                                    </a>
                                    
                                    <!-- Delete Button (cannot delete yourself) -->
                                    @if($admin->id != auth()->id())
                                    <form action="{{ route('admin.users.destroy', $admin) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this admin user? This action cannot be undone.');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="display: inline-flex; align-items: center; gap: 0.3rem;">
                                            <i class='bx bx-trash'></i> Delete
                                        </button>
                                    </form>
                                    @else
                                        <span style="background: #6c757d; color: white; padding: 0.25rem 0.5rem; border-radius: 5px; font-size: 0.75rem;">
                                            <i class='bx bx-lock'></i> Can't delete self
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top: 1.5rem;">
                {{ $admins->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 3rem;">
                <i class='bx bx-user-x' style="font-size: 4rem; color: #6c757d;"></i>
                <h3 style="color: #6c757d; margin: 1rem 0;">No Admin Users Found</h3>
                <p style="color: #666;">Click the "Add New Admin" button to create your first administrator.</p>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary" style="margin-top: 1rem;">
                    <i class='bx bx-user-plus'></i> Add New Admin
                </a>
            </div>
        @endif
    </div>
</div>
@endsection