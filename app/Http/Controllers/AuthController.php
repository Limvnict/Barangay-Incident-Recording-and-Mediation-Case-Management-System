<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = strtolower(trim($credentials['email']));

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // 1. KUNG OFFICIAL: Direkta sa official dashboard
        if ($user->role === 'official' || (method_exists($user, 'isOfficial') && $user->isOfficial())) {
            return redirect()->route('official.dashboard');
        }

        // 2. KUNG RESIDENT: Suriin ang ID verification status nang hindi nag-a-autologout
        if ($user->role === 'resident') {
            if ($user->id_verification_status !== 'approved') {
                return redirect()->route('resident.verification-status');
            }

            return redirect()->intended('/resident/dashboard');
        }

        return redirect()->to('/');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'regex:/^09[0-9]{9}$/', 'unique:users,phone'],
            'address' => ['required', 'string', 'max:500'],
            'residency_status' => ['required', 'string', 'in:resident,non_resident'],
            'government_id' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $idPath = null;
        if ($request->hasFile('government_id')) {
            $idPath = $request->file('government_id')->store('government_ids', 'public');
        }

        $user = User::create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'phone' => $data['phone'],
            'address' => trim($data['address']),
            'residency_status' => $data['residency_status'],
            'government_id_path' => $idPath,
            'id_verification_status' => 'pending',
            'password' => $data['password'],
            'role' => 'resident',
        ]);

        // Awtomatikong i-log in ang bagong resident at i-regenerate ang session
        Auth::login($user);
        $request->session()->regenerate();

        // Diretsong i-redirect sa verification status page para makita ang status banner
        return redirect()->route('resident.verification-status');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}