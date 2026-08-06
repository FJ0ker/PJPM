@extends('layouts.app')

@section('title', 'Berita Terkini - PJPM')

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
        <span class="text-pjpm-200 font-semibold tracking-wider text-white uppercase text-sm mb-2 block">Berita</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Berita Terkini</h1>
    </div>
</div>

<!-- Main Content -->
<div class="py-16 bg-white min-h-[50vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Text -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Pengumuman & Berita</h2>
            <div class="w-24 h-1.5 bg-pjpm-500 rounded-full mx-auto mb-6"></div>
            <p class="text-lg text-gray-600 leading-relaxed">
                Ikuti perkembangan dan pengumuman rasmi terkini daripada Persatuan Juruterapi Pergigian Malaysia.
            </p>
        </div>

        <!-- News Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @foreach($beritas as $berita)
                <!-- News Item -->
                <article class="relative bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col group h-full">
                    <div class="h-56 overflow-hidden relative bg-gray-100">
                        <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-bold text-pjpm-700 shadow-sm z-10 flex items-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $berita->created_at->format('Y-m-d') }}
                        </div>
                        <img src="{{ asset('storage/berita/thumbnails/' . $berita->thumbnail) }}" alt="{{ $berita->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <div class="p-6 flex-grow flex flex-col">
                        <h3 class="text-xl font-bold text-gray-900 mb-4 leading-tight group-hover:text-pjpm-600 transition-colors">
                            <a href="{{ url('berita/' . $berita->id) }}" class="focus:outline-none">
                                <span class="absolute inset-0 z-10" aria-hidden="true"></span>
                                {{ $berita->title }}
                            </a>
                        </h3>
                        <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between relative z-20">
                            <span class="text-sm font-medium text-gray-500">Baca Lanjut</span>
                            <svg class="w-5 h-5 text-pjpm-500 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </div>
                    </div>
                </article>
            @endforeach

        </div>

    </div>
</div>
@endsection