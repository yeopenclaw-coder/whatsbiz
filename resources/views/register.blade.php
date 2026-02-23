<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Registrieren - WhatsBiz</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <main class="max-w-md mx-auto px-4 py-16">
        <div class="bg-white rounded-2xl p-8 shadow-sm">
            <h1 class="text-2xl font-bold text-center mb-6">Kostenlos registrieren</h1>
            @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="text" name="name" placeholder="Name" required class="w-full border rounded-lg px-4 py-2 mb-4">
                <input type="email" name="email" placeholder="E-Mail" required class="w-full border rounded-lg px-4 py-2 mb-4">
                <input type="password" name="password" placeholder="Passwort" required minlength="8" class="w-full border rounded-lg px-4 py-2 mb-4">
                <input type="password" name="password_confirmation" placeholder="Passwort bestätigen" required class="w-full border rounded-lg px-4 py-2 mb-6">
                <button type="submit" class="w-full bg-green-500 text-white py-3 rounded-lg font-semibold">Kostenlos starten</button>
            </form>
            <p class="text-center mt-4">Bereits ein Account? <a href="{{ route('login') }}" class="text-green-600 font-semibold">Login</a></p>
        </div>
    </main>
</body>
</html>
