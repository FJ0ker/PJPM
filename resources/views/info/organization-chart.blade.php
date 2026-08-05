@extends('layouts.app')

@section('title', 'Carta Organisasi - PJPM')

@section('content')
<div class="bg-pjpm-900 py-16 lg:py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-pjpm-900 to-pjpm-700 opacity-90"></div>
    <div class="absolute right-0 top-0 w-1/2 h-full opacity-10">
        <svg fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full text-white">
            <polygon points="100,0 100,100 0,100" />
        </svg>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="text-pjpm-200 font-semibold tracking-wider uppercase text-sm mb-2 block">Mengenai Kami</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Carta Organisasi</h1>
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
                        <span class="ml-1 md:ml-2">Mengenai Kami</span>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg>
                        <span class="ml-1 md:ml-2 text-pjpm-600 font-semibold">Carta Organisasi</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Text -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4 uppercase">Struktur Kepimpinan PJPM</h2>
            <div class="w-24 h-1.5 bg-pjpm-500 rounded-full mx-auto mb-6"></div>
            <p class="text-lg text-gray-600 leading-relaxed">
                Barisan kepimpinan yang berdedikasi dalam menerajui Persatuan Juruterapi Pergigian Malaysia ke arah kecemerlangan profesion dan kebajikan ahli.
            </p>
        </div>

        <!-- Main Graphic Placeholder -->
        <div class="mb-20">
            <div class="bg-gray-50 p-4 sm:p-8 rounded-3xl border border-gray-100 shadow-inner text-center">
                <img src="https://placehold.co/1200x800/eff6ff/1e3a8a?text=Rajah+Carta+Organisasi+Kumpulan" alt="Carta Organisasi PJPM" class="w-full h-auto rounded-2xl shadow-md border border-white mx-auto">
                <p class="text-sm text-gray-500 mt-4 italic">Rajah struktur rasmi organisasi Persatuan Juruterapi Pergigian Malaysia.</p>
            </div>
        </div>

        <!-- Committee Profiles -->
        <div class="mt-16">
            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Jawatankuasa Tertinggi</h3>
            
            <!-- President Tier (Top) -->
            <div class="flex justify-center mb-12">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-lg hover:shadow-xl transition-shadow w-full max-w-sm text-center group">
                    <div class="relative w-32 h-32 mx-auto mb-6">
                        <div class="absolute inset-0 bg-pjpm-100 rounded-full transform group-hover:scale-110 transition-transform duration-300"></div>
                        <img src="https://placehold.co/200x200/2563eb/ffffff?text=FR" alt="Fatimah Rahman" class="relative z-10 w-32 h-32 object-cover rounded-full border-4 border-white shadow-md">
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-1">Fatimah Rahman</h4>
                    <p class="text-pjpm-600 font-semibold mb-3">Presiden</p>
                    <p class="text-sm text-gray-500">Menerajui visi dan misi persatuan demi memperkasakan profesion Juruterapi Pergigian di seluruh Malaysia.</p>
                </div>
            </div>

            <!-- Vice Presidents / Secretary Tier (Middle) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <!-- Profile Card -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-md hover:shadow-lg transition-shadow text-center group">
                    <div class="relative w-24 h-24 mx-auto mb-4">
                        <div class="absolute inset-0 bg-gray-100 rounded-full transform group-hover:scale-110 transition-transform duration-300"></div>
                        <img src="https://placehold.co/200x200/9ca3af/ffffff?text=TP" alt="Timbalan Presiden" class="relative z-10 w-24 h-24 object-cover rounded-full border-4 border-white shadow-sm">
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">[Nama Timbalan]</h4>
                    <p class="text-pjpm-600 font-medium text-sm">Timbalan Presiden</p>
                </div>

                <!-- Profile Card -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-md hover:shadow-lg transition-shadow text-center group">
                    <div class="relative w-24 h-24 mx-auto mb-4">
                        <div class="absolute inset-0 bg-gray-100 rounded-full transform group-hover:scale-110 transition-transform duration-300"></div>
                        <img src="https://placehold.co/200x200/9ca3af/ffffff?text=SA" alt="Setiausaha Agung" class="relative z-10 w-24 h-24 object-cover rounded-full border-4 border-white shadow-sm">
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">[Nama Setiausaha]</h4>
                    <p class="text-pjpm-600 font-medium text-sm">Setiausaha Agung</p>
                </div>

                <!-- Profile Card -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-md hover:shadow-lg transition-shadow text-center group">
                    <div class="relative w-24 h-24 mx-auto mb-4">
                        <div class="absolute inset-0 bg-gray-100 rounded-full transform group-hover:scale-110 transition-transform duration-300"></div>
                        <img src="https://placehold.co/200x200/9ca3af/ffffff?text=BA" alt="Bendahari Agung" class="relative z-10 w-24 h-24 object-cover rounded-full border-4 border-white shadow-sm">
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">[Nama Bendahari]</h4>
                    <p class="text-pjpm-600 font-medium text-sm">Bendahari Agung</p>
                </div>
            </div>

            <!-- Committee Members Tier (Bottom) -->
            <div class="mt-12">
                <h3 class="text-xl font-bold text-gray-800 mb-6 text-center">Ahli Jawatankuasa (AJK)</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                    
                    @for ($i = 1; $i <= 8; $i++)
                    <div class="bg-gray-50 rounded-xl p-5 border border-gray-100 text-center hover:bg-white hover:shadow-md transition-all">
                        <div class="w-16 h-16 mx-auto bg-gray-200 rounded-full mb-3 flex items-center justify-center text-gray-400">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">[Nama AJK {{ $i }}]</h4>
                        <p class="text-pjpm-500 text-xs font-medium">Biro / Portfolio</p>
                    </div>
                    @endfor

                </div>
            </div>

        </div>
    </div>
</div>
@endsection