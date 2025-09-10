<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\SkKelsadarhukum;
use Illuminate\Support\Facades\Storage;

class SkKelsadarhukumController extends Controller
{
    public function uploadView()
    {
        return view('uploads.upload_sk_kelsadarhukum');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $extension = $request->file('file')->getClientOriginalExtension();
        $filename = str_replace(' ', '_', $request->name) . '.' . $extension;
        $directory = 'uploads/sk_kelsadarhukum';

        $oldData = SkKelsadarhukum::latest()->first();

        if ($oldData && Storage::disk('public')->exists($oldData->path)) {
            Storage::disk('public')->delete($oldData->path);
            $oldData->delete();
        }

        $path = $request->file('file')->storeAs($directory, $filename, 'public');

        SkKelsadarhukum::create([
            'nama_file' => $request->name,
            'path' => $path,
        ]);

        return redirect()->route('skkelsadarhukum.uploadview')->with('berhasil', 'SK Kelompok Keluarga Sadar Hukum berhasil diunggah!');
    }

    public function download()
    {
        $sk = SkKelsadarHukum::latest()->first();
        if (!$sk || !Storage::disk('public')->exists($sk->path)) {
            return redirect()->route('skkelsadarhukum.uploadview')->with('gagal', 'SK Kelompok Sadar Hukum belum tersedia.');
        }

        return Storage::disk('public')->download($sk->path, $sk->name);
    }
}
