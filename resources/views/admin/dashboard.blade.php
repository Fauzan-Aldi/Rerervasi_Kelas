@extends('adminlte::page')

@section('title', 'Dashboard Admin')

@section('content_header')
    <h1>Dashboard Admin</h1>
@endsection

@section('content')
    <p>Selamat datang, {{ Auth::user()->name }}. Ini adalah dashboard admin.</p>
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-info-box title="Jumlah Ruangan" text="10" icon="fas fa-door-open" theme="teal"/>
        </div>
        <div class="col-md-4">
            <x-adminlte-info-box title="Reservasi Hari Ini" text="5" icon="fas fa-calendar-check" theme="indigo"/>
        </div>
        <div class="col-md-4">
            <x-adminlte-info-box title="Pengguna Terdaftar" text="20" icon="fas fa-users" theme="cyan"/>
        </div>
    </div>
@endsection
