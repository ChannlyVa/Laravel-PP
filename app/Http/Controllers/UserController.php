<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth.checker:view_user')->only(['index', 'show']);
        $this->middleware('auth.checker:create_user')->only(['create', 'store']);
        $this->middleware('auth.checker:edit_user')->only(['edit', 'update']);
        $this->middleware('auth.checker:delete_user')->only(['destroy']);
    }

    //
    public function index()
    {
        $users = User::with('role')->orderBy('id', 'desc')->paginate(10);
        return  view('users.index', compact('users'));
    }
    public function create()
    {
        $roles = Role::all();
        return  view('users.create', compact('roles'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:2|max:50|confirmed',
            'status' => 'required|in:0,1',
            'role_id' => 'required|exists:roles,id',

        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'status' => $request->status,
            'role_id' => $request->role_id,
        ]);
        return redirect()->route('user.index')->with('success', 'User created successfully');
    }
    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:2|max:50',
            'status' => 'required|in:0,1',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->status = $request->status;
        $user->role_id = $request->role_id;
        if ($request->filled('password')) {
            $user->password = $request->password; // auto-hashed by model
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'User updated successfully');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('users.show', compact('user'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('user.index')->with('success', 'User deleted successfully');
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('users.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login-form')->with('error', 'User not authenticated.');
        }

        $user = User::find($user->id); // Re-fetch user to ensure it's a fresh Eloquent model

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:2|max:50|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = $request->password;
        }

        $user->save();

        Auth::logout();

        return redirect()->route('login-form')->with('success', 'Profile updated successfully. Please login again.');
    }
}
