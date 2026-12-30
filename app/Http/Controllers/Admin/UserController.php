<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display all registered users.
     */
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Display the user registration form.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Register a new administrator or teacher.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['administrator', 'teacher'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
            'status' => 'active',
        ]);

        $message = $user->role === 'teacher'
            ? 'Teacher account created successfully.'
            : 'Administrator account created successfully.';

        return redirect()
            ->route('admin.users.index')
            ->with('success', $message);
    }

    /**
     * Display the user editing form.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update an existing user account.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'role' => [
                'required',
                Rule::in(['administrator', 'teacher']),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account updated successfully.');
    }

    /**
     * Activate or deactivate a teacher account.
     */
    public function toggleStatus(User $user)
    {
        if ($user->role !== 'teacher') {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Only teacher accounts can be deactivated.');
        }

        $user->status = $user->status === 'active'
            ? 'inactive'
            : 'active';

        $user->save();

        $message = $user->status === 'active'
            ? 'Teacher account activated successfully.'
            : 'Teacher account deactivated successfully.';

        return redirect()
            ->route('admin.users.index')
            ->with('success', $message);
    }

    /**
     * Delete a user account.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.users.index')
                ->with(
                    'error',
                    'You cannot delete your own account while signed in.'
                );
        }

        if (
            $user->role === 'administrator' &&
            User::where('role', 'administrator')->count() <= 1
        ) {
            return redirect()
                ->route('admin.users.index')
                ->with(
                    'error',
                    'The last administrator account cannot be deleted.'
                );
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account deleted successfully.');
    }
}
