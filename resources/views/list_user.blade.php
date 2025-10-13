@extends('layouts.app')

@section('content')

@include('layouts.alert')
<div class="max-w-5xl mx-auto bg-white shadow-md rounded-xl p-8 mt-10">
    <h1 class="text-2xl font-bold text-indigo-600 mb-6 text-center">Daftar Pengguna</h1>

    <table class="min-w-full border border-gray-200 divide-y divide-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-indigo-600 text-white">
            <tr>
                <th class="py-3 px-4 text-left text-sm font-semibold">ID</th>
                <th class="py-3 px-4 text-left text-sm font-semibold">Nama</th>
                <th class="py-3 px-4 text-left text-sm font-semibold">NPM</th>
                <th class="py-3 px-4 text-left text-sm font-semibold">Kelas</th>
                <th class="py-3 px-4 text-left text-sm font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($users->unique('id') as $user)
            <tr class="hover:bg-gray-50 transition">
                <td class="py-2 px-4 text-gray-700">{{ $user->id }}</td>
                <td class="py-2 px-4 text-gray-700">{{ $user->nama }}</td>
                <td class="py-2 px-4 text-gray-700">{{ $user->nim }}</td>
                <td class="py-2 px-4 text-gray-700">
                    {{ $user->kelas->nama_kelas ?? '-' }}
                </td>
                <td class="py-2 px-4 text-gray-700 space-x-2">
                    <a href="{{ route('user.edit', $user->id) }}"
                        class="inline-block bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">
                        Edit
                    </a>

                    <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="inline-block"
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
            @empty
            <tr>
                <td colspan="4" class="py-4 px-4 text-center text-gray-500">Belum ada data pengguna.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
