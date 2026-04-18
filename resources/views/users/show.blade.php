@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <header class="flex justify-between items-start">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-brand/10 text-brand rounded-2xl flex items-center justify-center font-bold text-2xl">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div>
                <h2 class="text-3xl font-bold text-white tracking-tight">{{ $user->name }}</h2>
                <div class="flex items-center space-x-2 mt-1">
                    @if($user->is_admin)
                        <span class="px-2 py-0.5 bg-amber-500/10 text-amber-500 text-[10px] font-bold uppercase rounded border border-amber-500/20">Administrator</span>
                    @else
                        <span class="px-2 py-0.5 bg-slate-800 text-slate-500 text-[10px] font-bold uppercase rounded border border-slate-700">Operator</span>
                    @endif
                    <span class="text-slate-500 text-sm">•</span>
                    <span class="text-slate-500 text-sm">{{ $user->email }}</span>
                </div>
            </div>
        </div>
        <div class="flex space-x-3">
            @can('update', $user)
                <a href="{{ route('users.edit', $user) }}" class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition border border-slate-700">Edit Credentials</a>
            @endcan
            <a href="{{ route('users.index') }}" class="bg-slate-900 hover:bg-slate-800 text-slate-400 px-4 py-2 rounded-xl text-sm font-bold transition border border-slate-800">Back</a>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-card border border-slate-800 rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-800 bg-slate-900/50 flex justify-between items-center">
                    <h3 class="font-bold text-white">Managed Infrastructure</h3>
                    <span class="text-xs text-slate-500">{{ $user->companies->count() }} entities</span>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse($user->companies as $company)
                        <a href="{{ route('companies.show', $company) }}" class="flex items-center p-4 bg-slate-900/50 border border-slate-800 rounded-xl group hover:border-brand/30 transition">
                            <div class="w-10 h-10 bg-brand/10 text-brand rounded-lg flex items-center justify-center font-bold text-sm mr-4">
                                {{ substr($company->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-white group-hover:text-brand transition">{{ $company->name }}</div>
                                <div class="text-[10px] text-slate-500 uppercase font-semibold tracking-tight">{{ $company->employees->count() }} employees</div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full py-8 text-center text-slate-500 italic">This operator has not registered any companies yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-card border border-slate-800 p-6 rounded-2xl">
                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-4">Account Integrity</h4>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Security Status</span>
                        <span class="text-emerald-500 font-bold uppercase text-[10px] px-2 bg-emerald-500/10 rounded border border-emerald-500/20 py-0.5">Verified</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Registration</span>
                        <span class="text-white font-medium">{{ $user->created_at->toFormattedDateString() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
