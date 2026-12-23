@extends('layouts.app')

@section('title', 'Profil Saya - Peminjam')
@section('header-title', 'Profil Saya')

@section('content')
    @if(session('success'))
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-xl shadow-sm text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 p-4 rounded-xl shadow-sm text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="max-w-md mx-auto bg-white rounded-2xl shadow-sm border border-gray-200 p-6 text-center">
        <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden bg-emerald-100 border-4 border-emerald-50 relative">
            <span class="absolute inset-0 flex items-center justify-center text-4xl font-bold text-emerald-700">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>
            <img id="preview" alt="Foto profil"
                @if($user->foto_profile) src="{{ asset('storage/' . $user->foto_profile) }}" @endif
                class="relative w-full h-full object-cover {{ $user->foto_profile ? '' : 'hidden' }}">
        </div>

        <h3 class="font-bold text-gray-900">{{ $user->name }}</h3>
        <p class="text-sm text-gray-500 mb-6">{{ $user->email }}</p>

        <form action="{{ route('peminjam.profil.foto') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp" required
                class="w-full text-sm text-gray-600 mb-2 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700 file:font-semibold">
            <p class="text-xs text-gray-400 mb-4">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
            <button type="submit"
                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2.5 rounded-xl text-sm font-semibold transition shadow-sm">
                Simpan Foto
            </button>
        </form>
    </div>

    <script>
        document.getElementById('foto').addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            const img = document.getElementById('preview');
            img.src = URL.createObjectURL(file);
            img.classList.remove('hidden');
        });
    </script>
@endsection