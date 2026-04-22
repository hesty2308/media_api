<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prodi;
use Illuminate\Support\Facades\Validator;

class ProdiController extends Controller
{
    // 🔹 GET ALL DATA
    public function index()
    {
        $data = Prodi::all();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // 🔹 STORE DATA
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_prodi' => 'required',
            'singkatan' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $prodi = Prodi::create([
            'nama_prodi' => $request->nama_prodi,
            'singkatan' => $request->singkatan
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $prodi
        ], 201);
    }

    // 🔹 GET DETAIL
    public function show($id)
    {
        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $prodi
        ]);
    }

    // 🔹 UPDATE DATA
    public function update(Request $request, $id)
    {
        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'nama_prodi' => 'required',
            'singkatan' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $prodi->update([
            'nama_prodi' => $request->nama_prodi,
            'singkatan' => $request->singkatan
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $prodi
        ]);
    }

    // 🔹 DELETE DATA
    public function destroy($id)
    {
        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $prodi->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ]);
    }
}