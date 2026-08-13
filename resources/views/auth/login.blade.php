@extends('layouts.app')

@section('title', 'Sign In - ApexMarket')

@section('content')
<div class="py-16 bg-slate-50 min-h-[80vh] flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-white border border-slate-200 rounded-3xl p-8 shadow-xl">
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-2xl bg-brand-600 text-white flex items-center justify-center text-xl font-bold mx-auto mb-3 shadow-lg shadow-brand-600/30">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h2 class="text-2xl font-black text-slate-900">Welcome Back</h2>
            <p class="text-xs text-slate-500 mt-1">Log in to your ApexMarket account</p>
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

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Password</label>
                <input type="password" name="password" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 focus:bg-white transition-all">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer font-medium text-slate-600">
                    <input type="checkbox" name="remember" class="rounded text-brand-600 border-slate-300">
                    Remember Me
                </label>
                <a href="#" onclick="showToast('Password reset link sent!')" class="text-brand-600 font-bold hover:underline">Forgot Password?</a>
            </div>

            <button type="submit" class="w-full bg-brand-600 hover:bg-brand-500 text-white font-bold py-3.5 rounded-xl text-sm transition-all shadow-lg shadow-brand-600/30">
                Sign In <i class="fa-solid fa-arrow-right-to-bracket ml-1"></i>
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500 pt-6 border-t border-slate-100">
            Don't have an account? <a href="{{ route('register') }}" class="text-brand-600 font-bold hover:underline">Create Account</a>
        </div>

        <!-- Admin credentials hint with One-Click Quick Fill -->
        <div class="mt-6 bg-slate-50 border border-slate-200 rounded-2xl p-4 text-xs text-slate-600 space-y-2">
            <span class="font-black text-slate-900 block border-b border-slate-200 pb-1">One-Click Quick Sign In:</span>
            <div class="flex items-center justify-between gap-2">
                <div>
                    <span class="font-bold text-slate-800">Administrator:</span>
                    <span class="block text-[10px] text-slate-500 font-mono">admin@apexmarket.com / admin123</span>
                </div>
                <button type="button" onclick="fillCredentials('admin@apexmarket.com', 'admin123')" class="bg-brand-600 hover:bg-brand-500 text-white text-[10px] font-extrabold px-3 py-1.5 rounded-lg shadow-sm transition-all">
                    Fill Admin
                </button>
            </div>
            <div class="flex items-center justify-between gap-2 pt-1 border-t border-slate-200/60">
                <div>
                    <span class="font-bold text-slate-800">Customer:</span>
                    <span class="block text-[10px] text-slate-500 font-mono">john@example.com / password</span>
                </div>
                <button type="button" onclick="fillCredentials('john@example.com', 'password')" class="bg-slate-800 hover:bg-slate-700 text-white text-[10px] font-extrabold px-3 py-1.5 rounded-lg shadow-sm transition-all">
                    Fill User
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function fillCredentials(email, password) {
        document.querySelector('input[name="email"]').value = email;
        document.querySelector('input[name="password"]').value = password;
    }
</script>
@endsection
