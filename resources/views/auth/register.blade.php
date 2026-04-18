@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-card border border-slate-800 p-8 rounded-2xl shadow-xl mt-12">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-white">Initialize Account</h1>
        <p class="text-slate-400 mt-2">Join the TeamOps operational network</p>
    </div>

    <form method="POST" action="/register" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required 
                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition"
                placeholder="John Doe">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required 
                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition"
                placeholder="john@example.com">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Password</label>
            <input type="password" name="password" id="password" required minlength="8"
                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition placeholder:text-slate-600"
                placeholder="Min. 8 characters">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required minlength="8"
                class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition placeholder:text-slate-600"
                placeholder="Re-enter password">
        </div>
        
        <button type="submit" 
            class="w-full bg-brand hover:bg-indigo-500 text-white font-bold py-3 rounded-xl shadow-lg transition duration-200">
            Create Operator Account
        </button>
    </form>
    
    <p class="text-center text-slate-500 text-sm mt-8">
        Already have an account? <a href="/login" class="text-brand hover:underline">Sign In</a>
    </p>
</div>
@endsection
