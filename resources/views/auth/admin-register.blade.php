@extends('layouts.app')

@section('title', 'Initial Admin Setup - ApexMarket')

@section('content')
<div class="py-12 bg-slate-900 min-h-[85vh] flex items-center justify-center">
    <div class="max-w-md w-full mx-auto px-4">
        
        <div class="bg-white border border-slate-200 rounded-3xl p-8 shadow-2xl space-y-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-brand-50 text-brand-600 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl font-bold shadow-md shadow-brand-500/20">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">Create Admin Account</h1>
                <p class="text-xs text-slate-500 mt-1">One-time initial system admin registration</p>
            </div>

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs p-3.5 rounded-xl space-y-1">
                    @foreach($errors->all() as $error)
                        <p class="flex items-center gap-1.5 font-bold"><i class="fa-solid fa-circle-exclamation"></i> {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.register.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Admin Full Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Arman Khan" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Admin Email Address *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="admin@apexmarket.com" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Password *</label>
                        <input type="password" name="password" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Confirm Password *</label>
                        <input type="password" name="password_confirmation" required placeholder="••••••••" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">System Secret Security Key *</label>
                    <input type="password" name="admin_secret_key" required placeholder="APEX-ADMIN-SECRET-2026" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-800 focus:outline-none focus:border-brand-500">
                    <span class="text-[10px] text-slate-400 mt-1 block">Default Secret Key: <strong class="text-brand-600">APEX-ADMIN-SECRET-2026</strong></span>
                </div>

                <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-extrabold py-3 rounded-xl text-xs transition-all shadow-lg shadow-brand-600/30">
                    Create Admin & Lock Page <i class="fa-solid fa-lock ml-1.5"></i>
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
