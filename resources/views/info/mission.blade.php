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
        <span class="text-pjpm-200 font-semibold tracking-wider text-white uppercase text-sm mb-2 block">Mengenai Kami</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Visi, Misi & Objektif</h1>
    </div>
</div>

<!-- Main Content -->
<div class="py-16 bg-gray-50 min-h-[50vh]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <!-- Visi Card -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 flex flex-col items-center text-center hover:shadow-lg transition-shadow duration-300">
                <div class="w-16 h-16 bg-blue-100 text-pjpm-600 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-4 uppercase">Visi</h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Menjadi sebuah persatuan yang berdaya saing, kreatif dan berinovatif serta bertaraf global.
                </p>
            </div>

            <!-- Misi Card -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 flex flex-col items-center text-center hover:shadow-lg transition-shadow duration-300">
                <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-4 uppercase">Misi</h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Memupuk kesepakatan dan persefahaman di antara satu sama lain dan meningkatkan pembangunan diri ke tahap yang lebih cemerlang samada di dalam negara mahu pun di luar negara.
                </p>
            </div>
        </div>

        <!-- Objektif Section -->
        <div class="bg-white rounded-3xl p-8 md:p-12 shadow-sm border border-gray-100">
            <div class="flex items-center mb-10">
                <div class="w-2 h-8 bg-pjpm-500 rounded-full mr-4"></div>
                <h2 class="text-3xl font-bold text-gray-900 uppercase">Objektif Penubuhan</h2>
            </div>
            
            <ul class="space-y-6">
                <li class="flex items-start">
                    <span class="flex-shrink-0 w-8 h-8 bg-pjpm-100 text-pjpm-600 rounded-full flex items-center justify-center font-bold text-sm mr-4 mt-0.5">1</span>
                    <p class="text-lg text-gray-700 leading-relaxed text-justify">Menjadi penggerak, mengerat dan mengukuhkan hubungan muhibah, kebajikan, kerjasama, persefahaman dan kesejahteraan sesama ahli.</p>
                </li>
                <li class="flex items-start">
                    <span class="flex-shrink-0 w-8 h-8 bg-pjpm-100 text-pjpm-600 rounded-full flex items-center justify-center font-bold text-sm mr-4 mt-0.5">2</span>
                    <p class="text-lg text-gray-700 leading-relaxed text-justify">Memperkasa dan memartabatkan profesionalisme ahli dalam bidang Kesihatan pergigian.</p>
                </li>
                <li class="flex items-start">
                    <span class="flex-shrink-0 w-8 h-8 bg-pjpm-100 text-pjpm-600 rounded-full flex items-center justify-center font-bold text-sm mr-4 mt-0.5">3</span>
                    <p class="text-lg text-gray-700 leading-relaxed text-justify">Memajukan kepentingan ahli-ahlinya dalam hal kebajikan kemasyarakatan dan pengetahuan.</p>
                </li>
                <li class="flex items-start">
                    <span class="flex-shrink-0 w-8 h-8 bg-pjpm-100 text-pjpm-600 rounded-full flex items-center justify-center font-bold text-sm mr-4 mt-0.5">4</span>
                    <p class="text-lg text-gray-700 leading-relaxed text-justify">Menganjurkan persidangan, latihan, kursus, dialog, seminar dan sebagainya untuk kebajikan ahli-ahli.</p>
                </li>
                <li class="flex items-start">
                    <span class="flex-shrink-0 w-8 h-8 bg-pjpm-100 text-pjpm-600 rounded-full flex items-center justify-center font-bold text-sm mr-4 mt-0.5">5</span>
                    <p class="text-lg text-gray-700 leading-relaxed text-justify">Menanam dan menerap nilai-nilai murni kepimpinan kepada ahli-ahli agar lebih efisien dan berdaya saing berlandaskan penyatupaduan.</p>
                </li>
            </ul>
        </div>

    </div>
</div>
@endsection