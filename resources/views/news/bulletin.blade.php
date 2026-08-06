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
        <span class="text-pjpm-200 font-semibold tracking-wider text-white uppercase text-sm mb-2 block">Berita</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Buletin Rasmi</h1>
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
            
            @foreach($buletins as $buletin)
                <!-- Bulletin Placeholder 1 (Latest) -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col group transform hover:-translate-y-1">
                    <div class="h-80 overflow-hidden relative bg-gray-100 rounded-t-2xl p-4 flex items-center justify-center">

                        @if($loop->first)
                            <div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-md text-xs font-bold shadow-sm z-10 animate-pulse">
                                TERKINI
                            </div>
                        @endif
                        
                        <div class="w-full h-full bg-white shadow-md border border-gray-200 p-2 flex flex-col items-center justify-center relative overflow-hidden group-hover:shadow-lg transition-shadow">
                            <img
                                src="{{ asset('storage/buletin/' . $buletin->image) }}"
                                alt="{{ $buletin->name }}"
                                class="relative object-cover mb-4"
                            />
                        </div>
                    </div>
                    <div class="p-6 flex-grow flex flex-col border-t border-gray-50">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-lg font-bold text-gray-900 leading-tight">{{ $buletin->name }}</h3>
                        </div>
                        <p class="text-sm text-gray-500 mb-6 flex-grow">Rangkuman aktiviti awal tahun, maklumat persidangan, dan artikel khas dari ahli jawatankuasa.</p>
                        
                        <a href="{{ $buletin->link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center w-full px-4 py-2.5 bg-pjpm-50 text-pjpm-700 font-semibold rounded-xl hover:bg-pjpm-600 hover:text-white transition-colors duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            Muat Turun (PDF)
                        </a>
                    </div>
                </div>
            @endforeach

        </div>

    </div>
</div>
@endsection