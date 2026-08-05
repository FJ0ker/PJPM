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
        <span class="text-pjpm-200 font-semibold tracking-wider uppercase text-sm mb-2 block">Berita</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Berita Terkini</h1>
    </div>
</div>

<!-- Breadcrumbs -->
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
                        <span class="ml-1 md:ml-2 text-pjpm-600 font-semibold">Berita Terkini</span>
                    </div>
                </li>
            </ol>
        </nav>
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
            
            <!-- News Item 1 -->
            <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col group h-full">
                <div class="h-56 overflow-hidden relative bg-gray-100">
                    <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-bold text-pjpm-700 shadow-sm z-10 flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        13 Feb 2026
                    </div>
                    <img src="https://placehold.co/800x600/e0e7ff/1e3a8a?text=Pemangkuan+U5+ke+U6" alt="PEMBERITAHUAN PENEMPATAN" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <div class="mb-3">
                        <span class="inline-block px-3 py-1 bg-blue-50 text-pjpm-600 rounded-md text-xs font-semibold tracking-wide uppercase">Pengumuman</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 leading-tight group-hover:text-pjpm-600 transition-colors">
                        <a href="#" class="focus:outline-none">
                            <span class="absolute inset-0" aria-hidden="true"></span>
                            PEMBERITAHUAN PENEMPATAN PEMANGKUAN JURUTERAPI PERGIGIAN GRED U5 KE GRED U6 KKM KK
                        </a>
                    </h3>
                    <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-500">Baca Lanjut</span>
                        <svg class="w-5 h-5 text-pjpm-500 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </div>
                </div>
            </article>

            <!-- News Item 2 -->
            <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col group h-full">
                <div class="h-56 overflow-hidden relative bg-gray-100">
                    <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-bold text-pjpm-700 shadow-sm z-10 flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        02 Feb 2026
                    </div>
                    <img src="https://placehold.co/800x600/e0e7ff/1e3a8a?text=Webinar+Ramadhan" alt="Webinar Ramadhan" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <div class="mb-3">
                        <span class="inline-block px-3 py-1 bg-green-50 text-green-600 rounded-md text-xs font-semibold tracking-wide uppercase">Aktiviti</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 leading-tight group-hover:text-pjpm-600 transition-colors">
                        <a href="#" class="focus:outline-none">
                            <span class="absolute inset-0" aria-hidden="true"></span>
                            Webinar Ramadhan
                        </a>
                    </h3>
                    <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-500">Baca Lanjut</span>
                        <svg class="w-5 h-5 text-pjpm-500 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </div>
                </div>
            </article>

            <!-- News Item 3 -->
            <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col group h-full">
                <div class="h-56 overflow-hidden relative bg-gray-100">
                    <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-bold text-pjpm-700 shadow-sm z-10 flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        01 Feb 2026
                    </div>
                    <img src="https://placehold.co/800x600/e0e7ff/1e3a8a?text=7th+Conference+2026" alt="7th Conference" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <div class="mb-3">
                        <span class="inline-block px-3 py-1 bg-purple-50 text-purple-600 rounded-md text-xs font-semibold tracking-wide uppercase">Persidangan</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 leading-tight group-hover:text-pjpm-600 transition-colors">
                        <a href="#" class="focus:outline-none">
                            <span class="absolute inset-0" aria-hidden="true"></span>
                            1st Annoucement 7th Malaysian Dental Therapists' Scientific Conference 2026
                        </a>
                    </h3>
                    <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-500">Baca Lanjut</span>
                        <svg class="w-5 h-5 text-pjpm-500 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </div>
                </div>
            </article>

            <!-- News Item 4 -->
            <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col group h-full">
                <div class="h-56 overflow-hidden relative bg-gray-100">
                    <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-4 py-1.5 rounded-full text-sm font-bold text-pjpm-700 shadow-sm z-10 flex items-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        15 Jan 2026
                    </div>
                    <img src="https://placehold.co/800x600/e0e7ff/1e3a8a?text=Iklan+Pemangkuan+U6+ke+U7" alt="Iklan Pemangkuan" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <div class="mb-3">
                        <span class="inline-block px-3 py-1 bg-blue-50 text-pjpm-600 rounded-md text-xs font-semibold tracking-wide uppercase">Pengumuman</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 leading-tight group-hover:text-pjpm-600 transition-colors">
                        <a href="#" class="focus:outline-none">
                            <span class="absolute inset-0" aria-hidden="true"></span>
                            Iklan Pemangkuan Juruterapi Pergigian Gred U6 Ke U7
                        </a>
                    </h3>
                    <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-500">Baca Lanjut</span>
                        <svg class="w-5 h-5 text-pjpm-500 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </div>
                </div>
            </article>

        </div>

    </div>
</div>
@endsection