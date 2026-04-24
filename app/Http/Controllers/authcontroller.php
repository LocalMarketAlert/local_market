<?php


namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    function register()
    {
        return view('auth.register');
    }
    function login()
    {
        return view('auth.login');
    }

    function login_user(Request $request)
    {
        // Allow 'Admin' as a valid email for the special admin user
        if ($request->email === 'Admin') {
            $validate = $request->validate([
                'email' => 'required',
                'password' => 'required',
            ]);
        } else {
            $validate = $request->validate([
                'email' => 'required|string|email',
                'password' => 'required',
            ]);
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            if (Auth::user()->type === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect('/dashboard');
        } else {
            return back()->withErrors('بيانات دخول خاطئة');
        }
    }

    function save(Request $request)
    {
        $validate = $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'phone' => 'required|string|unique:users',
                'password' => 'required|string|min:6|confirmed',
            ],
            [
                'email.unique' => 'This account already exists.',
            ]
        );


        $user = User::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password']),
            'type' => $request->input('type'),
            'phone' => $request->phone
        ]);


        auth()->login($user);
        return redirect('/dashboard');

    }

    function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');

    }

}

