@extends('layouts.app')

@section('title', 'Sign In - ApexMarket')

@section('content')
<div class="py-16 bg-slate-50 min-h-[80vh] flex items-center justify-center px-4">
    @include('auth.login')
</div>
@endsection
