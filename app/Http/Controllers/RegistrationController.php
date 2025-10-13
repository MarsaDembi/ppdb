<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index()
    {
     // Ambil semua data peserta dari tabel users yang punya role "user"
                 $participants = UserProfile::with(['user', 'files'])
                ->whereHas('user.roles', fn($q) => $q->where('name', 'user'))
                ->get();
            return view('cms.pages.registration.index', compact('participants'));
    }

    public function show($id)
    {
        $participant = UserProfile::with('files')->findOrFail($id);
        return view('cms.pages.registration.show', compact('participant'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected'
        ]);

        $participant = UserProfile::findOrFail($id);
        $participant->status = $request->status;
        $participant->save();

        return redirect()->route('registration.index')
            ->with('success', 'Status peserta berhasil diperbarui!');
    }
}
