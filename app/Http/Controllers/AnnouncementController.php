<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class AnnouncementController extends Controller
{
    public function index()
    {
        $datas = Announcement::all();

        return view('cms.pages.announcement.index', compact('datas'));
    }

    public function create()
    {
        return view('cms.pages.announcement.partial.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_published' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', 'Data pengumuman gagal disimpan. Silakan periksa kembali inputan Anda.');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function () use ($request) {
                Announcement::create([
                    'title' => $request->title,
                    'content' => $request->content,
                    'is_published' => $request->is_published,
                ]);
            });

            Alert::success('Berhasil', 'Pengumuman berhasil ditambahkan.');
            return redirect()->route('announcement.index');
        } catch (\Throwable $th) {
            Alert::error('Gagal', 'Penambahan pengumuman gagal. ' . $th->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $data = Announcement::findOrFail($id);

        return view('cms.pages.announcement.partial.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'is_published' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal', 'Data pengumuman gagal diperbarui. Silakan periksa kembali inputan Anda.');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function () use ($request, $id) {
                $announcement = Announcement::findOrFail($id);
                $announcement->update([
                    'title' => $request->title,
                    'content' => $request->content,
                    'is_published' => $request->is_published,
                ]);
            });

            Alert::success('Berhasil', 'Pengumuman berhasil diperbarui.');
            return redirect()->route('announcement.index');
        } catch (\Throwable $th) {
            Alert::error('Gagal', 'Pembaruan pengumuman gagal. ' . $th->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $announcement = Announcement::findOrFail($id);
                $announcement->delete();
            });

            Alert::success('Berhasil', 'Pengumuman berhasil dihapus.');
            return redirect()->route('announcement.index');
        } catch (\Throwable $th) {
            Alert::error('Gagal', 'Penghapusan pengumuman gagal. ' . $th->getMessage());
            return redirect()->back();
        }
    }
}
