<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    // CREATE
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required',
            'kelas_id' => 'required'
        ]);

        $siswa = Siswa::create([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'kelas_id' => $request->kelas_id
        ]);

        return response()->json([
            'message' => 'Data siswa berhasil ditambahkan',
            'data' => $siswa
        ], 201);
    }

    // READ
    public function read()
    {
        return response()->json([
            'data' => Siswa::all()
        ], 200);
    }

    // UPDATE
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'nama' => 'required',
            'nis' => 'required',
            'kelas_id' => 'required'
        ]);

        $siswa = Siswa::find($request->id);

        if (!$siswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $siswa->update([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'kelas_id' => $request->kelas_id
        ]);

        return response()->json([
            'message' => 'Data siswa berhasil diupdate',
            'data' => $siswa
        ], 200);
    }

    // DELETE
    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required'
        ]);

        $siswa = Siswa::find($request->id);

        if (!$siswa) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $siswa->delete();

        return response()->json([
            'message' => 'Data siswa berhasil dihapus'
        ], 200);
    }
}

