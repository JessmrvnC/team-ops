@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <header>
        <h2 class="text-3xl font-bold text-white tracking-tight">Create Company</h2>
        <p class="text-slate-400">Establish a new business entity in the portal.</p>
    </header>

    <div class="bg-card border border-slate-800 p-8 rounded-2xl shadow-xl">
        <form action="{{ route('companies.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Company Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required 
                    class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition"
                    placeholder="e.g. Acme Corp">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-2">Headquarters Address</label>
                <input type="text" name="address" value="{{ old('address') }}" required 
                    class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-brand focus:border-transparent transition"
                    placeholder="e.g. 123 Business Way, Tech City">
            </div>
            <div class="flex items-center justify-end space-x-4 pt-4">
                <a href="{{ route('companies.index') }}" class="text-slate-400 hover:text-white transition text-sm font-medium">Cancel</a>
                <button type="submit" class="bg-brand hover:bg-indigo-500 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg">
                    Save Company
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
