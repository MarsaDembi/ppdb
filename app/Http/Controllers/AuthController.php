<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\SchoolYear;
use Illuminate\Http\Request;
use App\Models\User; // <-- Model User bawaan Laravel
use App\Models\UserFile;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Hash; // <-- untuk Hash::make()
use Illuminate\Support\Facades\Auth; // <-- untuk Auth::login()
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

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
            // Authentication passed...
            Alert::success('Berhasil', 'Selamat datang, ' . Auth::user()->name . '!');
            return redirect()->intended('dashboard');
        } else {
            Alert::error('Gagal', 'Email atau password salah. Silakan coba lagi.');
            return redirect()->back()->withInput();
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
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'program' => 'required',
        ]);

        if ($validation->fails()) {
            Alert::error('Gagal', 'Pendaftaran gagal. Silakan periksa kembali data Anda.');
            return redirect()->back()->withErrors($validation)->withInput();
        }

        // Buat user baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('user'); // <-- Assign role 'user' ke user baru

        UserProfile::create([
            'user_id' => $user->id,
            'program' => $request->program,
        ]);

        UserFile::create([
            'user_id' => $user->id
        ]);

        $schoolYear = SchoolYear::where('is_active', true)->first();
        // Hapus semua simbol (non-angka/huruf) dari year
        $selectSY = preg_replace('/[^A-Za-z0-9]/', '', $schoolYear->year);

        $reg = 'REG' . $selectSY;

        // Tentukan kode program
        $programCode = strtoupper($request->program);

        // Ambil nomor urut terakhir untuk program dan tahun ajaran ini
        $lastRegistration = Registration::where('school_year_id', $schoolYear ? $schoolYear->id : null)
            ->whereRaw("registration_number LIKE ?", [$reg . $programCode . '%'])
            ->orderByDesc('registration_number')
            ->first();

        if ($lastRegistration) {
            // Ambil 3 digit terakhir sebagai nomor urut
            $lastNumber = intval(substr($lastRegistration->registration_number, -3));
            $number = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $number = '001';
        }

        $regNumber = $reg . $programCode . $number;

        Registration::create([
            'user_id' => $user->id,
            'school_year_id' => $schoolYear ? $schoolYear->id : null,
            'status' => 'pending',
            'registration_number' => $regNumber
        ]);

        // Login otomatis setelah daftar
        Alert::success('Berhasil', 'Selamat datang, ' . $user->name . '!');
        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        Auth::logout(); // Logout user

        return redirect()->route('login');
    }
}
