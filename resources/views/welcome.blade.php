@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <header>
        <h2 class="text-3xl font-extrabold text-white tracking-tight">Dashboard Overview</h2>
        <p class="text-slate-400 mt-1">Operational status for TeamOps workspace.</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Main Hero Card -->
        <div class="md:col-span-2 bg-gradient-to-br from-indigo-600 to-brand p-8 rounded-2xl shadow-xl flex flex-col justify-between min-h-[240px]">
            <div>
                <h3 class="text-2xl font-bold text-white">Welcome back, {{ Auth::check() ? Auth::user()->name : 'Operator' }}</h3>
                <p class="text-indigo-100 mt-2 max-w-md">Manage your company infrastructure, employee allocations, and task execution pipelines from a single interface.</p>
            </div>
            @guest
                <div class="mt-6">
                    <a href="/login" class="bg-white text-brand px-6 py-2 rounded-xl font-bold hover:bg-indigo-50 transition shadow-lg inline-block">Initialize System</a>
                </div>
            @endguest
        </div>

        <!-- Quick Stats Card -->
        <div class="bg-card border border-slate-800 p-6 rounded-2xl flex flex-col justify-center items-center text-center">
            <div class="w-16 h-16 bg-brand/10 text-brand rounded-full flex items-center justify-center mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <div class="text-2xl font-bold text-white leading-tight">System Healthy</div>
            <div class="text-slate-500 text-sm mt-1">All modules operational</div>
        </div>

        <!-- Links Grid -->
        <div class="bg-card border border-slate-800 p-6 rounded-2xl">
            <h4 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Infrastructure</h4>
            <div class="space-y-3">
                <a href="{{ route('companies.index') }}" class="group flex items-center justify-between p-3 rounded-xl bg-slate-900/50 hover:bg-brand/5 border border-slate-800 hover:border-brand/30 transition">
                    <span class="text-slate-300 group-hover:text-white transition">Companies</span>
                    <span class="text-slate-600 group-hover:text-brand transition">→</span>
                </a>
                <a href="{{ route('employees.index') }}" class="group flex items-center justify-between p-3 rounded-xl bg-slate-900/50 hover:bg-brand/5 border border-slate-800 hover:border-brand/30 transition">
                    <span class="text-slate-300 group-hover:text-white transition">Personnel</span>
                    <span class="text-slate-600 group-hover:text-brand transition">→</span>
                </a>
            </div>
        </div>

        <div class="md:col-span-2 bg-card border border-slate-800 p-6 rounded-2xl flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-emerald-500/10 text-emerald-500 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <h4 class="font-bold text-white">Execution Pipeline</h4>
                    <p class="text-sm text-slate-500 italic">"Efficiency is doing things right; effectiveness is doing the right things."</p>
                </div>
            </div>
            <a href="{{ route('tasks.index') }}" class="text-brand font-semibold hover:underline">View Tasks</a>
        </div>
    </div>
</div>
@endsection
