@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-white tracking-tight">Execution Pipeline</h2>
            <p class="text-slate-400">Track and manage task completion</p>
        </div>
        <a href="{{ route('tasks.create') }}" class="bg-brand hover:bg-indigo-500 text-white px-6 py-2 rounded-xl font-bold transition shadow-lg">
            + Create Task
        </a>
    </div>

    <div class="grid grid-cols-1 gap-4">
        @forelse($tasks as $task)
            <div class="bg-card border border-slate-800 p-5 rounded-2xl flex items-center space-x-6 hover:border-brand/30 transition group">
                <div class="flex-shrink-0">
                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="title" value="{{ $task->title }}">
                        <input type="hidden" name="description" value="{{ $task->description }}">
                        @foreach($task->employees as $emp)
                            <input type="hidden" name="employee_ids[]" value="{{ $emp->id }}">
                        @endforeach
                        <button type="submit" name="is_completed" value="{{ $task->is_completed ? '0' : '1' }}" 
                            class="w-10 h-10 rounded-full border-2 flex items-center justify-center transition
                            {{ $task->is_completed ? 'bg-emerald-500 border-emerald-500 text-white' : 'border-slate-700 text-transparent hover:border-emerald-500 hover:text-emerald-500' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                        </button>
                    </form>
                </div>
                
                <div class="flex-1 min-w-0">
                    <h3 class="text-lg font-bold transition {{ $task->is_completed ? 'text-slate-500 line-through' : 'text-white' }}">
                        {{ $task->title }}
                    </h3>
                    <div class="flex items-center space-x-3 mt-1">
                        <div class="flex -space-x-2 overflow-hidden">
                            @foreach($task->employees as $employee)
                                <div class="inline-block h-6 w-6 rounded-full ring-2 ring-slate-900 bg-slate-800 text-[10px] flex items-center justify-center font-bold text-slate-300" title="{{ $employee->first_name }}">
                                    {{ substr($employee->first_name, 0, 1) }}
                                </div>
                            @endforeach
                        </div>
                        <span class="text-xs text-slate-500">•</span>
                        <span class="text-xs text-slate-500">{{ $task->employees->first()->company->name ?? 'Global' }}</span>
                    </div>
                </div>

                <div class="flex items-center space-x-2">
                    <a href="{{ route('tasks.edit', $task) }}" class="p-2 text-slate-500 hover:text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z" /></svg>
                    </a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-2 text-slate-500 hover:text-rose-500 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="py-12 text-center bg-card border border-dashed border-slate-700 rounded-2xl">
                <p class="text-slate-500">No tasks in the pipeline. Time to plan!</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
