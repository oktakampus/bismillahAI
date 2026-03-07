<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\AiSetting;
use App\Models\Conversation;
use App\Models\Message;

class ChatController extends Controller
{
    public function index($id = null) 
    {
        $setting = AiSetting::first();
        $history = auth()->user()->conversations()->latest()->get();
        
        // Ambil percakapan aktif jika ada ID, jika tidak biarkan null (New Chat)
        $currentConversation = $id 
            ? Conversation::with('messages')->where('user_id', auth()->id())->find($id) 
            : null;

        return view('dashboard', compact('setting', 'history', 'currentConversation'));
    }

    public function send(Request $request)
    {
        set_time_limit(180); 

        $userMessage = $request->input('message');
        $conversationId = $request->input('conversation_id'); 
        $setting = AiSetting::first();
        $persona = $setting->persona ?? 'Kamu adalah asisten cerdas.';

        try {
            // 1. Logika Database: Cari atau Buat Percakapan
            if (!empty($conversationId)) {
                $conversation = Conversation::where('user_id', auth()->id())->findOrFail($conversationId);
            } else {
                $conversation = Conversation::create([
                    'user_id' => auth()->id(),
                    'title' => substr($userMessage, 0, 50)
                ]);
            }

            // 2. Simpan pesan user
            $conversation->messages()->create([
                'role' => 'user',
                'content' => $userMessage
            ]);

            // 3. Persiapkan History untuk Gemini API
            // Ambil maksimal 10 pesan terakhir agar tidak overload token
            $messages = $conversation->messages()->orderBy('created_at', 'asc')->get();
            
            $contents = [];
            foreach ($messages as $msg) {
                $contents[] = [
                    'role' => ($msg->role === 'user') ? 'user' : 'model',
                    'parts' => [['text' => $msg->content]]
                ];
            }

            // Sisipkan Persona di pesan pertama jika diperlukan
            $contents[0]['parts'][0]['text'] = "Persona: $persona\n\n" . $contents[0]['parts'][0]['text'];

            // 4. Panggil API Gemini
            $apiKey = config('services.gemini.key') ?? env('GEMINI_API_KEY');
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;

            $response = Http::withHeaders(['Content-Type' => 'application/json'])
                ->timeout(120)
                ->withoutVerifying()
                ->post($url, [
                    'contents' => $contents,
                    'generationConfig' => [
                        'maxOutputTokens' => (int)($setting->max_tokens ?? 2048),
                        'temperature' => (float)($setting->temperature ?? 0.7),
                    ]
                ]);

            if ($response->failed()) {
                throw new \Exception("Gemini API Error: " . $response->json()['error']['message'] ?? 'Unknown Error');
            }

            $reply = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? 'AI tidak memberikan balasan.';

            // 5. Simpan balasan AI
            $conversation->messages()->create([
                'role' => 'assistant',
                'content' => $reply
            ]);

            return response()->json([
                'reply' => $reply,
                'conversation_id' => $conversation->id,
                'title' => $conversation->title
            ]);

        } catch (\Exception $e) {
            return response()->json(['reply' => 'Error: ' . $e->getMessage()], 500);
        }
    }


    public function destroy($id)
{
    // Cari chat berdasarkan ID dan pastikan milik user yang sedang login
    $conversation = \App\Models\Conversation::where('user_id', auth()->id())->findOrFail($id);
    
    // Hapus chat tersebut (pesan-pesannya akan ikut terhapus jika Anda set cascade di migrasi)
    $conversation->delete();

    return response()->json([
        'success' => true,
        'message' => 'Riwayat chat berhasil dihapus'
    ]);
}
}