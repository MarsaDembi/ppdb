<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\SchoolYear;
use Illuminate\Http\Request;
use App\Models\User; // <-- Model User bawaan Laravel
use App\Models\UserFile;
use App\Models\UserProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash; // <-- untuk Hash::make()
use Illuminate\Support\Facades\Auth; // <-- untuk Auth::login()
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    //form login
    public function showLoginForm()
    {
        return view('signin'); // ganti 'signin' sesuai nama file blade kamu
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            Alert::success('Berhasil', 'Selamat datang, ' . Auth::user()->name . '!');
            return redirect()->intended('dashboard');
        } else {
            Alert::error('Gagal', 'Email atau password salah. Silakan coba lagi.');
            return redirect()->back()->withInput($request->only('email'));
        }
    }

    //form signup
    public function showSignupForm()
    {
        return view('signup');
    }

    public function signup(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'program' => 'required|in:a,b,c',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain atau Sign In.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'program.required' => 'Program paket wajib dipilih.',
            'program.in' => 'Program paket tidak valid.',
        ]);

        if ($validation->fails()) {
            Alert::error('Gagal', $validation->errors()->first());
            return redirect()->back()->withErrors($validation)->withInput($request->except('password'));
        }

        try {
            $user = DB::transaction(function () use ($request) {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                ]);

                Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
                $user->assignRole('user');

                UserProfile::create([
                    'user_id' => $user->id,
                    'program' => $request->program,
                ]);

                UserFile::create([
                    'user_id' => $user->id,
                ]);

                $schoolYear = SchoolYear::where('is_active', true)->first()
                    ?? SchoolYear::orderByDesc('id')->first();

                if (!$schoolYear) {
                    $currentYear = date('Y');
                    $schoolYear = SchoolYear::create([
                        'year' => $currentYear . '/' . ($currentYear + 1),
                        'is_active' => true,
                    ]);
                }

                // Hapus semua simbol (non-angka/huruf) dari year
                $selectSY = preg_replace('/[^A-Za-z0-9]/', '', $schoolYear->year);
                $programCode = strtoupper($request->program);
                $prefix = 'REG' . $selectSY . $programCode;

                // Ambil nomor urut terakhir untuk program dan tahun ajaran ini
                $lastRegistration = Registration::where('school_year_id', $schoolYear->id)
                    ->where('registration_number', 'LIKE', $prefix . '%')
                    ->orderByDesc('registration_number')
                    ->lockForUpdate()
                    ->first();

                if ($lastRegistration) {
                    $lastNumber = intval(substr($lastRegistration->registration_number, strlen($prefix)));
                    $number = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
                } else {
                    $number = '001';
                }

                $regNumber = $prefix . $number;

                Registration::create([
                    'user_id' => $user->id,
                    'school_year_id' => $schoolYear->id,
                    'status' => 'pending',
                    'registration_number' => $regNumber,
                ]);

                return $user;
            });

            // Login otomatis setelah daftar
            Auth::login($user);
            $request->session()->regenerate();

            Alert::success('Berhasil', 'Selamat datang, ' . $user->name . '!');
            return redirect()->route('dashboard');
        } catch (\Throwable $th) {
            Log::error('Signup error: ' . $th->getMessage(), ['trace' => $th->getTraceAsString()]);
            Alert::error('Gagal', 'Pendaftaran gagal diproses. Silakan coba lagi.');
            return redirect()->back()->withInput($request->except('password'));
        }
    }

    public function logout()
    {
        Auth::logout(); // Logout user

        return redirect()->route('login');
    }
}
