<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\AiSetting;

class HelperController extends Controller
{
    /**
     * Ambil info AI settings untuk frontend
     */
    public function getAiInfo()
    {
        $settings = AiSetting::getActive();

        return response()->json([
            'max_tokens' => $settings->max_tokens,
            'temperature' => $settings->temperature,
            'persona_preview' => $settings->persona_preview,
        ]);
    }

    /**
     * Health check endpoint
     */
    public function healthCheck()
    {
        return response()->json([
            'status' => 'ok',
            'timestamp' => now()->toDateTimeString(),
            'user' => Auth::check() ? Auth::user()->name : 'guest',
        ]);
    }
}
