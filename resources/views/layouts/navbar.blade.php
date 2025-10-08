<nav class="bg-white shadow-md sticky w-full top-0">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
      <div class="text-2xl font-bold text-indigo-600">
        MyWebsite
      </div>

      <div class="space-x-6 hidden md:flex">
          <a href="{{route('user.index')}}" class="text-gray-700 hover:text-indigo-600">Home</a>
          <a href="{{route('user.create')}}" class="text-gray-700 hover:text-indigo-600">Tambah Pengguna</a>
      </div>


      <button id="menu-btn" class="md:hidden text-gray-700 hover:text-indigo-600 focus:outline-none">
        ☰
      </button>
    </div>

    <div id="mobile-menu" class="hidden md:hidden px-4 pb-3 space-y-2">
      <a href="#" class="block text-gray-700 hover:text-indigo-600">Home</a>
      <a href="#" class="block text-gray-700 hover:text-indigo-600">About</a>
      <a href="#" class="block text-gray-700 hover:text-indigo-600">Services</a>
      <a href="#" class="block text-gray-700 hover:text-indigo-600">Contact</a>
    </div>
  </nav>