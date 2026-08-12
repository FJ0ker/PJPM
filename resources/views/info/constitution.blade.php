@extends('layouts.app')

@section('title', 'Perlembagaan Persatuan - PJPM')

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
        <span class="text-pjpm-200 font-semibold tracking-wider text-white uppercase text-sm mb-2 block">Mengenai Kami</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Perlembagaan Persatuan</h1>
    </div>
</div>

<!-- Main Content -->
<div class="py-16 bg-white min-h-[40vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden p-8 md:p-12">
            <div class="flex items-center mb-8">
                <div class="w-2 h-8 bg-pjpm-500 rounded-full mr-4"></div>
                <h2 class="text-3xl font-bold text-gray-900">Perlembagaan Persatuan</h2>
            </div>
            
            <div class="prose prose-lg text-gray-700 max-w-none leading-relaxed">
                <p class="text-xl font-medium border-l-4 border-pjpm-200 pl-6 py-2 bg-pjpm-50 rounded-r-lg mb-10 ">
                    Juruterapi Pergigian adalah personel 'front-line' pergigian yang memainkan peranan penting dalam perkhidmatan kesihatan pergigian kepada kumpulan sasar umur 18 tahun ke bawah.
                </p>
                
                <!-- PDF Download/View Section -->
                <div class="mt-8 p-8 bg-gray-50 rounded-2xl border border-gray-100 text-center flex flex-col items-center">
                    <div class="w-20 h-20 bg-white rounded-full shadow-sm flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-pjpm-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Buku Undang-Undang Persatuan</h3>
                    <p class="text-gray-600 mb-8 max-w-lg">
                        Sila muat turun atau lihat dokumen penuh Perlembagaan Persatuan Juruterapi Pergigian Malaysia (PJPM) melalui pautan di bawah.
                    </p>
                    
                    <a href="{{ asset('storage/asset/BUKU-UNDANG-UNDANG-PERSATUAN-JP.pdf') }}" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white bg-pjpm-600 rounded-full hover:bg-pjpm-700 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1 group">
                        <svg class="w-5 h-5 mr-2 transform group-hover:-translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Lihat / Muat Turun PDF
                    </a>
                </div>
                
            </div>
        </div>

    </div>
</div>
@endsection