@extends('layouts.app')

@section('title', 'Admin Details')

@section('content')
<div class="container">
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Back to Admins
        </a>
    </div>

    <div class="card" style="max-width: 700px; margin: 0 auto;">
        <div style="background: #003366; color: white; padding: 1.5rem; border-radius: 10px 10px 0 0;">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <i class='bx bx-user-circle' style="font-size: 4rem;"></i>
                <div>
                    <h1 style="color: white; margin: 0;">{{ $user->name }}</h1>
                    <p style="margin: 0; opacity: 0.9;">Administrator Details</p>
                </div>
            </div>
        </div>
        
        <div style="padding: 2rem;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.25rem; color: #666; font-size: 0.85rem;">Full Name</label>
                    <p style="font-size: 1.1rem; font-weight: bold; margin: 0;">{{ $user->name }}</p>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.25rem; color: #666; font-size: 0.85rem;">Email Address</label>
                    <p style="font-size: 1.1rem; margin: 0;">{{ $user->email }}</p>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.25rem; color: #666; font-size: 0.85rem;">Work ID</label>
                    <p style="font-size: 1.1rem; font-weight: bold; margin: 0;">
                        <span style="background: #e9ecef; padding: 0.25rem 0.75rem; border-radius: 20px;">
                            {{ $user->student_id }}
                        </span>
                    </p>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.25rem; color: #666; font-size: 0.85rem;">Status</label>
                    <p style="margin: 0;">
                        @if($user->is_active)
                            <span style="background: #28a745; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                                <i class='bx bx-check-circle'></i> Active
                            </span>
                        @else
                            <span style="background: #dc3545; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                                <i class='bx bx-x-circle'></i> Inactive
                            </span>
                        @endif
                    </p>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.25rem; color: #666; font-size: 0.85rem;">Role</label>
                    <p style="margin: 0;">
                        <span style="background: #003366; color: white; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem;">
                            <i class='bx bx-shield'></i> Administrator
                        </span>
                    </p>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.25rem; color: #666; font-size: 0.85rem;">Account Created</label>
                    <p style="margin: 0;">{{ $user->created_at->format('F d, Y H:i:s') }}</p>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.25rem; color: #666; font-size: 0.85rem;">Last Updated</label>
                    <p style="margin: 0;">{{ $user->updated_at->format('F d, Y H:i:s') }}</p>
                </div>
            </div>
            
            <hr style="margin: 2rem 0;">
            
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class='bx bx-arrow-back'></i> Back to List
                </a>
                @if($user->id != auth()->id())
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this admin user?');" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class='bx bx-trash'></i> Delete Admin
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection