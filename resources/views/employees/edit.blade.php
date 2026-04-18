@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <header>
        <h2 class="text-3xl font-bold text-white tracking-tight">Edit Personnel</h2>
        <p class="text-slate-400">Update employee profile and allocation.</p>
    </header>

    <div class="bg-card border border-slate-800 p-8 rounded-2xl shadow-xl">
        <form action="{{ route('employees.update', $employee) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">First Name</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $employee->first_name) }}" required 
                        class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Last Name</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $employee->last_name) }}" required 
                        class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $employee->email) }}" required 
                    class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Assigned Company</label>
                <select name="company_id" required class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition">
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ old('company_id', $employee->company_id) == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="{{ route('employees.index') }}" class="text-slate-400 hover:text-white transition text-sm font-medium">Cancel</a>
                <button type="submit" class="bg-brand hover:bg-indigo-500 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg">
                    Update Profile
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
