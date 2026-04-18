@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <header class="flex justify-between items-start">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-brand/10 text-brand rounded-2xl flex items-center justify-center font-bold text-2xl">
                {{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-3xl font-bold text-white tracking-tight">{{ $employee->first_name }} {{ $employee->last_name }}</h2>
                <p class="text-slate-400 mt-1">{{ $employee->email }} • <span class="text-brand">{{ $employee->company->name }}</span></p>
            </div>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('employees.edit', $employee) }}" class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition border border-slate-700">Edit Profile</a>
            <a href="{{ route('employees.index') }}" class="bg-slate-900 hover:bg-slate-800 text-slate-400 px-4 py-2 rounded-xl text-sm font-bold transition border border-slate-800">Back</a>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-card border border-slate-800 rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-800 bg-slate-900/50 flex justify-between items-center">
                    <h3 class="font-bold text-white">Active Assignments</h3>
                    <span class="px-2 py-1 bg-emerald-500/10 text-emerald-500 text-[10px] font-bold uppercase rounded border border-emerald-500/20">Live Pipeline</span>
                </div>
                <div class="p-6 space-y-4">
                    @forelse($employee->tasks as $task)
                        <div class="flex items-center justify-between p-4 bg-slate-900/50 border border-slate-800 rounded-xl group hover:border-brand/30 transition">
                            <div class="flex items-center space-x-4">
                                <div class="w-2 h-2 rounded-full {{ $task->is_completed ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></div>
                                <span class="font-medium {{ $task->is_completed ? 'text-slate-500 line-through' : 'text-slate-200' }}">{{ $task->title }}</span>
                            </div>
                            <a href="{{ route('tasks.show', $task) }}" class="text-xs font-bold text-slate-600 group-hover:text-brand transition">View Task</a>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-500 italic">No tasks currently assigned to this employee.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-card border border-slate-800 p-6 rounded-2xl">
                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-4">Performance Overview</h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-400">Task Load</span>
                        <span class="text-sm font-bold text-white">{{ $employee->tasks->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-400">Completion</span>
                        <span class="text-sm font-bold text-emerald-500">
                            {{ $employee->tasks->count() > 0 ? round(($employee->tasks->where('is_completed', true)->count() / $employee->tasks->count()) * 100) : 0 }}%
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
