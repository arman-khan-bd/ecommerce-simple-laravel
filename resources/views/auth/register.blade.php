@extends('layouts.app')

@section('title', 'Register Account - ApexMarket')

@section('content')
<div class="py-16 bg-slate-50 min-h-[80vh] flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-white border border-slate-200 rounded-3xl p-8 shadow-xl">
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-2xl bg-brand-600 text-white flex items-center justify-center text-xl font-bold mx-auto mb-3 shadow-lg shadow-brand-600/30">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h2 class="text-2xl font-black text-slate-900">Create Account</h2>
            <p class="text-xs text-slate-500 mt-1">Join ApexMarket for exclusive deals & order tracking</p>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-600 text-xs p-4 rounded-xl">
                <ul class="space-y-1">
                    @foreach($errors->all() as $error)
                        <li><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500 focus:bg-white transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500 focus:bg-white transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Phone Number (Optional)</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500 focus:bg-white transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500 focus:bg-white transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:border-brand-500 focus:bg-white transition-all">
            </div>

            <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-bold py-3.5 rounded-xl text-sm transition-all shadow-lg shadow-brand-600/30 mt-2">
                Register Account <i class="fa-solid fa-check ml-1"></i>
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500 pt-6 border-t border-slate-100">
            Already have an account? <a href="{{ route('login') }}" class="text-brand-600 font-bold hover:underline">Sign In</a>
        </div>
    </div>
</div>
@endsection
