@extends('layouts.app')

@section('title', 'Daftar Akun Baru - CEK BEASISWA')

@section('content')
<div class="w-full max-w-lg mx-auto px-4 py-12" x-data="{ role: '{{ old('role', 'student') }}' }">
    <div class="neu-extruded-no-hover rounded-[32px] p-6 sm:p-10">
        <div class="flex gap-2 neu-inset p-2 rounded-2xl mb-8">
            <a href="{{ route('login') }}" class="flex-1 py-3 rounded-xl font-bold text-center text-[#6B7280] hover:text-[#3D4852]">Masuk</a>
            <a href="{{ route('register') }}" class="flex-1 py-3 rounded-xl font-bold text-center neu-extruded text-[#6C63FF]">Daftar Baru</a>
        </div>

        <h1 class="text-2xl font-extrabold text-[#3D4852] mb-2">Buat Akun CEK BEASISWA</h1>
        <p class="text-sm text-[#6B7280] mb-6">Pilih peran Anda sebagai Pelajar/Mahasiswa atau Penyedia Beasiswa (Mitra).</p>

        <form method="POST" action="{{ route('register.submit') }}" class="flex flex-col gap-5" novalidate>
            @csrf
            <div>
                <label for="reg-role" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Pilih Peran Akun</label>
                <select id="reg-role" name="role" x-model="role"
                        aria-invalid="{{ $errors->has('role') ? 'true' : 'false' }}"
                        class="neu-inset rounded-2xl p-4 w-full bg-transparent outline-none focus-ring text-[#3D4852] font-bold @error('role') is-invalid neu-input-error @enderror">
                    <option value="student">Pelajar / Mahasiswa</option>
                    <option value="provider">Penyedia Beasiswa (Mitra)</option>
                </select>
                <x-input-error field="role" />
            </div>

            <div>
                <label for="reg-name" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Nama Lengkap</label>
                <input id="reg-name" type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap Anda"
                       aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring text-[#3D4852] font-medium @error('name') is-invalid neu-input-error @enderror">
                <x-input-error field="name" />
            </div>

            <template x-if="role === 'provider'">
                <div class="flex flex-col gap-5">
                    <div>
                        <label for="reg-inst-name" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Nama Institusi / Lembaga</label>
                        <input id="reg-inst-name" type="text" name="institution_name" value="{{ old('institution_name') }}" placeholder="Contoh: Yayasan Pendidikan Nusantara"
                               aria-invalid="{{ $errors->has('institution_name') ? 'true' : 'false' }}"
                               class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring text-[#3D4852] font-medium @error('institution_name') is-invalid neu-input-error @enderror">
                        <x-input-error field="institution_name" />
                    </div>
                    <div>
                        <label for="reg-inst-type" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Jenis Institusi</label>
                        <select id="reg-inst-type" name="institution_type"
                                aria-invalid="{{ $errors->has('institution_type') ? 'true' : 'false' }}"
                                class="neu-inset rounded-2xl p-4 w-full bg-transparent outline-none focus-ring text-[#3D4852] font-bold @error('institution_type') is-invalid neu-input-error @enderror">
                            <option value="yayasan">Yayasan</option>
                            <option value="pemerintah">Instansi Pemerintah</option>
                            <option value="swasta">Perusahaan Swasta</option>
                            <option value="bumn">BUMN</option>
                            <option value="universitas">Universitas</option>
                            <option value="internasional">Lembaga Internasional</option>
                        </select>
                        <x-input-error field="institution_type" />
                    </div>
                </div>
            </template>

            <div>
                <label for="reg-email" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Alamat Email</label>
                <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                       aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                       class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring text-[#3D4852] font-medium @error('email') is-invalid neu-input-error @enderror">
                <x-input-error field="email" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="reg-password" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Kata Sandi</label>
                    <input id="reg-password" type="password" name="password" required placeholder="Min. 8 karakter"
                           aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                           class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring text-[#3D4852] @error('password') is-invalid neu-input-error @enderror">
                    <x-input-error field="password" />
                </div>
                <div>
                    <label for="reg-password-confirm" class="block text-xs font-bold text-[#6B7280] mb-2 ml-1">Konfirmasi Sandi</label>
                    <input id="reg-password-confirm" type="password" name="password_confirmation" required placeholder="Ulangi sandi"
                           class="neu-inset-deep rounded-2xl p-4 w-full bg-transparent outline-none focus-ring text-[#3D4852]">
                </div>
            </div>

            <button type="submit" class="neu-button-primary rounded-2xl py-4 font-bold text-base min-h-[48px] focus-ring mt-2">
                Daftar Sekarang
            </button>
        </form>

        <div class="flex items-center gap-3 my-6">
            <div class="flex-1 h-px bg-[#6B7280]/20"></div>
            <span class="text-xs font-bold text-[#6B7280] uppercase tracking-wider">atau</span>
            <div class="flex-1 h-px bg-[#6B7280]/20"></div>
        </div>

        <a href="{{ route('auth.google.redirect') }}" data-no-pjax
           class="w-full neu-extruded rounded-2xl py-4 px-5 font-bold text-sm sm:text-base text-[#3D4852] min-h-[48px] flex items-center justify-center gap-3 focus-ring">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
            </svg>
            <span>Daftar dengan Google</span>
        </a>
    </div>
</div>
@endsection
