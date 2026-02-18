<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\AiSetting;
use App\Models\Conversation;

class GeminiService
{
    protected string $apiKey;
    protected string $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key');
        $this->apiUrl = rtrim(config('services.gemini.api_url'), '/');
    }

    /**
     * Kirim pesan ke Gemini dan dapatkan response
     */
    public function sendMessage(Conversation $conversation, string $userMessage): array
    {
        try {
            if (! $this->apiKey) {
                throw new \Exception('GEMINI_API_KEY belum diset di .env');
            }

            $settings = AiSetting::getActive();
            if (! $settings) {
                throw new \Exception('AI Settings tidak ditemukan');
            }

            // Ambil konteks percakapan
            $contextMessages = $conversation->getContextMessages($settings->context_messages);

            // Susun payload
            $payload = $this->buildPayload($settings, $contextMessages, $userMessage);

            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type'  => 'application/json',
                    'Accept'        => 'application/json',
                ])
                ->post($this->apiUrl . '?key=' . $this->apiKey, $payload);

            if (! $response->successful()) {
                Log::error('Gemini API Error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);

                throw new \Exception('Gemini API status: ' . $response->status());
            }

            $data = $response->json();

            // Struktur response Gemini (v1 generateContent)
            // Pastikan path: candidates[0].content.parts[0].text
            if (
                ! isset($data['candidates'][0]['content']['parts'][0]['text'])
            ) {
                Log::error('Gemini API Unexpected Format', ['response' => $data]);
                throw new \Exception('Format response tidak dikenali');
            }

            $aiText    = $data['candidates'][0]['content']['parts'][0]['text'];
            $tokensUsed = $this->estimateTokens($aiText);

            return [
                'success'     => true,
                'message'     => trim($aiText),
                'tokens_used' => $tokensUsed,
            ];
        } catch (\Throwable $e) {
            Log::error('GeminiService Error', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'message' => 'Maaf, terjadi kesalahan saat memproses permintaan Anda. Silakan coba lagi.',
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Susun payload untuk Gemini API
     */
    protected function buildPayload(AiSetting $settings, $contextMessages, string $userMessage): array
    {
        $contents = [];

        // System persona + instruksi awal
        $contents[] = [
            'role'  => 'user',
            'parts' => [
                ['text' => $settings->system_persona],
            ],
        ];

        $contents[] = [
            'role'  => 'model',
            'parts' => [
                ['text' => 'Baik, saya siap membantu sebagai ahli pertanian cabai.'],
            ],
        ];

        // Tambahkan konteks percakapan sebelumnya
        foreach ($contextMessages as $msg) {
            $contents[] = [
                'role'  => $msg->role === 'user' ? 'user' : 'model',
                'parts' => [
                    ['text' => $msg->content],
                ],
            ];
        }

        // Pesan user saat ini
        $contents[] = [
            'role'  => 'user',
            'parts' => [
                ['text' => $userMessage],
            ],
        ];

        return [
            'contents'         => $contents,
            'generationConfig' => [
                'temperature'     => $settings->temperature,
                'maxOutputTokens' => $settings->max_tokens,
                'topP'            => 0.8,
                'topK'            => 40,
            ],
            'safetySettings'   => [
                [
                    'category'  => 'HARM_CATEGORY_HARASSMENT',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE',
                ],
                [
                    'category'  => 'HARM_CATEGORY_HATE_SPEECH',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE',
                ],
            ],
        ];
    }

    /**
     * Estimasi jumlah token (± 1 token = 4 karakter)
     */
    protected function estimateTokens(string $text): int
    {
        return (int) ceil(strlen($text) / 4);
    }
}
