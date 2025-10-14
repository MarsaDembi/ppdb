<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\UserProfile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class RegistrationController extends Controller
{
    public function index()
    {
        // Ambil semua data peserta dari tabel users yang punya role "user"
        $datas = Registration::with(['user', 'schoolYear'])->whereIn('status', ['pending', 'rejected'])->orderBy('created_at', 'desc')->get();

        return view('cms.pages.registration.index', compact('datas'));
    }

    public function show($id)
    {
        $data = Registration::with(['user', 'schoolYear'])->where('id', $id)->firstOrFail();

        return view('cms.pages.registration.show', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,rejected,accepted',
        ]);

        if ($validator->fails()) {
            Alert::error('Error', 'Status pendaftaran harus diisi dengan benar.');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function () use ($request, $id) {
                $registration = Registration::findOrFail($id);
                $registration->status = $request->status;
                $registration->save();
            });

            Alert::success('Berhasil', 'Status pendaftaran berhasil diubah.');
            return redirect()->route('registration.index');
        } catch (\Throwable $th) {
            Alert::error('Gagal', 'Perubahan status pendaftaran gagal. ' . $th->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function accepted()
    {
        // Ambil semua data peserta dari tabel users yang punya role "user"
        $datas = Registration::with(['user', 'schoolYear'])->where('status', 'accepted')->orderBy('created_at', 'desc')->get();

        return view('cms.pages.registration.accepted', compact('datas'));
    }

    public function showAcc($id)
    {
        $data = Registration::with(['user', 'schoolYear'])->where('id', $id)->firstOrFail();

        return view('cms.pages.registration.show-acc', compact('data'));
    }

    public function exportPdf()
    {
        $datas = Registration::with(['user', 'schoolYear'])->whereIn('status', ['pending', 'rejected'])->orderBy('created_at', 'desc')->get();

        $data = [
            'title' => 'Data Calon Peserta Didik Baru',
            'date' => date('m/d/Y'),
            'datas' => $datas
        ];

        $pdf = Pdf::loadView('cms.pages.registration.export.pdf', $data);

        $pdf->setPaper('A4', 'landscape');

        $filename = $data['title'] . ' - ' . date('Y-m-d_H-i-s') . '.pdf';

        return $pdf->stream($filename);
    }

    public function exportPdfAcc()
    {
        $datas = Registration::with(['user', 'schoolYear'])->where('status', 'accepted')->orderBy('created_at', 'desc')->get();

        $data = [
            'title' => 'Data Peserta Didik Baru',
            'date' => date('m/d/Y'),
            'datas' => $datas
        ];

        $pdf = Pdf::loadView('cms.pages.registration.export.pdf', $data);

        $pdf->setPaper('A4', 'landscape');

        $filename = $data['title'] . ' - ' . date('Y-m-d_H-i-s') . '.pdf';

        return $pdf->stream($filename);
    }
}
