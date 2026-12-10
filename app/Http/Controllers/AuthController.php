<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // Login with role + matric/staff no + password (+ unit for admins)
    public function login(Request $request): RedirectResponse
    {
        $v = Validator::make($request->all(), [
            'login_role'       => ['required', Rule::in(['student', 'staff', 'admin'])],
            'login_matric'     => ['required', 'string', 'max:30'],
            'login_password'   => ['required', 'string'],
            'login_admin_unit' => ['nullable', 'string'],
        ], [
            'login_matric.required'   => 'Sila masukkan No. Matrik / No. Staf.',
            'login_password.required' => 'Sila masukkan kata laluan.',
        ]);

        if ($v->fails()) {
            return $this->authFail($v->errors()->first());
        }

        $role = $request->input('login_role');
        $user = User::with('unit')
            ->where('matric_no', strtoupper(trim($request->input('login_matric'))))
            ->where('role', $role)
            ->first();

        if (! $user || ! Hash::check($request->input('login_password'), $user->password)) {
            return $this->authFail('No. Matrik / Kata Laluan tidak sah bagi peranan yang dipilih.');
        }

        // Admin accounts must also match the selected unit
        if ($role === 'admin') {
            $selected = $request->input('login_admin_unit', 'all');
            $expected = $user->unit?->slug ?? 'all';

            if ($selected !== $expected) {
                return $this->authFail('Unit pentadbir yang dipilih tidak sepadan dengan akaun ini.');
            }
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('toast', 'Selamat datang, ' . $user->name . '!');
    }

    public function register(Request $request): RedirectResponse
    {
        $v = Validator::make($request->all(), [
            'reg_role'     => ['required', Rule::in(['student', 'staff'])],
            'reg_matric'   => ['required', 'string', 'max:30', 'unique:users,matric_no'],
            'reg_name'     => ['required', 'string', 'max:255'],
            'reg_phone'    => ['required', 'string', 'max:20'],
            'reg_password' => ['required', 'string', 'min:4'],
        ], [
            'reg_matric.unique'  => 'No. Matrik / No. Staf ini telah didaftarkan.',
            'reg_password.min'   => 'Kata laluan mesti sekurang-kurangnya 4 aksara.',
        ]);

        if ($v->fails()) {
            return $this->authFail($v->errors()->first(), 'register');
        }

        $matric = strtoupper(trim($request->input('reg_matric')));
        $role = $request->input('reg_role');

        $user = User::create([
            'matric_no' => $matric,
            'name'      => trim($request->input('reg_name')),
            'email'     => strtolower($matric) . ($role === 'staff' ? '@uitm.edu.my' : '@student.uitm.edu.my'),
            'phone'     => trim($request->input('reg_phone')),
            'faculty'   => 'Belum dinyatakan',
            'role'      => $role,
            'password'  => $request->input('reg_password'), // hashed by the model cast
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('toast', 'Akaun berjaya didaftarkan. Selamat datang!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    // Reopens the login pop-up with an error message
    private function authFail(string $message, string $mode = 'login'): RedirectResponse
    {
        return redirect()->route('home')
            ->with('auth_error', $message)
            ->with('open_login', true)
            ->with('auth_mode', $mode);
    }
}
