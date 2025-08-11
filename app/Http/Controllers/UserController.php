<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

use App\Mail\WelcomeMail;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          return view('auth.register');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    // Validation
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|confirmed|min:6',
    ]);

    // Create user
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    // Send welcome email
    Mail::to($user->email)->send(new WelcomeMail($user->name));

 return redirect()->route('login')
    ->with('success', 'Registration successful! Please check your email.');
}
public function login()
{
    return view('auth.login');
}

public function loginForm(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        // Email not found error
        return back()->withErrors(['email' => 'Email not registered'])->withInput();
    }

    if (!Hash::check($request->password, $user->password)) {
        // Password incorrect error
        return back()->withErrors(['password' => 'Incorrect password'])->withInput();
    }

    Auth::login($user);

    return redirect()->route('login')->with('success', 'Login successful!');
}




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
