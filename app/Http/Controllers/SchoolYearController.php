<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class SchoolYearController extends Controller
{
    public function index()
    {
        $data = SchoolYear::orderBy('created_at', 'desc')->get();

        return view('cms.pages.school-year.index', compact('data'));
    }

    public function create()
    {
        return view('cms.pages.school-year.partial.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'year' => 'required|unique:school_years,year',
            'is_active' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', 'Penambahan tahun ajaran gagal. Silakan periksa kembali data Anda.');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function () use ($request) {
                SchoolYear::create([
                    'year' => $request->year,
                    'is_active' => $request->is_active,
                ]);
            });

            Alert::success('Berhasil', 'Tahun ajaran berhasil ditambahkan.');
            return redirect()->route('school-year.index');
        } catch (\Throwable $th) {
            Alert::error('Gagal', 'Penambahan tahun ajaran gagal. ' . $th->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $data = SchoolYear::findOrFail($id);
        return view('cms.pages.school-year.partial.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'year' => 'required|unique:school_years,year,' . $id,
            'is_active' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', 'Perubahan tahun ajaran gagal. Silakan periksa kembali data Anda.');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function () use ($request, $id) {
                SchoolYear::findOrFail($id)->update([
                    'year' => $request->year,
                    'is_active' => $request->is_active,
                ]);
            });

            Alert::success('Berhasil', 'Tahun ajaran berhasil diubah.');
            return redirect()->route('school-year.index');
        } catch (\Throwable $th) {
            Alert::error('Gagal', 'Perubahan tahun ajaran gagal. ' . $th->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        $schoolYear = SchoolYear::findOrFail($id);

        if ($schoolYear->is_active) {
            Alert::error('Gagal', 'Penghapusan tahun ajaran gagal. Tahun ajaran yang aktif tidak dapat dihapus.');
            return redirect()->back();
        }

        if ($schoolYear->registrations->count() > 0) {
            Alert::error('Gagal', 'Penghapusan tahun ajaran gagal. Tahun ajaran yang sudah digunakan tidak dapat dihapus.');
            return redirect()->back();
        }

        try {
            DB::transaction(function () use ($schoolYear) {
                $schoolYear->delete();
            });

            Alert::success('Berhasil', 'Tahun ajaran berhasil dihapus.');
            return redirect()->route('school-year.index');
        } catch (\Throwable $th) {
            Alert::error('Gagal', 'Penghapusan tahun ajaran gagal. ' . $th->getMessage());
            return redirect()->back();
        }
    }
}
