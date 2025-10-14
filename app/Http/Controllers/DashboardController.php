<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class DashboardController extends Controller
{
    public function displayImage($path, $imageName)
    {
        $path = storage_path('app/public/images/' . $path . '/' . $imageName);
        if (!File::exists($path)) {
            abort(404);
        }

        $file = File::get($path);
        $type = File::mimeType($path);

        $respose = Response::make($file, 200);
        $respose->header('Content-Type', $type);

        return $respose;
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('user')) {
            $data = User::with('profile', 'file', 'registration')->where('id', $user->id)->first();
            $registration = $data->registration;
            $announcements = Announcement::where('is_published', true)
                ->orderBy('created_at', 'desc')
                ->get();

            return view('cms.dashboard', compact('data', 'registration', 'announcements'));
        } else {
            $recap = [];

            $data = User::where('id', $user->id)->first();
            $registrations = Registration::with(['user', 'schoolYear'])->orderBy('created_at', 'desc')->limit(10)->get();
            $paketA = $registrations->where('user.profile.program', 'a')->count();
            $paketB = $registrations->where('user.profile.program', 'b')->count();
            $paketC = $registrations->where('user.profile.program', 'c')->count();
            $paketADone = $registrations->where('user.profile.program', 'a')
                ->whereIn('status', ['accepted', 'rejected'])->count();

            $paketBDone = $registrations->where('user.profile.program', 'b')
                ->whereIn('status', ['accepted', 'rejected'])->count();

            $paketCDone = $registrations->where('user.profile.program', 'c')
                ->whereIn('status', ['accepted', 'rejected'])->count();

            // Hitung persentase selesai untuk masing-masing paket
            $paketAPercentage = $paketA > 0 ? round(($paketADone / $paketA) * 100, 2) : 0;
            $paketBPercentage = $paketB > 0 ? round(($paketBDone / $paketB) * 100, 2) : 0;
            $paketCPercentage = $paketC > 0 ? round(($paketCDone / $paketC) * 100, 2) : 0;

            $recap = [
                'paketA' => $paketA,
                'paketB' => $paketB,
                'paketC' => $paketC,
                'paketAPercentage' => $paketAPercentage,
                'paketBPercentage' => $paketBPercentage,
                'paketCPercentage' => $paketCPercentage,
            ];

            return view('cms.dashboard', compact('data', 'registrations', 'recap'));
        }
    }
}
