<?php

namespace App\Http\Controllers\Dash;

use App\Http\Controllers\Controller;
use App\Http\Requests\DashProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index(Request $req)
    {
        $query = User::query();

        if ($req->has('q') && $req->q != null) {
            $query->where(function ($q) use ($req) {
                $q->where('first_name', 'like', '%' . $req->q . '%')
                    ->orWhere('last_name', 'like', '%' . $req->q . '%')
                    ->orWhere('email', 'like', '%' . $req->q . '%');
            });
        }

        // Show all users regardless of activation status
        $users = $query->latest()->paginate(10);

        return view('app.dash.users.index', compact('users'));
    }

    public function create()
    {
        return view('app.dash.users.create');
    }

    public function store(Request $request)
    {
        // For admin creating users, could implement later
        return redirect()->route('admin.users.index');
    }

    public function show(User $user)
    {
        return view('app.dash.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('app.dash.users.edit', compact('user'));
    }

    public function update(DashProfileUpdateRequest $request, User $user)
    {
        $validated = $request->validated();

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        // Toggle user activation status instead of deleting
        $newStatus = !$user->is_active;
        $user->update(['is_active' => $newStatus]);

        $statusMessage = $newStatus ? 'activated' : 'deactivated';
        return redirect()->route('admin.users.index')->with('success', "User {$statusMessage} successfully.");
    }
}
