@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <header class="flex justify-between items-start">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 {{ $task->is_completed ? 'bg-emerald-500/20 text-emerald-500' : 'bg-amber-500/20 text-amber-500' }} rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <div>
                <h2 class="text-3xl font-bold text-white tracking-tight">{{ $task->title }}</h2>
                <div class="flex items-center space-x-2 mt-1">
                    <span class="text-xs font-bold uppercase px-2 py-0.5 rounded {{ $task->is_completed ? 'bg-emerald-500/10 text-emerald-500' : 'bg-amber-500/10 text-amber-500' }}">
                        {{ $task->is_completed ? 'Success' : 'In Progress' }}
                    </span>
                    <span class="text-slate-500 text-sm">•</span>
                    <span class="text-slate-500 text-sm">Created {{ $task->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('tasks.edit', $task) }}" class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition border border-slate-700">Modify Task</a>
            <a href="{{ route('tasks.index') }}" class="bg-slate-900 hover:bg-slate-800 text-slate-400 px-4 py-2 rounded-xl text-sm font-bold transition border border-slate-800">Back</a>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-card border border-slate-800 p-8 rounded-2xl">
                <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-4">Objective Details</h3>
                <p class="text-slate-300 leading-relaxed whitespace-pre-wrap">{{ $task->description ?: 'No additional description provided for this operational unit.' }}</p>
            </div>

            <div class="bg-card border border-slate-800 rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-800 bg-slate-900/50">
                    <h3 class="font-bold text-white">Deployed Personnel</h3>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($task->employees as $employee)
                        <div class="flex items-center p-4 bg-slate-900/50 border border-slate-800 rounded-xl group hover:border-brand/30 transition">
                            <div class="w-10 h-10 bg-brand/10 text-brand rounded-lg flex items-center justify-center font-bold text-sm mr-4">
                                {{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name, 0, 1) }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-white">{{ $employee->first_name }} {{ $employee->last_name }}</div>
                                <div class="text-[10px] text-slate-500 uppercase font-semibold tracking-tight">{{ $employee->company->name }}</div>
                            </div>
                            <a href="{{ route('employees.show', $employee) }}" class="ml-auto text-slate-700 group-hover:text-brand transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-card border border-slate-800 p-6 rounded-2xl">
                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-4">Pipeline Metrics</h4>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Assignment Count</span>
                        <span class="text-white font-bold">{{ $task->employees->count() }} Operators</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Urgency</span>
                        <span class="text-amber-500 font-bold uppercase text-[10px] px-2 bg-amber-500/10 rounded border border-amber-500/20 py-0.5">High Priority</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
