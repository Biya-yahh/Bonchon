<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::paginate(10);
        
        // Check if request expects JSON (API)
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $users
            ], 200);
        }
        
        // Return web view
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uname' => 'required|string|max:255|unique:bonchon_db,uname',
            'email' => 'nullable|string|email|max:255|unique:bonchon_db,email',
            'pword' => 'required|string|min:8|confirmed',
            'status' => 'sometimes|string|in:active,inactive,suspended',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'uname' => $request->uname,
            'email' => $request->email,
            'pword' => Hash::make($request->pword),
            'status' => $request->status ?? 'active',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'data' => $user
            ], 201);
        }
        
        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     *
     * @param  int  $uid
     * @return \Illuminate\View\View|\Illuminate\Http\Response
     */
    public function show($uid)
    {
        $user = User::findOrFail($uid);
        
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $user
            ], 200);
        }
        
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     *
     * @param  int  $uid
     * @return \Illuminate\View\View
     */
    public function edit($uid)
    {
        $user = User::findOrFail($uid);
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $uid
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function update(Request $request, $uid)
    {
        $user = User::findOrFail($uid);

        $validator = Validator::make($request->all(), [
            'uname' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('bonchon_db', 'uname')->ignore($user->uid, 'uid'),
            ],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('bonchon_db', 'email')->ignore($user->uid, 'uid'),
            ],
            'pword' => 'sometimes|string|min:8|confirmed',
            'status' => 'sometimes|string|in:active,inactive,suspended',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($request->has('uname')) {
            $user->uname = $request->uname;
        }

        if ($request->has('email')) {
            $user->email = $request->email;
        }

        if ($request->has('pword') && $request->pword) {
            $user->pword = Hash::make($request->pword);
        }

        if ($request->has('status')) {
            $user->status = $request->status;
        }

        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'User updated successfully',
                'data' => $user
            ], 200);
        }
        
        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     *
     * @param  int  $uid
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function destroy($uid)
    {
        $user = User::findOrFail($uid);

        // Prevent deleting your own account
        if (auth()->check() && auth()->id() == $user->uid) {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot delete your own account'
                ], 403);
            }
            
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully'
            ], 200);
        }
        
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    /**
     * Search for users by uname or email.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'query' => 'required|string|min:2'
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()->withErrors($validator);
        }

        $users = User::where('uname', 'like', "%{$request->query}%")
                    ->orWhere('email', 'like', "%{$request->query}%")
                    ->paginate(10);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $users
            ], 200);
        }
        
        return view('users.index', compact('users'));
    }

    /**
     * Get the authenticated user's profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\Response
     */
    public function profile(Request $request)
    {
        $user = $request->user();
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $user
            ], 200);
        }
        
        return view('profile.show', compact('user'));
    }

    /**
     * Show the form for editing the authenticated user's profile.
     *
     * @return \Illuminate\View\View
     */
    public function editProfile()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update the authenticated user's profile.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'uname' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('bonchon_db', 'uname')->ignore($user->uid, 'uid'),
            ],
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('bonchon_db', 'email')->ignore($user->uid, 'uid'),
            ],
            'pword' => 'sometimes|string|min:8|confirmed',
            'current_password' => 'required_with:pword|current_password',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if ($request->has('uname')) {
            $user->uname = $request->uname;
        }

        if ($request->has('email')) {
            $user->email = $request->email;
        }

        if ($request->has('pword') && $request->pword) {
            $user->pword = Hash::make($request->pword);
        }

        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'data' => $user
            ], 200);
        }
        
        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }

    /**
     * Update user status (activate/suspend).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $uid
     * @return \Illuminate\Http\Response
     */
    public function updateStatus(Request $request, $uid)
    {
        $user = User::findOrFail($uid);

        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:active,inactive,suspended'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user->status = $request->status;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User status updated successfully',
            'data' => $user
        ], 200);
    }

    /**
     * Get all users with optional filtering (API only).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getAllUsers(Request $request)
    {
        $query = User::query();

        // Optional filters
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('uname', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('sort_by')) {
            $direction = $request->get('sort_direction', 'asc');
            $query->orderBy($request->sort_by, $direction);
        }

        $users = $request->has('per_page') 
            ? $query->paginate($request->per_page)
            : $query->get();

        return response()->json([
            'success' => true,
            'data' => $users
        ], 200);
    }
}