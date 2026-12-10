<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Support\AiAssistant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;

// Public landing page: quick status check and FAQ assistant
class PortalController extends Controller
{
    public function home(): View|RedirectResponse
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }

        $code = (string) session('quick_code', '');
        $result = null;

        if ($code !== '') {
            $result = Complaint::with(['location', 'latestResponse'])
                ->where('reference_no', $code)
                ->first() ?? 'NOT_FOUND';
        }

        return view('home', [
            'quickTrackCode'   => $code,
            'quickTrackResult' => $result,
            'aiHistory'        => session('ai_history', []),
            'openLogin'        => (bool) session('open_login', false),
            'authError'        => session('auth_error'),
        ]);
    }

    public function quickTrack(Request $request): RedirectResponse
    {
        $data = $request->validate(['quick_track_input' => ['required', 'string', 'max:30']]);

        return redirect(route('home') . '#semak-pantas')
            ->with('quick_code', strtoupper(trim($data['quick_track_input'])));
    }

    public function askAi(Request $request): RedirectResponse
    {
        $data = $request->validate(['ai_question' => ['required', 'string', 'max:300']]);

        $history = session('ai_history', []);
        $history[] = ['q' => $data['ai_question'], 'a' => AiAssistant::reply($data['ai_question'])];

        session(['ai_history' => array_slice($history, -6)]); // keep the last 6 exchanges

        return redirect(route('home') . '#soalan-lazim-ai');
    }

    public function resetAi(): RedirectResponse
    {
        session()->forget('ai_history');

        return redirect(route('home') . '#soalan-lazim-ai');
    }
}
