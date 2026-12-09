@extends('layouts.app')

@section('title', 'Hubungi Kami - CEK BEASISWA')

@section('content')
<div class="w-full max-w-3xl mx-auto px-4 sm:px-8 py-12">
    <div class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-12 flex flex-col gap-8">
        <div>
            <h1 class="text-3xl font-extrabold text-[#3D4852]">Hubungi Kami</h1>
            <p class="text-[#6B7280] mt-2">Punya pertanyaan seputar kemitraan beasiswa, verifikasi, atau kendala akun? Kirimkan pesan Anda.</p>
        </div>

        <form method="POST" action="{{ route('public.contact.submit') }}" class="flex flex-col gap-5" novalidate>
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="contact-name" class="block text-sm font-bold text-[#3D4852] mb-2">Nama Lengkap</label>
                    <input id="contact-name" type="text" name="name" value="{{ old('name') }}" required
                           aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                           class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring @error('name') is-invalid neu-input-error @enderror">
                    <x-input-error field="name" />
                </div>
                <div>
                    <label for="contact-email" class="block text-sm font-bold text-[#3D4852] mb-2">Alamat Email</label>
                    <input id="contact-email" type="email" name="email" value="{{ old('email') }}" required
                           aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                           class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring @error('email') is-invalid neu-input-error @enderror">
                    <x-input-error field="email" />
                </div>
            </div>
            <div>
                <label for="contact-subject" class="block text-sm font-bold text-[#3D4852] mb-2">Subjek</label>
                <input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}" required
                       aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring @error('subject') is-invalid neu-input-error @enderror">
                <x-input-error field="subject" />
            </div>
            <div>
                <label for="contact-message" class="block text-sm font-bold text-[#3D4852] mb-2">Pesan</label>
                <textarea id="contact-message" name="message" rows="5" required
                          aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                          class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring @error('message') is-invalid neu-input-error @enderror">{{ old('message') }}</textarea>
                <x-input-error field="message" />
            </div>
            <button type="submit" class="neu-button-primary rounded-2xl py-4 font-bold text-base min-h-[48px] focus-ring">Kirim Pesan</button>
        </form>
    </div>
</div>
@endsection
