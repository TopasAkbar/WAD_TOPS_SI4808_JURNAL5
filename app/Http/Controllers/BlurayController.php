<?php

namespace App\Http\Controllers;

use App\Models\Bluray;
use App\Http\Resources\BlurayResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BlurayController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data bluray
     */
    public function index()
    {
        // ambil semua data bluray
        // $blurays = ....
        $blurays = Bluray::all();
        // return koleksi bluray
        // return ....
        return ItemResource::collection($bluray);
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data bluray baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title'=> 'required|string|max:255',
            'director'=> 'required|string|max:255',
            'year'=> 'required|year',
        ]);

        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                'message' =>'please check your request',
                // 'errors' => ....
                'errors' =>$validator->errors()
            ], 422);
        }

        // Buat data bluray
        // $bluray = ....
        $bluray = Bluray::create($validator->validated());

        // return bluray yang dibuat sebagai resource
        // return ....
        return(new BlurayResources($bluray))
            ->additional(['message'=>'bluray create success'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data bluray berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data bluray berdasarkan ID
        // $bluray = ....
        $bluray = $bluray::find($id);
        if (!$bluray) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....
                'message' =>'bluray not found'
            ], 404);
        }

        // return bluray sebagai resource
        // return ....
        return new BlurayResource($bluray);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data bluray yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title'=> 'required|string|max:255',
            'director'=> 'required|string|max:255',
            'year'=> 'required|date',
        ]);

        // Cari data bluray berdasarkan ID
        // $bluray = ....
        $bluray = $bluray::find($id);

        if (!$bluray) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....
                'message' =>'bluray not found'
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                'message' =>'please check your request',
                // 'errors' => ....
                'errors' =>$validator->errors()

            ], 422);
        }

        // Update data bluray
        // $bluray->....
        $bluray->update($validator->validated());
        // return bluray yang diupdate sebagai resource
        // return ....
        return (new BlurayResources($bluray))
            ->additional(['message'=>'bluray update success'])
            ->response()
            ->setStatusCode(200);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data bluray
     */
    public function destroy(string $id)
    {
        // Cari data bluray berdasarkan ID
        // $bluray = ....
        $bluray = $bluray::find($id);

        if (!$bluray) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....
                'message' =>'bluray not found'
            ], 404);
        }

        // Hapus data bluray
        // $bluray->....
        $bluray->delete();
        // return message sukses
        // return ....
        return response()->json(['message'=>'item not found'],200);
    }
}
