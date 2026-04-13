<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || auth()->user()->status !== 'admin') {
                return redirect('/login')->with('error', 'Unauthorized access. Admin only.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();
        $adminCount = User::where('status', 'admin')->count();
        $suspendedCount = User::where('status', 'suspended')->count();
        $inactiveCount = User::where('status', 'inactive')->count();
        
        return view('admin.dashboard', compact('totalUsers', 'activeUsers', 'adminCount', 'suspendedCount', 'inactiveCount'));
    }

    public function users(Request $request)
    {
        $search = $request->get('search');
        
        if ($search) {
            $users = User::where('user_name', 'like', "%{$search}%")
                        ->orWhere('user_id', 'like', "%{$search}%")
                        ->orderBy('user_id', 'desc')
                        ->paginate(10);
        } else {
            $users = User::orderBy('user_id', 'desc')->paginate(10);
        }
        
        return view('admin.users', compact('users'));
    }

    public function search(Request $request)
    {
        $search = $request->get('search');
        $users = User::where('user_name', 'like', "%{$search}%")
                    ->orWhere('user_id', 'like', "%{$search}%")
                    ->paginate(10);
        
        return view('admin.users', compact('users'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_name' => 'required|string|max:255|unique:tbl_user,user_name',
            'password' => 'required|string|min:6',
            'status' => 'required|in:active,inactive,suspended,admin',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'user_name' => $request->user_name,
            'user_password' => Hash::make($request->password),
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'User created successfully', 
            'user' => $user
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'user_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tbl_user', 'user_name')->ignore($user->user_id, 'user_id'),
            ],
            'status' => 'required|in:active,inactive,suspended,admin',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $user->user_name = $request->user_name;
        
        if ($request->filled('password')) {
            $user->user_password = Hash::make($request->password);
        }
        
        $user->status = $request->status;
        $user->save();

        return response()->json([
            'success' => true, 
            'message' => 'User updated successfully', 
            'user' => $user
        ]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->user_id === auth()->user()->user_id) {
            return response()->json(['success' => false, 'message' => 'You cannot delete your own account'], 403);
        }
        
        $user->delete();
        return response()->json(['success' => true, 'message' => 'User deleted successfully']);
    }
}