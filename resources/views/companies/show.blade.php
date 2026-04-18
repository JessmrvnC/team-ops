@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <header class="flex justify-between items-start">
        <div>
            <h2 class="text-3xl font-bold text-white tracking-tight">{{ $company->name }}</h2>
            <p class="text-slate-400 mt-1">{{ $company->address }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('companies.edit', $company) }}" class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition border border-slate-700">Edit</a>
            <a href="{{ route('companies.index') }}" class="bg-slate-900 hover:bg-slate-800 text-slate-400 px-4 py-2 rounded-xl text-sm font-bold transition border border-slate-800">Back</a>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-card border border-slate-800 rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-800 bg-slate-900/50">
                    <h3 class="font-bold text-white">Associated Personnel</h3>
                </div>
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-xs font-semibold text-slate-500 uppercase border-b border-slate-800">
                            <th class="px-6 py-3">Employee</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse($company->employees as $employee)
                            <tr class="hover:bg-slate-800/30 transition">
                                <td class="px-6 py-4 font-medium text-white">{{ $employee->first_name }} {{ $employee->last_name }}</td>
                                <td class="px-6 py-4 text-slate-400 text-sm">{{ $employee->email }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('employees.show', $employee) }}" class="text-brand text-xs font-bold hover:underline">Profile</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-slate-500">No employees assigned to this company.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-card border border-slate-800 p-6 rounded-2xl text-center">
                <div class="text-3xl font-bold text-white">{{ $company->employees->count() }}</div>
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-widest mt-1">Total Workforce</div>
            </div>
            
            <div class="bg-brand/5 border border-brand/20 p-6 rounded-2xl">
                <h4 class="text-sm font-bold text-brand mb-2 italic">Quick Info</h4>
                <p class="text-xs text-slate-400 leading-relaxed">
                    This company was registered by {{ $company->user->name }}. All operations and task assignments within this entity are strictly managed under their authority.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
