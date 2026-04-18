@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <header>
        <h2 class="text-3xl font-bold text-white tracking-tight">Create Task</h2>
        <p class="text-slate-400">Initialize a new execution unit in the pipeline.</p>
    </header>

    <div class="bg-card border border-slate-800 p-8 rounded-2xl shadow-xl">
        <form action="{{ route('tasks.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Task Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required 
                    class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition"
                    placeholder="e.g. System Audit">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Description</label>
                <textarea name="description" rows="4" 
                    class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition"
                    placeholder="Details about the operational objective...">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-4">Assign Personnel</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                    @foreach($employees as $employee)
                        <label class="flex items-center p-3 bg-slate-900 border border-slate-800 rounded-xl cursor-pointer hover:border-brand/50 transition group">
                            <input type="checkbox" name="employee_ids[]" value="{{ $employee->id }}" 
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
                    Deploy Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
