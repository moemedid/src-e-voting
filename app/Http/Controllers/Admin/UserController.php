<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * List all admin users
     */
    public function index()
    {
        $admins = User::where('is_admin', true)->paginate(20);
        return view('admin.users.index', compact('admins'));
    }

    /**
     * Show form to create new admin
     */
    public function createAdmin()
    {
        return view('admin.users.create-admin');
    }

    /**
     * Store new admin user
     */
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'work_id' => 'required|string|unique:users,student_id',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'work_id.required' => 'The Work ID field is required.',
            'work_id.unique' => 'This Work ID is already taken.',
            'name.required' => 'The full name field is required.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'student_id' => $request->work_id,
            'password' => Hash::make($request->password),
            'is_admin' => true,
            'is_active' => true,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Admin user created successfully.');
    }

    /**
     * Show a specific admin user details (READ)
     */
    public function show(User $user)
    {
        // Check if user is admin
        if (!$user->is_admin) {
            return redirect()->route('admin.users.index')
                ->with('error', 'This user is not an administrator.');
        }
        
        return view('admin.users.show', compact('user'));
    }

    /**
     * Delete an admin user
     */
    public function destroy(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        // Check if user is admin
        if (!$user->is_admin) {
            return redirect()->route('admin.users.index')
                ->with('error', 'This user is not an administrator.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Admin user deleted successfully.');
    }
}