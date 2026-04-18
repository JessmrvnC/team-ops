@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-white tracking-tight">Companies</h2>
            <p class="text-slate-400">Manage your business entities</p>
        </div>
        <a href="{{ route('companies.create') }}" class="bg-brand hover:bg-indigo-500 text-white px-6 py-2 rounded-xl font-bold transition shadow-lg">
            + Create Company
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($companies as $company)
            <div class="bg-card border border-slate-800 p-6 rounded-2xl hover:border-brand/50 transition group">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 bg-brand/10 text-brand rounded-xl flex items-center justify-center font-bold text-xl">
                        {{ substr($company->name, 0, 1) }}
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('companies.edit', $company) }}" class="p-2 text-slate-500 hover:text-white transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-5M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z" /></svg>
                        </a>
                        <form action="{{ route('companies.destroy', $company) }}" method="POST" onsubmit="return confirm('Delete this company?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 text-slate-500 hover:text-rose-500 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </form>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-white group-hover:text-brand transition">{{ $company->name }}</h3>
                <p class="text-slate-500 text-sm mt-1">{{ $company->address }}</p>
                
                <div class="mt-6 pt-6 border-t border-slate-800 flex justify-between items-center">
                    <span class="text-xs font-semibold text-slate-600 uppercase">{{ $company->employees->count() }} Employees</span>
                    <a href="{{ route('companies.show', $company) }}" class="text-brand text-sm font-bold hover:underline">Details →</a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-card border border-dashed border-slate-700 rounded-2xl">
                <p class="text-slate-500">No companies found. Create your first one to get started!</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
