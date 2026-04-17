<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // index
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->paginate(5);

        return view('pages.user.index', compact('users'));
    }

    // create
    public function create()
    {
        return view('pages.user.create');
    }

    // store
    public function store(Request $request)
    {
        $validated = $this->validateData($request, true);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()
            ->route('user.index')
            ->with('success', 'User created successfully.');
    }

    // edit (route model binding)
    public function edit(User $user)
    {
        return view('pages.user.edit', compact('user'));
    }

    // update
    public function update(Request $request, User $user)
    {
        $validated = $this->validateData($request);

        // only update password if filled
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()
            ->route('user.index')
            ->with('success', 'User updated successfully.');
    }

    // destroy
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('user.index')
            ->with('success', 'User deleted successfully.');
    }

    // 🔥 reusable validation
    private function validateData(Request $request, $isCreate = false)
    {
        return $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email' . ($isCreate ? '' : ',' . $request->route('user')->id),
            'phone' => 'nullable|max:20',
            'roles' => 'required|in:admin,user',
            'password' => $isCreate ? 'required|min:6' : 'nullable|min:6',
        ]);
    }
}
