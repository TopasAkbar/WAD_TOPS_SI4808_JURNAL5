<?php

namespace App\Http\Controllers;

use App\Models\Dvd;
use App\Http\Resources\DvdResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class DvdController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data dvd
     */
    public function index()
    {
        // ambil semua data dvd
        // $dvds = ....
        return[
        'id' => $this->id,
        'title' => $this->title,
        'director' => $this->director,
        'year' => $this->year,
        // return koleksi dvd
        // return ....
        ];
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data dvd baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'director' => 'nullable|string',
            'year' => 'required|integer|mmin:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                // 'errors' => ....
                'message' => 'Please check your internet',
                'errors' => $$validator->errors()
            ], 422);
        }

        // Buat data dvd
        // $dvd = ....
            $dvd = dvd::create($validator->validated());

            return (new DvdResource($dvd))
                ->additional(['message ' => 'dvd created successfully'])
                ->response()
                ->setStatusCode(201);
        // return dvd yang dibuat sebagai resource
        // return ....

    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data dvd berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data dvd berdasarkan ID
        // $dvd = ....
        $dvd = dvd::find($id);
        if (!$dvd) {
            return response()->json(['message' => 'dvd not found'],404);
        }
        return new DvdResource($dvd);

        if (!$dvd) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....
                'message' => false,
                'errors' => $validator->errors()
            ], 404);
        }

        // return dvd sebagai resource
        // return ....return (new DvdResource($dvd))
        return new DvdResource($dvd);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data dvd yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'director' => 'nullable|string',
            'year' => 'required|integer|mmin:0',
        ]);

        // Cari data dvd berdasarkan ID
        // $dvd = ....
        $dvd = dvd::find($id);

        if (!$dvd) {
            return response()->json(['message' => 'dvd not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                // 'errors' => ....
                'message' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Update data dvd
        // $dvd->....
        $dvd->update($validator->validated());

        return new DvdController($dvd)
                ->additional(['message ' => 'dvd update successfully'])
                ->response()
                ->setStatusCode(200);

        // return dvd yang diupdate sebagai resource
        // return ....
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data dvd
     */

    
    public function destroy(string $id)
    {
        // Cari data dvd berdasarkan ID
        // $dvd = ....
        $dvd = dvd::find($id);
        

        if (!$dvd) {
            return response()->json(['success' => false, 'message' => 'dvd not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }

        // Hapus data dvd
        // $dvd->....
            $dvd->delete();
            return response()->json(['message' => 'dvd deleted successfully'], 200);
        // return message sukses
        // return ....
    }
}
