@extends('layouts.app')
@section('content')
<div class="max-w-lg mx-auto bg-white shadow-md rounded-xl p-8 mt-10">
    <h1 class="text-2xl font-bold text-indigo-600 mb-6 text-center">Edit Pengguna</h1>

    <form action="{{ route('user.edit', $user->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <!-- Input Nama -->
        <div>
            <label for="nama" class="block text-gray-700 font-medium">Nama</label>
            <input type="text" id="nama" name="nama" value="{{$user->nama}}"
                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                placeholder="Masukkan nama pengguna" required>
        </div>

        <!-- Input NPM -->
        <div>
            <label for="nim" class="block text-gray-700 font-medium">NPM</label>
            <input type="text" id="nim" name="nim" value="{{$user->nim}}"
                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                placeholder="Masukkan NPM" required>
        </div>

        <!-- Pilihan Kelas -->
        <div>
            <label for="kelas_id" class="block text-gray-700 font-medium">Kelas</label>
            <select id="kelas_id" name="kelas_id" 
                class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                @foreach ($kelas as $kelasItem)
                    <option value="{{ $kelasItem->id }}">{{ $kelasItem->nama_kelas }}</option>
                @endforeach
            </select>
        </div>

        <!-- Tombol Submit -->
        <div class="text-center">
            <button type="submit"
                class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition duration-200">
                Submit
            </button>
        </div>
    </form>
</div>
@endsection