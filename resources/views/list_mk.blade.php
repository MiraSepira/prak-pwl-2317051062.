@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Mata Kuliah</h1>
    <a href="{{ route('matakuliah.create') }}">Tambah Mata Kuliah Baru</a>
    <br><br>
    <div class="max-w-5xl mx-auto bg-white shadow-md rounded-xl p-8 mt-10">
        <table class="min-w-full border border-gray-200 divide-y divide-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="py-3 px-4 text-left text-sm font-semibold">ID</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold">Nama Mata Kuliah</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold">SKS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($mks as $index => $mk)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-2 px-4 text-gray-700">{{ $index+1 }}</td>
                    <td class="py-2 px-4 text-gray-700">{{ $mk->nama_mk }}</td>
                    <td class="py-2 px-4 text-gray-700">{{ $mk->sks }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-4 px-4 text-center text-gray-500">Belum ada data pengguna.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
</div>
@endsection