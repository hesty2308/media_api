<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Validator;

class MahasiswaController extends Controller
{
    // GET ALL
    public function index()
    {
        $data = Mahasiswa::all();

        return response()->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    // STORE
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim' => 'required',
            'nama_lengkap' => 'required',
            'prodi_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ],422);
        }

        $mahasiswa = Mahasiswa::create([
            'nim' => $request->nim,
            'nama_lengkap' => $request->nama_lengkap,
            'prodi_id' => $request->prodi_id
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $mahasiswa
        ],201);
    }

    // GET DETAIL
    public function show($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if(!$mahasiswa){
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ],404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $mahasiswa
        ]);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if(!$mahasiswa){
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ],404);
        }

        $validator = Validator::make($request->all(),[
            'nim'=>'required',
            'nama_lengkap'=>'required',
            'prodi_id'=>'required'
        ]);

        if($validator->fails()){
            return response()->json([
                'status'=>'error',
                'errors'=>$validator->errors()
            ],422);
        }

        $mahasiswa->update([
            'nim'=>$request->nim,
            'nama_lengkap'=>$request->nama_lengkap,
            'prodi_id'=>$request->prodi_id
        ]);

        return response()->json([
            'status'=>'success',
            'data'=>$mahasiswa
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if(!$mahasiswa){
            return response()->json([
                'status'=>'error',
                'message'=>'Data tidak ditemukan'
            ],404);
        }

        $mahasiswa->delete();

        return response()->json([
            'status'=>'success',
            'message'=>'Data berhasil dihapus'
        ]);
    }
}