@extends('layouts.app')

@section('content')
<div class="bg-pjpm-900 py-12 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-pjpm-900 to-pjpm-700 opacity-90"></div>
    <div class="absolute right-0 top-0 w-1/3 h-full opacity-10">
        <svg fill="currentColor" viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full text-white">
            <polygon points="100,0 100,100 0,100" />
        </svg>
    </div>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight leading-tight mb-4">
            {{ $gallery->title }}
        </h1>
        <div class="flex items-center text-pjpm-100 text-sm">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            {{ $gallery->date->format('d F Y') }}
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-md overflow-hidden">
        <div class="p-6 md:p-8">
            <div class="mt-6 flex justify-center bg-gray-50 rounded-lg p-2 md:p-4">
                @php
                    $isGoogleDrive = false;
                    $iframeUrl = '';
                    
                    if (!empty($gallery->link)) {
                        $url = $gallery->link;
                        $id = null;
                        $isFolder = false;
                        
                        // Extract ID from Google Drive file link
                        if (preg_match('/\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
                            $id = $matches[1];
                        } 
                        // Extract ID from Google Drive folder link
                        elseif (preg_match('/\/folders\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
                            $id = $matches[1];
                            $isFolder = true;
                        }
                        // Extract ID from generic id= parameter
                        elseif (preg_match('/id=([a-zA-Z0-9_-]+)/', $url, $matches)) {
                            $id = $matches[1];
                            if (strpos($url, 'folders') !== false || strpos($url, 'folderview') !== false) {
                                $isFolder = true;
                            }
                        }
                        
                        if ($id) {
                            $isGoogleDrive = true;
                            if ($isFolder) {
                                // URL format for embedding Google Drive folders
                                $iframeUrl = 'https://drive.google.com/embeddedfolderview?id=' . $id . '#grid';
                            } else {
                                // URL format for embedding Google Drive files
                                $iframeUrl = 'https://drive.google.com/file/d/' . $id . '/preview';
                            }
                        }
                    }
                @endphp

                @if($isGoogleDrive)
                    <iframe src="{{ $iframeUrl }}" class="w-full rounded shadow-sm border border-gray-200" style="height: 70vh; min-height: 500px;" frameborder="0" allow="autoplay" allowfullscreen></iframe>
                @elseif(!empty($gallery->image))
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="max-w-full h-auto object-contain max-h-[70vh] rounded shadow-sm border border-gray-200">
                @else
                    <div class="py-20 text-gray-400 text-center">
                        <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <p>Tiada imej disediakan.</p>
                    </div>
                @endif
            </div>

            <div class="mt-8 flex justify-between items-center">
                <a href="{{ url('/galeri') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Senarai Galeri
                </a>
                
                @if(!empty($gallery->link))
                    <a href="{{ $gallery->link }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm font-medium transition-colors">
                        Buka di Tab Baru
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection