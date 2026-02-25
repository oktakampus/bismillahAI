<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AiSetting;

class AiSettingController extends Controller
{
    public function index()
            {
                return view('admin.settings');
            }

// App/Http/Controllers/Admin/AiSettingController.php

public function update(Request $request)
{
    $request->validate([
        'persona'     => 'required|string',
        'max_token'   => 'required|integer|min:1|max:2048',
        'temperature' => 'required|numeric|min:0|max:1',
    ]);

    // Mengupdate data pertama (atau buat baru jika kosong)
    \App\Models\AiSetting::updateOrCreate(
        ['id' => 1], // Kita asumsikan hanya ada 1 baris pengaturan
        [
            'persona'     => $request->persona,
            'max_token'   => $request->max_token,
            'temperature' => $request->temperature,
        ]
    );

    return redirect()->back()->with('success', 'Pengaturan Persona AI berhasil diperbarui!');
}
}
