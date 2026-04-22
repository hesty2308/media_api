<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MediaController extends Controller
{
    public function index()
    {
        return Media::with(['mahasiswa.prodi', 'kategori'])->get();
    }

    public function store(Request $request)
    {
       
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,mahasiswa_id',
            'kategori_id' => 'required|exists:kategori,kategori_id',
            'judul' => 'required',
            'judul_penelitian' => 'required',
            'tahun_terbit' => 'required|digits:4'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar_cover')) {
            $data['gambar_cover'] = $request->file('gambar_cover')->store('cover', 'public');
        }

        return Media::create($data);
    }

    public function show($id)
    {
        return Media::with(['mahasiswa.prodi', 'kategori'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $media = Media::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('gambar_cover')) {
            $data['gambar_cover'] = $request->file('gambar_cover')->store('cover', 'public');
        }

        $media->update($data);

        return $media;
    }

    public function destroy($id)
    {
        Media::destroy($id);

        return response()->json(['message' => 'Media deleted']);
    }
}
