<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // Menampilkan laporan pendaftar yang pending/rejected
    public function index(Request $request)
    {
        $program = $request->program;

    $datas = Registration::with(['user.profile', 'schoolYear'])
        ->where('status', 'accepted')
        ->when($program, function ($query, $program) {
            $query->whereHas('user.profile', function ($q) use ($program) {
                $q->where('program', $program);
            });
        })
        ->orderBy('created_at', 'desc')
        ->get();
        return view('cms.pages.laporan.index', compact('datas'));
    }

    // Menampilkan detail pendaftar berdasarkan ID
    public function show($id)
    {
        $data = Registration::with(['user', 'schoolYear'])
            ->findOrFail($id);

        return view('cms.pages.registration.show', compact('data'));
    }

    // Menampilkan laporan pendaftar yang diterima (accepted)
    public function accepted(Request $request)
    {
        $program = $request->program;

        $datas = Registration::with(['user.profile'])
            ->when($program, function ($query, $program) {
                $query->whereHas('user.profile', function ($q) use ($program) {
                    $q->where('program', $program);
                });
            })
            ->get();

        return view('cms.pages.laporan.accepted', compact('datas'));
    }

   public function print(Request $request)
    {
        $program = $request->program;

        $datas = Registration::with(['user.profile'])
            ->when($program, function ($query, $program) {
                $query->whereHas('user.profile', function ($q) use ($program) {
                    $q->where('program', $program);
                });
            })
            ->get();

        return view('cms.pages.laporan.print', compact('datas', 'program'));
    }


    
}
