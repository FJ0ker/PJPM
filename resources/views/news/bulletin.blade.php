@extends('layouts.app')

@section('title', 'Buletin - PJPM')

@section('content')
<div class="bg-pjpm-900 py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-pjpm-900 to-pjpm-700 opacity-90"></div>
    <div class="absolute right-0 top-0 w-1/2 h-full opacity-10">
        <svg fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full text-white">
            <polygon points="100,0 100,100 0,100" />
        </svg>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="text-pjpm-200 font-semibold tracking-wider uppercase text-sm mb-2 block">Berita</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Buletin Rasmi</h1>
    </div>
</div>

<div class="bg-gray-100 border-b border-gray-200 py-3">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-sm font-medium text-gray-500" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ url('/') }}" class="hover:text-pjpm-600 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
                        Laman Utama
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                        <span class="ml-1 md:ml-2">Berita</span>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                        <span class="ml-1 md:ml-2 text-pjpm-600 font-semibold">Buletin</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

<div class="py-16 bg-white min-h-[50vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Penerbitan Buletin PJPM</h2>
            <div class="w-24 h-1.5 bg-pjpm-500 rounded-full mx-auto mb-6"></div>
            <p class="text-lg text-gray-600 leading-relaxed">
                Muat turun dan baca edisi terkini buletin rasmi Persatuan Juruterapi Pergigian Malaysia untuk mengetahui perkembangan semasa, artikel kesihatan, dan liputan aktiviti persatuan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Bulletin Placeholder 1 (Latest) -->
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col group transform hover:-translate-y-1">
                <div class="h-80 overflow-hidden relative bg-gray-100 rounded-t-2xl p-4 flex items-center justify-center">
                    <div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-md text-xs font-bold shadow-sm z-10 animate-pulse">
                        TERKINI
                    </div>
                    <!-- Mockup Cover -->
                    <div class="w-full h-full bg-white shadow-md border border-gray-200 p-2 flex flex-col items-center justify-center relative overflow-hidden group-hover:shadow-lg transition-shadow">
                        <div class="absolute top-0 left-0 w-full h-1/3 bg-pjpm-600"></div>
                        <h4 class="relative z-10 text-white font-bold text-xl mb-12">BULETIN PJPM</h4>
                        <svg class="w-16 h-16 text-pjpm-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 7H20z"></path></svg>
                        <p class="text-gray-400 font-medium text-sm">Edisi 2025 / Bil. 1</p>
                    </div>
                </div>
                <div class="p-6 flex-grow flex flex-col border-t border-gray-50">
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="text-lg font-bold text-gray-900 leading-tight">Buletin PJPM Edisi 2025 (Keluaran Pertama)</h3>
                    </div>
                    <p class="text-sm text-gray-500 mb-6 flex-grow">Rangkuman aktiviti awal tahun, maklumat persidangan, dan artikel khas dari ahli jawatankuasa.</p>
                    
                    <a href="#" class="inline-flex items-center justify-center w-full px-4 py-2.5 bg-pjpm-50 text-pjpm-700 font-semibold rounded-xl hover:bg-pjpm-600 hover:text-white transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Muat Turun (PDF)
                    </a>
                </div>
            </div>

            <!-- Bulletin Placeholder 2 -->
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col group transform hover:-translate-y-1">
                <div class="h-80 overflow-hidden relative bg-gray-100 rounded-t-2xl p-4 flex items-center justify-center">
                    <div class="absolute top-4 right-4 bg-gray-800 text-white px-2 py-1 rounded text-xs font-medium z-10 opacity-70">
                        2.4 MB
                    </div>
                    <!-- Mockup Cover -->
                    <div class="w-full h-full bg-white shadow-md border border-gray-200 p-2 flex flex-col items-center justify-center relative overflow-hidden group-hover:shadow-lg transition-shadow">
                        <div class="absolute top-0 left-0 w-full h-1/3 bg-indigo-600"></div>
                        <h4 class="relative z-10 text-white font-bold text-xl mb-12">BULETIN PJPM</h4>
                        <svg class="w-16 h-16 text-indigo-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 7H20z"></path></svg>
                        <p class="text-gray-400 font-medium text-sm">Edisi 2024 / Bil. 2</p>
                    </div>
                </div>
                <div class="p-6 flex-grow flex flex-col border-t border-gray-50">
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="text-lg font-bold text-gray-900 leading-tight">Buletin PJPM Edisi 2024 (Keluaran Kedua)</h3>
                    </div>
                    <p class="text-sm text-gray-500 mb-6 flex-grow">Fokus kepada cabaran profesion, ulasan mesyuarat agung tahunan, dan pencapaian ahli di seluruh negara.</p>
                    
                    <a href="#" class="inline-flex items-center justify-center w-full px-4 py-2.5 bg-gray-50 text-gray-700 font-semibold rounded-xl hover:bg-pjpm-600 hover:text-white transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Muat Turun (PDF)
                    </a>
                </div>
            </div>

            <!-- Bulletin Placeholder 3 -->
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col group transform hover:-translate-y-1">
                <div class="h-80 overflow-hidden relative bg-gray-100 rounded-t-2xl p-4 flex items-center justify-center">
                    <div class="absolute top-4 right-4 bg-gray-800 text-white px-2 py-1 rounded text-xs font-medium z-10 opacity-70">
                        3.1 MB
                    </div>
                    <!-- Mockup Cover -->
                    <div class="w-full h-full bg-white shadow-md border border-gray-200 p-2 flex flex-col items-center justify-center relative overflow-hidden group-hover:shadow-lg transition-shadow">
                        <div class="absolute top-0 left-0 w-full h-1/3 bg-teal-600"></div>
                        <h4 class="relative z-10 text-white font-bold text-xl mb-12">BULETIN PJPM</h4>
                        <svg class="w-16 h-16 text-teal-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5L18.5 7H20z"></path></svg>
                        <p class="text-gray-400 font-medium text-sm">Edisi 2024 / Bil. 1</p>
                    </div>
                </div>
                <div class="p-6 flex-grow flex flex-col border-t border-gray-50">
                    <div class="flex justify-between items-start mb-3">
                        <h3 class="text-lg font-bold text-gray-900 leading-tight">Buletin PJPM Edisi 2024 (Keluaran Pertama)</h3>
                    </div>
                    <p class="text-sm text-gray-500 mb-6 flex-grow">Edisi khas menampilkan sejarah awal penubuhan dan wawasan kepimpinan baharu.</p>
                    
                    <a href="#" class="inline-flex items-center justify-center w-full px-4 py-2.5 bg-gray-50 text-gray-700 font-semibold rounded-xl hover:bg-pjpm-600 hover:text-white transition-colors duration-300">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Muat Turun (PDF)
                    </a>
                </div>
            </div>

        </div>

        <!-- Archive Link / Pagination Placeholder -->
        <div class="mt-16 text-center border-t border-gray-100 pt-10">
            <p class="text-gray-500 mb-4">Sedang mencari edisi buletin yang lebih lama?</p>
            <a href="#" class="inline-flex items-center font-medium text-pjpm-600 hover:text-pjpm-800 transition-colors bg-white px-6 py-2 rounded-full border border-pjpm-200 hover:bg-pjpm-50 shadow-sm">
                Lihat Arkib Buletin
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

    </div>
</div>
@endsection