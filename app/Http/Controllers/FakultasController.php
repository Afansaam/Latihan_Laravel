<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fakultas;

class FakultasController extends Controller
{
    public function index()
    {
        $fakultas = Fakultas::get();

        return response()->json($fakultas);
    }

    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'nama_fakultas' => 'required',
            'singkatan' => 'required'
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $fakultas = new Fakultas();
        $fakultas->fill($request->all());
        $simpan = $fakultas->save();

        if($simpan){
            return response()->json([
                'status' => 'success',
            ], 201);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan data fakultas'
            ], 422);
        }
    }

    public function update(Request $request, string $id)
    {
        $validator = \Validator::make($request->all(), [
            'nama_fakultas' => 'required',
            'singkatan' => 'required'
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $fakultas = Fakultas::find($id);

        if(!$fakultas){
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $fakultas->fill($request->all());
        $update = $fakultas->save();

        if($update){
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil diupdate'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal update data'
            ], 422);
        }
    }

    public function destroy(string $id)
    {
        $fakultas = Fakultas::find($id);

        if(!$fakultas){
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $hapus = $fakultas->delete();

        if($hapus){
            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil dihapus'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus data'
            ], 422);
        }
    }
}