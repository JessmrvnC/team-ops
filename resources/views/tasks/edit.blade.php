@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <header>
        <h2 class="text-3xl font-bold text-white tracking-tight">Edit Task</h2>
        <p class="text-slate-400">Modify execution details and assignments.</p>
    </header>

    <div class="bg-card border border-slate-800 p-8 rounded-2xl shadow-xl">
        <form action="{{ route('tasks.update', $task) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')
            <div class="flex items-center justify-between p-4 bg-slate-900 border border-slate-800 rounded-xl mb-6">
                <div class="flex items-center space-x-3">
                    <div class="w-3 h-3 rounded-full {{ $task->is_completed ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></div>
                    <span class="text-sm font-bold text-white uppercase tracking-wider">Status: {{ $task->is_completed ? 'Completed' : 'Active' }}</span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_completed" value="1" {{ $task->is_completed ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                    <span class="ml-3 text-sm font-medium text-slate-300">Mark Done</span>
                </label>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Task Title</label>
                <input type="text" name="title" value="{{ old('title', $task->title) }}" required 
                    class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Description</label>
                <textarea name="description" rows="4" 
                    class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition">{{ old('description', $task->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-4">Update Assignments</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                    @foreach($employees as $employee)
                        <label class="flex items-center p-3 bg-slate-900 border border-slate-800 rounded-xl cursor-pointer hover:border-brand/50 transition group">
                            <input type="checkbox" name="employee_ids[]" value="{{ $employee->id }}" 
                                {{ $task->employees->contains($employee->id) ? 'checked' : '' }}
                                class="w-5 h-5 bg-slate-800 border-slate-700 rounded text-brand focus:ring-brand">
                            <div class="ml-3">
                                <div class="text-sm font-bold text-white group-hover:text-brand transition">{{ $employee->first_name }} {{ $employee->last_name }}</div>
                                <div class="text-xs text-slate-500">{{ $employee->company->name }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-slate-800">
                <a href="{{ route('tasks.index') }}" class="text-slate-400 hover:text-white transition text-sm font-medium">Cancel</a>
                <button type="submit" class="bg-brand hover:bg-indigo-500 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg">
                    Update Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
