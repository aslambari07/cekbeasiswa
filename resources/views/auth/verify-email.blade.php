@extends('layouts.app')

@section('title', 'Verifikasi Email - CEK BEASISWA')

@section('content')
<div class="w-full max-w-md mx-auto px-4 py-12">
    <div class="neu-extruded-no-hover rounded-[32px] p-8 sm:p-10 text-center space-y-6">
        <div class="neu-inset-deep w-16 h-16 rounded-full flex items-center justify-center text-[#6C63FF] mx-auto">
            <i data-lucide="mail-check" class="w-8 h-8"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-[#3D4852]">Verifikasi Alamat Email Anda</h1>
        <p class="text-sm text-[#6B7280]">Kami telah mengirimkan tautan verifikasi ke email Anda. Klik tautan tersebut untuk mengaktifkan seluruh fitur.</p>
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full neu-button-primary rounded-2xl py-4 font-bold min-h-[48px]">Kirim Ulang Email Verifikasi</button>
        </form>
    </div>
</div>
@endsection
