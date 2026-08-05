@extends('layouts.app')

@section('title', 'Laman Utama - PJPM')

@section('content')
<div class="relative bg-pjpm-900 overflow-hidden">
    <!-- Background Design -->
    <div class="absolute inset-0 z-0">
        <div class="absolute inset-0 bg-gradient-to-r from-pjpm-900 to-pjpm-700 opacity-90"></div>
        <!-- Decorative shapes -->
        <svg class="absolute left-full transform -translate-x-1/2 -translate-y-1/4 h-[40rem] w-[40rem] text-pjpm-600 opacity-20" fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
            <polygon points="50,0 100,0 50,100 0,100" />
        </svg>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
        <div class="max-w-3xl">
            <span class="inline-block py-1 px-3 rounded-full bg-pjpm-100 text-pjpm-700 font-semibold text-sm mb-6 tracking-wide uppercase">Acara Utama</span>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight mb-8 leading-tight">
                7th Malaysian Dental Therapists' Scientific Conference.
            </h1>
            
            <div class="space-y-4 text-lg text-blue-50 mb-10 leading-relaxed font-light">
                <p>
                    Kami dengan sukacitanya menjemput anda semua untuk menyertai Persidangan Juruterapi Pergigian Ke-7.
                </p>
                <p>
                    Jangan lepaskan peluang untuk menimba ilmu, berkongsi pengalaman dan memperluas jaringan profesional bersama rakan-rakan dalam bidang pergigian.
                </p>
                <p class="italic text-blue-200">
                    We are pleased to invite all of you to participate in the 7th Dental Therapist Conference. Don't miss this opportunity to gain knowledge, share experiences, and expand your professional network with colleagues in the dental field.
                </p>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="https://conference.dentherapistmsia.com/event/registration/2" target="_blank" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-pjpm-900 bg-white rounded-full hover:bg-pjpm-50 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1">
                    Daftar Sekarang
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                <a href="https://conference.dentherapistmsia.com/event/registration/2" target="_blank" class="inline-flex items-center justify-center px-8 py-4 text-base font-medium text-white border-2 border-white/30 rounded-full hover:bg-white/10 transition-all duration-300 backdrop-blur-sm">
                    Register for Conference
                </a>
            </div>
        </div>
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
                    <p>
                        Juruterapi Pergigian adalah personel 'front-line' pergigian yang memainkan peranan penting dalam perkhidmatan kesihatan pergigian kepada kumpulan sasar umur 18 tahun ke bawah. 
                    </p>
                    <p class="mt-4">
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
            
            <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col group">
                <div class="h-48 overflow-hidden relative">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-pjpm-700 shadow-sm z-10">
                        13 Feb 2026
                    </div>
                    <img src="https://placehold.co/600x400/e0e7ff/1e3a8a?text=Pemangkuan+Gred" alt="Berita 1" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <h3 class="text-lg font-bold text-gray-900 mb-3 leading-snug group-hover:text-pjpm-600 transition-colors">
                        <a href="{{ url('berita-terkini') }}" class="focus:outline-none">
                            <span class="absolute inset-0" aria-hidden="true"></span>
                            PEMBERITAHUAN PENEMPATAN PEMANGKUAN JURUTERAPI PERGIGIAN GRED U5 KE GRED U6 KKM KK
                        </a>
                    </h3>
                    <p class="text-gray-500 text-sm mt-auto">Kementerian Kesihatan Malaysia</p>
                </div>
            </article>

            <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col group">
                <div class="h-48 overflow-hidden relative">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-pjpm-700 shadow-sm z-10">
                        02 Feb 2026
                    </div>
                    <img src="https://placehold.co/600x400/e0e7ff/1e3a8a?text=Webinar+Ramadhan" alt="Berita 2" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <h3 class="text-lg font-bold text-gray-900 mb-3 leading-snug group-hover:text-pjpm-600 transition-colors">
                        <a href="{{ url('berita-terkini') }}" class="focus:outline-none">
                            <span class="absolute inset-0" aria-hidden="true"></span>
                            Webinar Ramadhan
                        </a>
                    </h3>
                    <p class="text-gray-500 text-sm mt-auto">Program / Aktiviti</p>
                </div>
            </article>

            <article class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-shadow duration-300 overflow-hidden border border-gray-100 flex flex-col group">
                <div class="h-48 overflow-hidden relative">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-pjpm-700 shadow-sm z-10">
                        01 Feb 2026
                    </div>
                    <img src="https://placehold.co/600x400/e0e7ff/1e3a8a?text=7th+Conference" alt="Berita 3" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                </div>
                <div class="p-6 flex-grow flex flex-col">
                    <h3 class="text-lg font-bold text-gray-900 mb-3 leading-snug group-hover:text-pjpm-600 transition-colors">
                        <a href="{{ url('berita-terkini') }}" class="focus:outline-none">
                            <span class="absolute inset-0" aria-hidden="true"></span>
                            1st Annoucement 7th Malaysian Dental Therapists' Scientific Conference 2026
                        </a>
                    </h3>
                    <p class="text-gray-500 text-sm mt-auto">Pengumuman Rasmi</p>
                </div>
            </article>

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