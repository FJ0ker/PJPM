@extends('layouts.app')

@section('title', 'Visi, Misi & Objektif - PJPM')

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
        <span class="text-pjpm-200 font-semibold tracking-wider uppercase text-sm mb-2 block">Mengenai Kami</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Visi, Misi & Objektif</h1>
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
                        <span class="ml-1 md:ml-2">Mengenai Kami</span>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                        <span class="ml-1 md:ml-2 text-pjpm-600 font-semibold">Visi, Misi & Objektif</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Main Content -->
<div class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Visi & Misi Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
            
            <!-- Visi -->
            <div class="bg-blue-50 rounded-2xl p-8 border border-blue-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity transform group-hover:scale-110">
                    <svg class="w-24 h-24 text-pjpm-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/></svg>
                </div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-pjpm-600 rounded-2xl flex items-center justify-center text-white mb-6 shadow-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">VISI</h2>
                    <p class="text-lg text-gray-700 leading-relaxed font-medium">
                        Menjadi sebuah persatuan yang berdaya saing, kreatif dan berinovatif serta bertaraf global.
                    </p>
                </div>
            </div>

            <!-- Misi -->
            <div class="bg-indigo-50 rounded-2xl p-8 border border-indigo-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:opacity-20 transition-opacity transform group-hover:scale-110">
                    <svg class="w-24 h-24 text-indigo-600" fill="currentColor" viewBox="0 0 24 24"><path d="M13 2.05v3.03c3.39.49 6 3.39 6 6.92 0 .9-.18 1.75-.48 2.54l2.6 1.53c.56-1.24.88-2.62.88-4.07 0-5.18-3.95-9.45-9-9.95zM12 19c-3.87 0-7-3.13-7-7 0-3.53 2.61-6.43 6-6.92V2.05c-5.06.5-9 4.76-9 9.95 0 5.52 4.47 10 9.99 10 3.31 0 6.24-1.61 8.06-4.09l-2.6-1.53C16.17 17.98 14.21 19 12 19z"/></svg>
                </div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-indigo-600 rounded-2xl flex items-center justify-center text-white mb-6 shadow-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">MISI</h2>
                    <p class="text-lg text-gray-700 leading-relaxed font-medium">
                        Memupuk kesepakatan dan persefahaman di antara satu sama lain dan meningkatkan pembangunan diri ke tahap yang lebih cemerlang samada di dalam negara mahu pun di luar negara.
                    </p>
                </div>
            </div>

        </div>

        <!-- Objektif Section -->
        <div class="mt-12">
            <div class="flex items-center mb-8">
                <div class="w-12 h-1 bg-pjpm-500 rounded-full mr-4"></div>
                <h2 class="text-3xl font-bold text-gray-900 uppercase">Objektif Penubuhan</h2>
            </div>
            
            <div class="bg-white rounded-2xl border border-gray-100 shadow-xl overflow-hidden">
                <div class="bg-gray-50 border-b border-gray-100 px-8 py-4">
                    <p class="text-gray-500 font-medium">Senarai Objektif Teras PJPM</p>
                </div>
                <ul class="divide-y divide-gray-100">
                    <li class="p-6 md:p-8 hover:bg-pjpm-50 transition-colors flex items-start group">
                        <span class="flex-shrink-0 w-10 h-10 rounded-full bg-pjpm-100 text-pjpm-600 flex items-center justify-center font-bold text-lg mr-6 group-hover:bg-pjpm-600 group-hover:text-white transition-colors">1</span>
                        <p class="text-lg text-gray-700 leading-relaxed pt-1">
                            Menjadi penggerak, mengerat dan mengukuhkan hubungan muhibah, kebajikan, kerjasama, persefahaman dan kesejahteraan sesama ahli.
                        </p>
                    </li>
                    <li class="p-6 md:p-8 hover:bg-pjpm-50 transition-colors flex items-start group">
                        <span class="flex-shrink-0 w-10 h-10 rounded-full bg-pjpm-100 text-pjpm-600 flex items-center justify-center font-bold text-lg mr-6 group-hover:bg-pjpm-600 group-hover:text-white transition-colors">2</span>
                        <p class="text-lg text-gray-700 leading-relaxed pt-1">
                            Memperkasa dan memartabatkan profesionalisme ahli dalam bidang Kesihatan pergigian.
                        </p>
                    </li>
                    <li class="p-6 md:p-8 hover:bg-pjpm-50 transition-colors flex items-start group">
                        <span class="flex-shrink-0 w-10 h-10 rounded-full bg-pjpm-100 text-pjpm-600 flex items-center justify-center font-bold text-lg mr-6 group-hover:bg-pjpm-600 group-hover:text-white transition-colors">3</span>
                        <p class="text-lg text-gray-700 leading-relaxed pt-1">
                            Memajukan kepentingan ahli-ahlinya dalam hal kebajikan kemasyarakatan dan pengetahuan.
                        </p>
                    </li>
                    <li class="p-6 md:p-8 hover:bg-pjpm-50 transition-colors flex items-start group">
                        <span class="flex-shrink-0 w-10 h-10 rounded-full bg-pjpm-100 text-pjpm-600 flex items-center justify-center font-bold text-lg mr-6 group-hover:bg-pjpm-600 group-hover:text-white transition-colors">4</span>
                        <p class="text-lg text-gray-700 leading-relaxed pt-1">
                            Menganjurkan persidangan, latihan, kursus, dialog, seminar dan sebagainya untuk kebajikan ahli-ahli.
                        </p>
                    </li>
                    <li class="p-6 md:p-8 hover:bg-pjpm-50 transition-colors flex items-start group">
                        <span class="flex-shrink-0 w-10 h-10 rounded-full bg-pjpm-100 text-pjpm-600 flex items-center justify-center font-bold text-lg mr-6 group-hover:bg-pjpm-600 group-hover:text-white transition-colors">5</span>
                        <p class="text-lg text-gray-700 leading-relaxed pt-1">
                            Menanam dan menerap nilai-nilai murni kepimpinan kepada ahli-ahli agar lebih efisien dan berdaya saing berlandaskan penyatupaduan.
                        </p>
                    </li>
                </ul>
            </div>
        </div>

    </div>
</div>
@endsection