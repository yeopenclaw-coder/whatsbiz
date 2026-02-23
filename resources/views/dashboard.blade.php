<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - WhatsBiz</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white border-b">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('landing') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347"/></svg>
                </div>
                <span class="font-bold text-xl">WhatsBiz</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="text-gray-600">Logout</button></form>
        </div>
    </nav>
    <main class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Dashboard</h1>
        @if(session('success'))<div class="bg-green-100 text-green-700 p-3 rounded mb-6">{{ session('success') }}</div>@endif
        <div class="bg-white rounded-2xl p-6 mb-8">
            <h2 class="text-xl font-semibold mb-4">Neuen Bot erstellen</h2>
            <form action="{{ route('bots.store') }}" method="POST" class="grid md:grid-cols-3 gap-4">
                @csrf
                <input type="text" name="name" placeholder="Bot Name" required class="border rounded-lg px-4 py-2">
                <input type="text" name="phone_number" placeholder="WhatsApp Nummer" required class="border rounded-lg px-4 py-2">
                <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-lg font-semibold">Erstellen</button>
            </form>
        </div>
        <div class="bg-white rounded-2xl p-6">
            <h2 class="text-xl font-semibold mb-4">Deine Bots</h2>
            @if(!$bots || $bots->count() === 0)<p class="text-gray-500">Noch keine Bots.</p>@else
            <div class="space-y-4">@foreach($bots as $bot)
                <div class="border rounded-xl p-4 flex justify-between items-center">
                    <div><h3 class="font-semibold">{{ $bot->name }}</h3><p class="text-sm text-gray-500">{{ $bot->phone_number }}</p></div>
                    <div class="flex gap-2">
                        <a href="{{ route('bots.show', $bot) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg text-sm">Bearbeiten</a>
                        <form method="POST" action="{{ route('bots.destroy', $bot) }}">@csrf @method('DELETE')<button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm" onclick="return confirm('Löschen?')">Löschen</button></form>
                    </div>
                </div>
            @endforeach</div>@endif
        </div>
    </main>
</body>
</html>
