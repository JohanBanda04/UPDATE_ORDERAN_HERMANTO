<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\SkPosbankum;
use Illuminate\Support\Facades\Storage;

class SkPosbankumController extends Controller
{
    public function uploadView()
    {
        return view('uploads.upload_sk_posbankum');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx|max:5120'
        ]);

        $extension = $request->file('file')->getClientOriginalExtension();
        $filename = str_replace(' ', '_', $request->name) . '.' . $extension;
        $directory = 'uploads/sk_posbankum';

        // Cek data lama yang sudah ada (misal data paling baru)
        $oldData = SkPosbankum::latest()->first();

        if ($oldData && Storage::disk('public')->exists($oldData->path)) {
            // Hapus file lama dari storage
            Storage::disk('public')->delete($oldData->path);

            // Hapus record lama dari database (optional)
            $oldData->delete();
        }

        // Simpan file baru dengan nama sesuai input 'name'
        $path = $request->file('file')->storeAs($directory, $filename, 'public');

        SkPosbankum::create([
            'nama_file' => $request->name,
            'path' => $path,
        ]);

        return redirect()->route('skposbankum.uploadview')->with('berhasil', 'SK Posbankum berhasil diunggah!');
    }

    public function download()
    {
        $sk = SkPosbankum::latest()->first();
        //dd($sk);
        if (!$sk || !Storage::disk('public')->exists($sk->path)) {
            return redirect()->route('skposbankum.uploadview')->with('gagal', 'SK Posbankum belum tersedia.');
        }

        return Storage::disk('public')->download($sk->path, $sk->name);
    }

}
