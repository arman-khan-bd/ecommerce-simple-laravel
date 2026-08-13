@extends('layouts.app')

@section('title', 'Admin Setup Disabled - ApexMarket')

@section('content')
<div class="py-12 bg-slate-900 min-h-[85vh] flex items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4">
        
        <div class="bg-white border border-slate-200 rounded-3xl p-8 text-center shadow-2xl space-y-4">
            <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center mx-auto mb-2 text-2xl font-bold border border-rose-100">
                <i class="fa-solid fa-lock"></i>
            </div>
            
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Admin Registration Locked</h1>
            <p class="text-xs text-slate-500 leading-relaxed">
                Initial admin setup has already been completed and locked for security. System lock file: <code class="bg-slate-100 px-2 py-0.5 rounded text-rose-600 font-mono text-[11px]">storage/admin.lock</code>
            </p>

            <div class="pt-4 border-t border-slate-100 space-y-2">
                <a href="{{ route('login') }}" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-extrabold py-3 rounded-xl text-xs block transition-all shadow-md shadow-brand-600/20">
                    Sign In to Existing Admin Account <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
                <a href="{{ route('home') }}" class="w-full bg-slate-100 text-slate-700 font-bold py-2.5 rounded-xl text-xs block hover:bg-slate-200 transition-colors">
                    Return to Public Homepage
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
