<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" class="mt-4">
        @csrf
        <div>
            <label for="file" class="block font-medium text-sm text-gray-700">Upload Berkas</label>
            <input type="file" name="file" id="file" class="mt-2 border-gray-300 rounded-md shadow-sm">
        </div>
        <div class="mt-4">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Upload</button>
        </div>
    </form>

    @php
        $files = \App\Models\Upload::all()
    @endphp

    <div class="mt-6">
        <h3 class="font-semibold text-lg text-gray-800 leading-tight mb-4">Daftar File</h3>
        <ul class="list-disc list-inside">
            @foreach ($files as $file)
                <li>
                    {{ $file->filename }} 
                    <a href="{{ asset('storage/' . $file->filepath) }}" class="text-blue-600 hover:underline" target="_blank">
                       Lihat 
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
    
    @if (session('success'))
        @session (session()->flash('success'))
            <div class="mt-4 p-4 bg-green-100 text-green-800 rounded-md">
                {{ session('success') }}
            </div>
        
    @endsession
        
    @endif
</x-app-layout>
