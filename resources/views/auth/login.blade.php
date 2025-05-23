@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('auth_header')
    {{ $type === 'admin' ? 'Login Admin' : 'Login Pengguna' }}
@endsection

@section('auth_body')
<form action="{{ $type === 'admin' ? url('/admin/login') : url('/login') }}" method="post">
    @csrf

    {{-- Email --}}
    <x-adminlte-input name="email" type="email" label="Email" placeholder="Masukkan email..." value="{{ old('email') }}" required autofocus/>

    {{-- Password --}}
    <x-adminlte-input name="password" type="password" label="Password" placeholder="Masukkan password..." required/>

    {{-- Submit --}}
    <x-adminlte-button type="submit" label="Login" theme="primary" class="btn-block"/>
</form>
@endsection

@section('auth_footer')
    <p class="my-0">
        {{ $type === 'admin' ? 'Login khusus untuk Admin' : 'Login untuk pengguna biasa' }}
    </p>
@endsection
