<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\GeminiService;

class ChatController extends Controller
{
    protected $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        // PENTING: Jangan gunakan $this->middleware() di Laravel 12.
        // Proteksi auth sudah diatur di routes/web.php.
        $this->geminiService = $geminiService;
    }

    /**
     * Tampilkan halaman chat utama
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Ambil atau buat conversation aktif
        $conversationId = $request->query('conversation');

        if ($conversationId) {
            $conversation = Conversation::where('id', $conversationId)
                ->where('user_id', $user->id)
                ->firstOrFail();
        } else {
            $conversation = Conversation::create([
                'user_id'          => $user->id,
                'title'            => 'Percakapan Baru',
                'last_activity_at' => now(),
            ]);
        }

        // Daftar percakapan user
        $conversations = $user->conversations()
            ->latestActivity()
            ->take(10)
            ->get();

        // Pesan di percakapan aktif
        $messages = $conversation->messages;

        return view('chat.index', compact('conversation', 'conversations', 'messages'));
    }

    /**
     * Kirim pesan baru (AJAX)
     */
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'conversation_id' => 'required|exists:conversations,id',
            'message'         => 'required|string|max:2000',
        ], [
            'message.required' => 'Pesan tidak boleh kosong',
            'message.max'      => 'Pesan maksimal 2000 karakter',
        ]);

        $user = Auth::user();

        $conversation = Conversation::where('id', $validated['conversation_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Simpan pesan user
        $userMessage = Message::create([
            'conversation_id' => $conversation->id,
            'role'            => 'user',
            'content'         => $validated['message'],
            'tokens_used'     => 0,
        ]);

        // Kirim ke Gemini API
        $response = $this->geminiService->sendMessage($conversation, $validated['message']);

        if (! $response['success']) {
            return response()->json([
                'success' => false,
                'message' => $response['message'],
            ], 500);
        }

        // Simpan balasan AI
        $aiMessage = Message::create([
            'conversation_id' => $conversation->id,
            'role'            => 'assistant',
            'content'         => $response['message'],
            'tokens_used'     => $response['tokens_used'],
        ]);

        // Update aktivitas percakapan
        $conversation->touchActivity();

        // Generate judul otomatis jika masih default
        if ($conversation->title === 'Percakapan Baru') {
            $conversation->generateTitle();
        }

        return response()->json([
            'success'      => true,
            'user_message' => [
                'id'      => $userMessage->id,
                'content' => $userMessage->content,
                'time'    => $userMessage->formatted_time,
            ],
            'ai_message'   => [
                'id'      => $aiMessage->id,
                'content' => $aiMessage->content,
                'time'    => $aiMessage->formatted_time,
                'tokens'  => $aiMessage->tokens_used,
            ],
        ]);
    }

    /**
     * Buat percakapan baru
     */
    public function newConversation()
    {
        $conversation = Conversation::create([
            'user_id'          => Auth::id(),
            'title'            => 'Percakapan Baru',
            'last_activity_at' => now(),
        ]);

        return redirect()->route('chat.index', ['conversation' => $conversation->id]);
    }

    /**
     * Hapus percakapan
     */
    public function deleteConversation($id)
    {
        $conversation = Conversation::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $conversation->delete();

        return redirect()->route('chat.index')
            ->with('success', 'Percakapan berhasil dihapus');
    }
}
