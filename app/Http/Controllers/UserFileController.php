<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;
use App\Models\UserFile;
use App\Models\User;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class UserFileController extends Controller
{
    /**
     * Cek apakah user sudah membayar sebelum mengakses halaman berkas
     */
    private function checkPayment()
    {
        $user = Auth::user();
        $registration = Registration::where('user_id', $user->id)->first();

        if (!$registration || $registration->payment_status !== 'paid') {
            Alert::warning('Perhatian', 'Silakan selesaikan pembayaran biaya pendaftaran terlebih dahulu.');
            return redirect()->route('payment.index');
        }

        return null; // lanjut
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if ($redirect = $this->checkPayment()) {
            return $redirect;
        }

        $user = Auth::user();
        $data = User::with('file', 'profile')->where('id', $user->id)->first();

        return view('cms.pages.file.index', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $file)
    {
        if ($redirect = $this->checkPayment()) {
            return $redirect;
        }

        $validator = Validator::make($request->all(), [
            'family_card'       => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'birth_certificate' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'school_certificate'=> 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'transfer_letter'   => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', 'Perubahan berkas gagal. Silakan periksa kembali data Anda.');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $userFile = UserFile::where('user_id', $file->id)->first();

        try {
            DB::transaction(function () use ($request, $userFile, $file) {
                $userName = str_replace(' ', '_', $file->name);

                // Hapus file lama jika ada
                $fields = ['family_card', 'birth_certificate', 'school_certificate', 'transfer_letter'];

                foreach ($fields as $field) {
                    $oldFile = $file->file->$field ?? null;
                    $oldPath = storage_path('app/public/images/file/' . $oldFile);

                    if ($oldFile && file_exists($oldPath) && is_file($oldPath) && $request->hasFile($field)) {
                        unlink($oldPath);
                    }
                }

                // Simpan file baru atau pertahankan lama
                $newFiles = [];
                foreach ($fields as $field) {
                    if ($request->hasFile($field)) {
                        $fileName = $field . '-' . $userName . '.' . $request->file($field)->getClientOriginalExtension();
                        Storage::disk('public')->put('images/file/' . $fileName, $request->file($field)->getContent());
                        $newFiles[$field] = $fileName;
                    } else {
                        $newFiles[$field] = $file->file->$field ?? null;
                    }
                }

                $userFile->update($newFiles);
            });

            Alert::success('Berhasil', 'Perubahan berkas berhasil.');
            return redirect()->route('file.index');
        } catch (\Throwable $th) {
            Alert::error('Gagal', 'Perubahan berkas gagal. ' . $th->getMessage());
            return redirect()->back()->withInput();
        }
    }
}
