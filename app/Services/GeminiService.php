<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\AiSetting;

class GeminiService {

 public function ask($text){
  $s = AiSetting::first();

  $res = Http::post(
   "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=".env('GEMINI_API_KEY'),
   [
    "contents"=>[
      [
       "role"=>"user",
       "parts"=>[
         ["text"=>$s->persona."\n".$text]
       ]
      ]
    ],
    "generationConfig"=>[
      "temperature"=>$s->temperature,
      "maxOutputTokens"=>$s->max_token
    ]
   ]
  );

  return $res->json()['candidates'][0]['content']['parts'][0]['text']
      ?? "AI gagal merespon";
 }

}
