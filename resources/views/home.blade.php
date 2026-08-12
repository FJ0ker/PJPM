@extends('layouts.app')

@section('title', 'Laman Utama - PJPM')

@section('content')
<div class="relative bg-pjpm-900 overflow-hidden h-[150px] md:h-[500px] lg:h-[600px]">
    <!-- Background Design (GIF ONLY) -->
    <div class="absolute inset-0 z-0">
        <!-- The GIF covers the entire container -->
        <img src="{{ asset('storage/asset/Header-Hero.gif') }}" alt="Hero Latar Belakang PJPM" class="w-full h-full object-cover">
    </div>
</div>

<div class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            
            <!-- History Image/Graphic -->
            <div class="relative group">
                <div class="absolute -inset-4 bg-gradient-to-r from-pjpm-100 to-pjpm-50 rounded-3xl transform rotate-2 group-hover:rotate-1 transition-transform duration-300 z-0"></div>
                <div class="relative z-10 bg-white p-2 rounded-2xl shadow-xl overflow-hidden">
                    <img src="https://placehold.co/800x600/f3f4f6/1e3a8a?text=Sejarah+PJPM" alt="Sejarah Juruterapi Pergigian" class="w-full h-auto rounded-xl object-cover transform group-hover:scale-105 transition-transform duration-700">
                </div>
            </div>

            <!-- History Content -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2 flex items-center">
                    SEJARAH PROFESION 
                </h2>
                <h3 class="text-2xl font-semibold text-pjpm-600 mb-6">JURUTERAPI PERGIGIAN</h3>
                
                <div class="prose prose-lg text-gray-600 mb-8 leading-relaxed">
                    <p class="text-justify">
                        Juruterapi Pergigian adalah personel 'front-line' pergigian yang memainkan peranan penting dalam perkhidmatan kesihatan pergigian kepada kumpulan sasar umur 18 tahun ke bawah. 
                    </p>
                    <p class="mt-4 text-justify">
                        Kumpulan Juruterapi Pergigian adalah satu-satunya kumpulan 'operating auxiliary' yang menjalankan rawatan kesihatan pergigian asas kepada murid sekolah sekolah, tadika, pra-sekolah dan toddler di bawah pengawasan Pegawai Pergigian. Juruterapi Pergigian juga melaksanakan aktiviti pendidikan dan promosi kesihatan pergigian.
                    </p>
                </div>

                <a href="{{ url('sejarah') }}" class="inline-flex items-center font-semibold text-pjpm-600 hover:text-pjpm-800 transition-colors group">
                    Baca Sejarah Penuh
                    <svg class="w-5 h-5 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
            
        </div>
    </div>
</div>

<div class="py-20 bg-gray-50 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Berita Terkini</h2>
                <div class="w-20 h-1.5 bg-pjpm-500 rounded-full"></div>
            </div>
            <a href="{{ url('berita-terkini') }}" class="hidden sm:inline-flex items-center font-medium text-pjpm-600 hover:text-pjpm-800 transition-colors">
                Lihat Semua Berita
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @foreach($beritas as $berita)
                <!-- News Item -->
                <article class="relative bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col group h-full">
                    <div class="h-56 overflow-hidden relative bg-gray-100">
                        <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-bold text-pjpm-700 shadow-sm z-10 flex items-center">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $berita->created_at->format('Y-m-d') }}
                        </div>
                        <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt="{{ $berita->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <div class="p-6 flex-grow flex flex-col">
                        <h3 class="text-xl font-bold text-gray-900 mb-4 leading-tight group-hover:text-pjpm-600 transition-colors text-justify">
                            <a href="{{ url('berita/' . $berita->id) }}" class="focus:outline-none">
                                <span class="absolute inset-0 z-10 " aria-hidden="true"></span>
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
        
        <!-- Mobile View All Button -->
        <div class="mt-8 text-center sm:hidden">
            <a href="{{ url('berita-terkini') }}" class="inline-flex items-center px-6 py-3 border border-pjpm-200 text-base font-medium rounded-full text-pjpm-700 bg-white hover:bg-pjpm-50 transition-colors">
                Lihat Semua Berita
            </a>
        </div>

    </div>
</div>
@endsection