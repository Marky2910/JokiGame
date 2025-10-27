@extends('layouts.admin')

@section('title', 'Manajemen Game')

@section('content')
<div class="container mx-auto px-4 py-6">

    {{-- ✅ Alert pesan sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-500 text-white">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-700">Daftar Game</h1>

        <a href="{{ route('games.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            + Tambah Game
        </a>
    </div>

    {{-- ✅ Table List Game --}}
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full text-left border-collapse">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama Game</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($games as $index => $game)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">{{ $game->name }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">

                                {{-- ✅ Show --}}
                                <a href="{{ route('games.show', $game->id) }}"
                                   class="text-blue-600 hover:underline">
                                    Detail
                                </a>

                                {{-- ✅ Edit --}}
                                <a href="{{ route('games.edit', $game->id) }}"
                                   class="text-yellow-500 hover:underline">
                                    Edit
                                </a>

                                {{-- ✅ Delete --}}
                                <form action="{{ route('games.destroy', $game->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus game ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                            Belum ada game yang ditambahkan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
