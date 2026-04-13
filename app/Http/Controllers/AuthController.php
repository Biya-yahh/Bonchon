<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showWelcome()
    {
        // Always logout any existing session when showing welcome screen
        if (Auth::check()) {
            Auth::logout();
            session()->flush();
            session()->regenerate();
        }
        
        return view('welcome');
    }

    public function showLogin()
    {
        // If user is already logged in, redirect to appropriate page
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->status === 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/menu');
        }
        return view('login');
    }

    public function showRegister()
    {
        // If user is already logged in, redirect to menu
        if (Auth::check()) {
            return redirect('/menu');
        }
        return view('register');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'uname' => 'required|string',
            'pword' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $user = User::where('user_name', $request->uname)->first();

        if (!$user || !Hash::check($request->pword, $user->user_password)) {
            return response()->json(['success' => false, 'message' => 'Invalid username or password'], 401);
        }

        if ($user->status === 'suspended') {
            return response()->json(['success' => false, 'message' => 'Your account has been suspended'], 403);
        }

        if ($user->status === 'inactive') {
            return response()->json(['success' => false, 'message' => 'Your account is inactive'], 403);
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->status === 'admin') {
            $redirect = '/admin/dashboard';
        } else {
            $redirect = '/menu';
        }

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'redirect' => $redirect,
            'is_admin' => $user->status === 'admin'
        ]);
    }

    public function register(Request $request)
{
    $validator = Validator::make($request->all(), [
        'uname' => 'required|string|min:3|max:255|unique:tbl_user,user_name',
        'pword' => 'required|string|min:6|confirmed',
    ]);

    if ($validator->fails()) {
        return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
    }

    // Create the user but DO NOT log them in
    $user = User::create([
        'user_name' => $request->uname,
        'user_password' => Hash::make($request->pword),
        'status' => 'active',
    ]);

    // Return success without logging in
    return response()->json([
        'success' => true,
        'message' => 'Registration successful! Please login to continue.',
        'redirect' => '/login'
    ]);
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}