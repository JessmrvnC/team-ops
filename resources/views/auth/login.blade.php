@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-card border border-slate-800 p-8 rounded-2xl shadow-xl mt-12">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white">Login</h1>
        <p class="text-slate-400 mt-2">Access your TeamOps portal</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/login" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required 
                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Password</label>
            <input type="password" name="password" required 
                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition">
        </div>
        <div class="flex items-center">
            <input type="checkbox" name="remember" id="remember" class="w-4 h-4 bg-slate-900 border-slate-700 rounded text-brand focus:ring-brand">
            <label for="remember" class="ml-2 text-sm text-slate-400">Remember Me</label>
        </div>
        <button type="submit" 
            class="w-full bg-brand hover:bg-indigo-500 text-white font-bold py-3 rounded-xl shadow-lg transition duration-200">
            Sign In
        </button>
    </form>
    
    <p class="text-center text-slate-500 text-sm mt-8">
        Don't have an account? <a href="/register" class="text-brand hover:underline">Register</a>
    </p>
</div>
@endsection
