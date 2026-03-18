@extends('layouts.admin')

@section('content')
<div class="mx-auto max-w-md rounded-2xl border border-slate-200 bg-white/80 p-6 shadow-xl shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900/70">
    <h2 class="font-display text-2xl font-semibold text-slate-900 dark:text-white">Admin Login</h2>
    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Sign in to manage your portfolio content.</p>

    @if ($errors->any())
        <div class="mt-4 rounded-xl bg-red-100 px-4 py-3 text-sm text-red-700 dark:bg-red-500/10 dark:text-red-200">
            <p class="font-semibold">Please fix the errors below:</p>
            <ul class="mt-2 list-disc space-y-1 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="email" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required autofocus>
        </div>
        <div>
            <label for="password" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Password</label>
            <input id="password" name="password" type="password" class="mt-2 w-full rounded-xl border border-slate-200 bg-white/90 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/20 dark:border-slate-700 dark:bg-slate-900 dark:text-white" required>
        </div>
        <div class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-accent focus:ring-accent">
            <label for="remember">Remember me</label>
        </div>
        <button type="submit" class="w-full rounded-full bg-accent px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-500/30 transition hover:-translate-y-0.5 hover:bg-teal-500">
            Sign In
        </button>
    </form>
</div>
@endsection
