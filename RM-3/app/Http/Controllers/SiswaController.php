<?php

namespace App\Http\Controllers;

use App\Models\ModelSiswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index()
    {
        $data = ModelSiswa::all();

        return response()->json([
            'status' => 'success',
            'data'   => $data,
        ], 200);
    }

    public function show(string $id)
    {
        if (!ctype_digit($id)) {
            return response()->json([
                'message' => 'ID tidak valid'
            ], 400);
        }

        $data = ModelSiswa::find($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data siswa tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'data' => $data
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nisn' => 'required|string|unique:data_siswa,nisn',
            'nama' => 'required|string|max:255',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        $siswa = ModelSiswa::create($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data telah disimpan',
            'data'    => $siswa,
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        if (!ctype_digit($id)) {
            return response()->json([
                'message' => 'ID tidak valid'
            ], 400);
        }

        $data = $request->validate([
            'nisn' => 'sometimes|required|string|unique:data_siswa,nisn',
            'nama' => 'sometimes|required|string|max:255',
            'nilai' => 'sometimes|required|numeric|min:0|max:100',
        ]);

        $siswa = ModelSiswa::find($id);

        if (!$siswa) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $siswa->update($data);

        return response()->json([
            'message' => 'Data berhasil diperbarui',
            'data' => $siswa
        ], 200);
    }

    public function destroy(string $id)
    {
        if (!ctype_digit($id)) {
            return response()->json([
                'message' => 'ID tidak valid'
            ], 400);
        }

        $data = ModelSiswa::find($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data siswa tidak ditemukan'
            ], 404);
        }

        $data->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data berhasil dihapus'
        ], 200);
    }
}
