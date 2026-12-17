@extends('layouts.app')

@section('title', 'Ubah Data Profil')
@section('page_title', 'Ubah Data Profil')
@section('page_subtitle', 'Nama, email, dan nomor HP')

@section('back_button')
    <a href="{{ route('profile.show') }}" aria-label="Kembali" title="Kembali" class="shrink-0 -ml-2 w-11 h-11 inline-flex items-center justify-center rounded-xl text-slate-800 hover:bg-slate-50 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
@endsection

@section('content')
<div class="space-y-6 max-w-3xl mx-auto">
    <section class="rounded-lg bg-white border border-slate-200 p-5 sm:p-6">
        <p class="text-xs text-slate-500">Username tetap, karena dipakai untuk login.</p>
        <form action="{{ route('profile.update') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="150" class="mt-1 w-full rounded-md border border-slate-400 px-3 py-2.5 text-base sm:text-sm focus:border-[#14532d] focus:ring-1 focus:ring-[#14532d] focus:outline-none">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" maxlength="150" class="mt-1 w-full rounded-md border border-slate-400 px-3 py-2.5 text-base sm:text-sm focus:border-[#14532d] focus:ring-1 focus:ring-[#14532d] focus:outline-none">
                @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="block text-xs font-bold text-slate-700">No. HP / WhatsApp</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="20" inputmode="tel" oninput="this.value=this.value.replace(/[^0-9]/g,'')" class="mt-1 w-full rounded-md border border-slate-400 px-3 py-2.5 text-base sm:text-sm focus:border-[#14532d] focus:ring-1 focus:ring-[#14532d] focus:outline-none">
                @error('phone') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-md bg-[#14532d] text-white text-sm font-bold hover:bg-[#0f3d21] transition min-h-11">Simpan Perubahan</button>
            </div>
        </form>
    </section>
</div>
@endsection
