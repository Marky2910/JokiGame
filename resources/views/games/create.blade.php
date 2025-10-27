@extends('layouts.admin')

@section('title', 'Tambah Game')

@section('content')
<div class="container mx-auto px-4 py-6">

    <h1 class="text-2xl font-bold text-gray-700 mb-6">Tambah Game Baru</h1>

    {{-- ✅ Error validasi --}}
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-500 text-white rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ✅ Form Tambah Game --}}
    <form action="{{ route('admin.games.store') }}" method="POST" class="bg-white shadow rounded p-6">
        @csrf

        <div class="mb-4">
            <label class="block font-semibold mb-2">Nama Game</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-400"
                   placeholder="Masukkan nama game..." required>
        </div>

        <div class="flex justify-end gap-3 mt-6">
            <a href="{{ route('admin.games.index') }}"
               class="px-4 py-2 bg-gray-300 text-black rounded hover:bg-gray-400 transition">
               Batal
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                Simpan
            </button>
        </div>
    </form>

</div>
@endsection
