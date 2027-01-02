@extends('errors.layout')

@section('title', 'Sesi Berakhir')
@section('code', '419')
@section('heading', 'Sesi Anda telah berakhir')
@section('message', 'Halaman terlalu lama dibuka sehingga keamanannya kedaluwarsa. Silakan masuk kembali, lalu ulangi tindakan Anda.')

@section('extra_action')
    <a href="{{ route('login') }}" class="rounded-md bg-accent px-4 py-2 text-sm font-semibold text-accent-ink transition-colors hover:bg-accent-hover">
        Masuk kembali
    </a>
@endsection