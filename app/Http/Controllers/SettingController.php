<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingController extends Controller
{
    public function index()
    {
        $setting = DB::table('settings')->first();
        return view('setting', ['setting' => $setting]);
    }

    public function update(Request $request)
    {
        $setting = DB::table('settings')->first();

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'nama_pemilik' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|max:2048',
            'ikon' => 'nullable|image|max:1024',
        ]);

        $data = [
            'nama_usaha' => $validated['nama_usaha'],
            'nama_pemilik' => $validated['nama_pemilik'],
            'alamat' => $validated['alamat'],
            'updated_at' => now(),
        ];

        foreach (['logo', 'ikon'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = $field . '_' . time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/settings'), $filename);
                $data[$field] = 'uploads/settings/' . $filename;
                if ($setting && $setting->$field && file_exists(public_path($setting->$field))) {
                    @unlink(public_path($setting->$field));
                }
            }
        }

        if ($setting) {
            DB::table('settings')->where('id', $setting->id)->update($data);
        } else {
            $data['created_at'] = now();
            DB::table('settings')->insert($data);
        }

        return redirect('/setting')->with('sukses', 'Pengaturan usaha berhasil disimpan.');
    }
}
