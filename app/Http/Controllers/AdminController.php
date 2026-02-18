<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\AiSetting;
use App\Models\Conversation;
use App\Models\Message;

class AdminController extends Controller
{
    /**
     * Dashboard Admin - Manajemen User
     */
    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(20);

        $stats = [
            'total_users'         => User::count(),
            'active_users'        => User::where('status', 'ACTIVE')->count(),
            'total_conversations' => Conversation::count(),
            'total_messages'      => Message::count(),
        ];

        return view('admin.users', compact('users', 'stats'));
    }

    /**
     * Toggle status user (Aktif/Nonaktif)
     */
    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);

        // Tidak bisa nonaktifkan diri sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat mengubah status akun sendiri');
        }

        $user->status = $user->status === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';
        $user->save();

        return back()->with('success', 'Status user berhasil diubah');
    }

    /**
     * Reset password user
     */
    public function resetPassword($id)
    {
        $user = User::findOrFail($id);

        $newPassword   = 'password123';
        $user->password = Hash::make($newPassword);
        $user->save();

        return back()->with('success', "Password user direset ke: {$newPassword}");
    }

    /**
     * Dashboard Admin - AI Persona Settings
     */
    public function aiPersona()
    {
        $settings = AiSetting::getActive();

        if (! $settings) {
            // Buat default jika belum ada
            $settings = AiSetting::create([
                'system_persona'    => "Anda adalah AI Ahli Pertanian Cabai. Bantu petani dengan solusi praktis.",
                'max_tokens'        => 512,
                'temperature'       => 0.4,
                'context_messages'  => 10,
                'is_active'         => true,
            ]);
        }

        return view('admin.persona', compact('settings'));
    }

    /**
     * Update AI Persona Settings
     */
    public function updatePersona(Request $request)
    {
        $validated = $request->validate([
            'system_persona'   => 'required|string|min:50',
            'max_tokens'       => 'required|integer|min:100|max:2048',
            'temperature'      => 'required|numeric|min:0|max:1',
            'context_messages' => 'required|integer|min:5|max:20',
        ], [
            'system_persona.required' => 'Persona sistem wajib diisi',
            'system_persona.min'      => 'Persona minimal 50 karakter',
            'max_tokens.min'          => 'Max tokens minimal 100',
            'max_tokens.max'          => 'Max tokens maksimal 2048',
            'temperature.min'         => 'Temperature minimal 0',
            'temperature.max'         => 'Temperature maksimal 1',
        ]);

        $settings = AiSetting::getActive();
        $settings->update($validated);

        return back()->with('success', 'Pengaturan AI berhasil diperbarui');
    }

    /**
     * Halaman chat admin (sama seperti user tapi dengan akses admin)
     */
    public function chat()
    {
        // Reuse logika ChatController
        return app(ChatController::class)->index(request());
    }
}
