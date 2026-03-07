<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Task Management System</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 flex items-center justify-center">

<div class="backdrop-blur-lg bg-white/20 border border-white/30 shadow-2xl rounded-2xl p-12 text-center max-w-xl w-full">

<h1 class="text-5xl font-bold text-white mb-6">
Task Management System
</h1>

<p class="text-white/80 text-lg mb-10">
Organize your tasks, boost productivity, and manage your workflow effortlessly.
</p>

<div class="flex justify-center gap-6">

<a href="{{ route('login') }}"
class="px-8 py-3 bg-white text-indigo-600 font-semibold rounded-lg shadow-lg hover:scale-105 transition">
Login
</a>

<a href="{{ route('register') }}"
class="px-8 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow-lg hover:bg-indigo-700 hover:scale-105 transition">
Register
</a>

</div>

</div>

</body>
</html>
