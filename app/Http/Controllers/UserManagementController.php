<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', Password::defaults()],
            'role' => ['required', 'in:student_teacher,maintenance,school_admin,system_admin'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'department' => $data['department'] ?? null,
            'phone' => $data['phone'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'USER_CREATED',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'description' => "User account {$user->name} ({$user->role}) created by admin.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.users.index')->with('success', "User account for {$user->name} created successfully.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', Password::defaults()],
            'role' => ['required', 'in:student_teacher,maintenance,school_admin,system_admin'],
            'department' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'department' => $data['department'] ?? null,
            'phone' => $data['phone'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'USER_UPDATED',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'description' => "User account {$user->name} was modified.",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.users.index')->with('success', "User account {$user->name} updated successfully.");
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => !$user->is_active]);
        $statusText = $user->is_active ? 'activated' : 'deactivated';

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'USER_STATUS_TOGGLED',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'description' => "User {$user->name} was {$statusText}.",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', "User account for {$user->name} has been {$statusText}.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Security restriction: You cannot delete your own administrator account.');
        }

        $userName = $user->name;
        $userRole = $user->role;

        // Check for linked relational data to protect audit integrity
        $hasReports = $user->damageReports()->exists();
        $hasAssignedTasks = $user->assignedTasks()->exists();
        $hasCreatedTasks = $user->createdTasks()->exists();
        $hasRepairRecords = $user->repairRecords()->exists();

        if ($hasReports || $hasAssignedTasks || $hasCreatedTasks || $hasRepairRecords) {
            // Soft deactivation to maintain historical audit trail
            $user->update(['is_active' => false]);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => 'USER_DEACTIVATED_FOR_INTEGRITY',
                'subject_type' => User::class,
                'subject_id' => $user->id,
                'description' => "User {$userName} has associated operational reports/tasks. Account was permanently deactivated instead of hard deletion to preserve audit trail.",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            return back()->with('info', "User {$userName} has associated historical records (reports or maintenance tasks). Account has been deactivated to preserve data integrity.");
        }

        $user->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'USER_DELETED',
            'subject_type' => User::class,
            'subject_id' => null,
            'description' => "User account {$userName} ({$userRole}) was deleted by administrator.",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('admin.users.index')->with('success', "User account {$userName} has been deleted successfully.");
    }
}
