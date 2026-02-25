<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\AiSetting;

class ChatController extends Controller
{
    public function index() 
    {
        // Ambil data setting untuk ditampilkan di sidebar dashboard
        $setting = AiSetting::first();
        return view('dashboard', compact('setting'));
    }

public function send(Request $request)
{
    // 1. Naikkan limit waktu eksekusi PHP
    set_time_limit(180); 

    $setting = \App\Models\AiSetting::first();
    $userMessage = $request->input('message');
    $persona = $setting->persona ?? 'Kamu adalah asisten cerdas.';

    // Memastikan user masih aktif sebelum memproses input ke AI
    if (!auth()->user()->is_active) {
        return response()->json([
            'status' => 'error',
            'message' => 'Akun Anda telah dinonaktifkan. Akses chatbot dihentikan.'
        ], 403);
    }

    try {
        $apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');
        

        // Ganti baris URL menjadi seperti ini:
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
        ])
        ->timeout(120) // Tunggu sampai 2 menit
        ->withoutVerifying()
        ->post($url, [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => "Persona: " . $persona . "\n\nPertanyaan: " . $userMessage]
                    ]
                ]
            ],
            'generationConfig' => [
                // PAKSA MANUAL DI SINI, JANGAN PAKAI VARIABEL DULU
                'maxOutputTokens' => 4096, 
                'temperature' => 0.7,
                'topP' => 0.95,
            ]
        ]);

        if ($response->failed()) {
            return response()->json(['reply' => 'API Error: ' . $response->body()], 500);
        }

        $data = $response->json();
        $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'AI tidak memberikan balasan.';

        return response()->json([
            'reply' => $reply
        ]);

    } catch (\Exception $e) {
        return response()->json(['reply' => 'Error: ' . $e->getMessage()], 500);
    }
}
}