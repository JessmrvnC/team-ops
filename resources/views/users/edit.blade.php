@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <header>
        <h2 class="text-3xl font-bold text-white tracking-tight">Edit Profile</h2>
        <p class="text-slate-400">Update operator credentials and system access.</p>
    </header>

    <div class="bg-card border border-slate-800 p-8 rounded-2xl shadow-xl">
        <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')
            
            <div class="flex items-center space-x-4 p-4 bg-slate-900 border border-slate-800 rounded-xl mb-6">
                <div class="w-12 h-12 bg-amber-500/10 text-amber-500 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-tight">Role Management</h4>
                    <p class="text-xs text-slate-500">Admins can promote/demote system operators.</p>
                </div>
                @if(Auth::user()->is_admin)
                    <div class="ml-auto">
                        <select name="is_admin" class="bg-slate-800 border-slate-700 text-white text-xs rounded-lg px-3 py-1.5">
                            <option value="0" {{ !$user->is_admin ? 'selected' : '' }}>Regular Operator</option>
                            <option value="1" {{ $user->is_admin ? 'selected' : '' }}>System Admin</option>
                        </select>
                    </div>
                @else
                    <div class="ml-auto px-3 py-1.5 bg-slate-800 rounded-lg text-xs text-slate-400">Operator Locked</div>
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Display Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required 
                    class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Network Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required 
                    class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition">
            </div>

            <div class="flex items-center justify-end space-x-4 pt-4 border-t border-slate-800">
                <a href="{{ route('users.index') }}" class="text-slate-400 hover:text-white transition text-sm font-medium">Cancel</a>
                <button type="submit" class="bg-brand hover:bg-indigo-500 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg">
                    Synchronize Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
