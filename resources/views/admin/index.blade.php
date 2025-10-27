@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
    <h1 class="text-3xl font-semibold mb-6">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- CARD PAKET EXAMPLE 1 -->
        <div class="bg-white shadow-md rounded-lg p-5 border border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Rank Boosting</h2>
            <p class="text-gray-600 mt-2">Joki rank game Mobile Legends / Valorant.</p>
            <p class="font-semibold mt-4">Harga: Rp 50.000 - Rp 500.000</p>
            <button class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                Kelola Paket
            </button>
        </div>

        <!-- CARD PAKET EXAMPLE 2 -->
        <div class="bg-white shadow-md rounded-lg p-5 border border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Battle Pass Mission</h2>
            <p class="text-gray-600 mt-2">Selesaikan semua misi dengan cepat dan aman.</p>
            <p class="font-semibold mt-4">Harga: Mulai Rp 25.000</p>
            <button class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                Kelola Paket
            </button>
        </div>

        <!-- CARD PAKET EXAMPLE 3 -->
        <div class="bg-white shadow-md rounded-lg p-5 border border-gray-200">
            <h2 class="text-xl font-bold text-gray-800">Account Leveling</h2>
            <p class="text-gray-600 mt-2">Naik level akun hingga target yang diinginkan.</p>
            <p class="font-semibold mt-4">Harga: Rp 30.000 - Rp 300.000</p>
            <button class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                Kelola Paket
            </button>
        </div>

    </div>
@endsection
