@extends('layouts.app')

@section('title', 'Galeri - PJPM')

@section('content')
<!-- Page Header -->
<div class="bg-pjpm-900 py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-pjpm-900 to-pjpm-700 opacity-90"></div>
    <div class="absolute right-0 top-0 w-1/2 h-full opacity-10">
        <svg fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full text-white">
            <polygon points="100,0 100,100 0,100" />
        </svg>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="text-pjpm-200 font-semibold tracking-wider text-white uppercase text-sm mb-2 block">Media</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Galeri Keahlian</h1>
    </div>
</div>

<!-- Main Content -->
<div class="py-16 bg-white min-h-[50vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Galeri Aktiviti & Program</h2>
            <div class="w-24 h-1.5 bg-pjpm-500 rounded-full mx-auto mb-6"></div>
            <p class="text-lg text-gray-600">
                Kompilasi gambar dan memori sepanjang aktiviti dan program yang dianjurkan oleh PJPM.
            </p>
        </div>

        <!-- Dynamic Gallery Grid -->
        @php
            $directory = storage_path('app/public/gallery');
            $images = [];
            
            if (\Illuminate\Support\Facades\File::exists($directory)) {
                $files = \Illuminate\Support\Facades\File::files($directory);
                foreach ($files as $file) {
                    if (in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                        $images[] = 'storage/gallery/' . $file->getFilename();
                    }
                }
            }
        @endphp

        @if(count($images) > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                @foreach($images as $index => $image)
                    <div class="group relative aspect-square overflow-hidden rounded-2xl bg-gray-100 cursor-pointer shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-200">
                        <img src="{{ asset($image) }}" alt="Galeri {{ $index + 1 }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-4">
                            <span class="text-white font-medium text-sm">Lihat Gambar</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Placeholder if empty -->
            <div class="bg-gray-50 rounded-2xl border border-gray-100 p-12 text-center max-w-3xl mx-auto mt-12 shadow-sm">
                <div class="w-20 h-20 bg-white shadow-sm rounded-full flex items-center justify-center mx-auto mb-6 text-pjpm-400">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Galeri Kosong</h3>
                <p class="text-gray-500">Gambar aktiviti akan dimuat naik dari masa ke semasa ke ruang galeri ini.</p>
            </div>
        @endif

    </div>
</div>
@endsection