<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register()
    {
        return view("auth.register");
    }

    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:30",
            "email" => "required|email|unique:users,email",
            "password" => "required|string|min:6",
        ]);

        try {

            $user = User::create([
                "name" => $request->name,
                "email" => $request->email,
                "password" => Hash::make($request->password),
                "role" => 'student'
            ]);


            if ($user) {
                return redirect()->route('login')->with('success', 'Register Successfully.');
            }

        } catch (\Exception $e) {
            return redirect()->back()->with("error", $e->getMessage());
        }
    }

  public function login()
    {
        return view("auth.login");
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            "email"=> "required|email",
            "password"=> 'required'
        ]);

        try {
            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();

                $role = Auth::user()->role;

                if ($role == 'admin') {
                    return redirect()->route('admin.dashboard');
                } elseif ($role == 'instructor') {
                    return redirect()->route('instructor.dashboard');
                } elseif ($role == 'student') {
                    return redirect()->route('student.dashboard');
                }

                // Unknown role: log out and go back to login
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', 'Your account has no valid role.');
            }

            return redirect()->route('login')->with('error', 'The provided credentials are incorrect.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function logout(Request $request)
    {

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success','Logout Successfully.');
    }
}