@extends('layouts.app')

@section('content')

@include('components.alert')
<div class="container">
    <h1 class="text-2xl font-bold mb-4">Daftar Mata Kuliah</h1>

    <a href="{{ route('matakuliah.create') }}" 
       class="inline-block bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
        + Tambah Mata Kuliah Baru
    </a>

    <div class="max-w-5xl mx-auto bg-white shadow-md rounded-xl p-8 mt-6">
        <table class="min-w-full border border-gray-200 divide-y divide-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-indigo-600 text-white">
                <tr>
                    <th class="py-3 px-4 text-left text-sm font-semibold">No</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold">Nama Mata Kuliah</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold">SKS</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($mks as $index => $mk)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-2 px-4 text-gray-700">{{ $index + 1 }}</td>
                    <td class="py-2 px-4 text-gray-700">{{ $mk->nama_mk }}</td>
                    <td class="py-2 px-4 text-gray-700">{{ $mk->sks }}</td>
                    <td class="py-2 px-4 text-gray-700 space-x-2">
                        <a href="{{ route('matakuliah.edit', $mk->id) }}"
                           class="inline-block bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">
                            Edit
                        </a>

                        <form action="{{ route('matakuliah.destroy', $mk->id) }}" method="POST" class="inline-block"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($mks->isEmpty())
        <p class="text-center text-gray-500 mt-4">Belum ada data mata kuliah.</p>
        @endif
    </div>
</div>
@endsection
