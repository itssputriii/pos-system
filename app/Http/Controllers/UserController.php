<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('users.index');
    }

    public function getData()
    {
        return DataTables::of(User::select(['id', 'name', 'username', 'email', 'role', 'status', 'status_display', 'phone_number']))
            ->addColumn('action', function ($user) {
                return '
                    <button class="btn btn-sm btn-primary edit-btn" data-id="' . $user->id . '">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="' . $user->id . '">
                        <i class="fas fa-trash"></i>
                    </button>
                ';
            })
            ->editColumn('role', fn($u) => ucfirst($u->role))
            ->editColumn('status', fn($u) => $u->status == 'active'
                ? '<span class="badge bg-success">Active</span>'
                : '<span class="badge bg-danger">Inactive</span>')
            ->editColumn('status_display', fn($u) => $u->status_display == 'online'
                ? '<span class="badge bg-success">Online</span>'
                : '<span class="badge bg-secondary">Offline</span>')
            ->rawColumns(['action', 'status', 'status_display'])
            ->make(true);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'status' => 'required|in:active,inactive',
            'status_display' => 'required|in:online,offline',
            'role' => 'required|in:admin,kasir,gudang,user',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = new User($request->only([
            'name', 'username', 'email', 'status', 'status_display',
            'about', 'description', 'address', 'phone_number', 'wa_number'
        ]));
        $user->password = Hash::make($request->password);

        $user->role = $request->role;

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/users'), $filename);
            $user->image = $filename;
        }

        if ($request->hasFile('banner')) {
            $filename = time() . '_banner.' . $request->banner->extension();
            $request->banner->move(public_path('images/users'), $filename);
            $user->banner = $filename;
        }

        $user->save();

        return response()->json(['message' => 'User berhasil disimpan!']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return response()->json(['user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'status' => 'required|in:active,inactive',
            'status_display' => 'required|in:online,offline',
            'role' => 'required|in:admin,kasir,gudang,user',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->fill($request->only([
            'name', 'username', 'email', 'status', 'status_display',
            'about', 'description', 'address', 'phone_number', 'wa_number'
        ]));

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->role = $request->role;

        if ($request->hasFile('image')) {
            if ($user->image && file_exists(public_path('images/users/' . $user->image))) {
                unlink(public_path('images/users/' . $user->image));
            }
            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/users'), $filename);
            $user->image = $filename;
        }

        if ($request->hasFile('banner')) {
            if ($user->banner && file_exists(public_path('images/users/' . $user->banner))) {
                unlink(public_path('images/users/' . $user->banner));
            }
            $filename = time() . '_banner.' . $request->banner->extension();
            $request->banner->move(public_path('images/users'), $filename);
            $user->banner = $filename;
        }

        $user->save();

        return response()->json(['message' => 'User berhasil diperbarui!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->image && file_exists(public_path('images/users/' . $user->image))) {
            unlink(public_path('images/users/' . $user->image));
        }
        if ($user->banner && file_exists(public_path('images/users/' . $user->banner))) {
            unlink(public_path('images/users/' . $user->banner));
        }

        $user->delete();

        return response()->json(['message' => 'User berhasil dihapus!']);
    }
}
