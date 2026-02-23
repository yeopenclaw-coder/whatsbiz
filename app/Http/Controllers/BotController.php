<?php

namespace App\Http\Controllers;

use App\Models\Bot;
use App\Models\BotResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BotController extends Controller
{
    public function landing()
    {
        return view('landing');
    }

    public function pricing()
    {
        return view('pricing');
    }

    public function dashboard()
    {
        $bots = auth()->user()->bots;
        return view('dashboard', compact('bots'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
        ]);

        auth()->user()->bots()->create([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'api_token' => Str::random(32),
        ]);

        return redirect()->route('dashboard')->with('success', 'Bot erstellt!');
    }

    public function show(Bot $bot)
    {
        if ($bot->user_id !== auth()->id()) abort(403);
        $responses = $bot->responses;
        return view('bot_show', compact('bot', 'responses'));
    }

    public function addResponse(Request $request, Bot $bot)
    {
        if ($bot->user_id !== auth()->id()) abort(403);
        
        $bot->responses()->create([
            'keyword' => $request->keyword,
            'response' => $request->response,
            'priority' => $request->priority ?? 0,
        ]);

        return back()->with('success', 'Antwort hinzugefügt!');
    }

    public function deleteResponse(BotResponse $response)
    {
        if ($response->bot->user_id !== auth()->id()) abort(403);
        $response->delete();
        return back()->with('success', 'Antwort gelöscht!');
    }

    public function destroy(Bot $bot)
    {
        if ($bot->user_id !== auth()->id()) abort(403);
        $bot->delete();
        return back()->with('success', 'Bot gelöscht!');
    }
}
