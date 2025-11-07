<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image;

class ImageController extends Controller
{
    public function index() {
        $images = Image::latest()->get();
        return view('image.index', compact('images'));
    }

    public function upload(Request $request) {
        $request->validate([
            'image' => 'required|image|max:2048|mimes:jpg,jpeg,png', // Validate that the uploaded file is an image and not larger than 2MB
        ]);
        // menyimpan image ke folder public
        $path = $request->file('image')->store('images', 'public');

        // menyimpan data image ke database
        $image = new Image();
        $image->path = $path;
        $image->save();

        return redirect()->route('images.index')->with('success', 'Gambar Berhasil Disimpan');
    }
}
