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
        <span class="text-pjpm-200 font-semibold tracking-wider text-white uppercase text-sm mb-2 block">Mengenai Kami</span>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Carta Organisasi</h1>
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

        @php
            $people = \App\Models\OrganizationPerson::orderBy('sort_order')->get();
            $tier1 = $people->where('tier', 1);
            $tier2 = $people->where('tier', 2);
            $tier3 = $people->where('tier', 3);
            $tier4 = $people->where('tier', 4);
            $tier5 = $people->where('tier', 5);
        @endphp

        <!-- Committee Profiles -->
        <div class="mt-16">
            <h3 class="text-2xl font-bold text-gray-900 mb-8 text-center">Jawatankuasa Tertinggi</h3>
            
            <!-- Tier 1: President (Top) -->
            @if($tier1->count() > 0)
            <div class="flex justify-center mb-12">
                @foreach($tier1 as $person)
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-lg hover:shadow-xl transition-shadow w-full max-w-sm text-center group">
                    <div class="relative w-32 h-32 mx-auto mb-6">
                        <div class="absolute inset-0 bg-pjpm-100 rounded-full transform group-hover:scale-110 transition-transform duration-300"></div>
                        <img src="{{ $person->image ? asset('storage/org/' . $person->image) : 'https://placehold.co/200x200/2563eb/ffffff?text=' . urlencode(strtoupper(substr($person->name, 0, 2))) }}" alt="{{ $person->name }}" class="relative z-10 w-32 h-32 object-cover rounded-full border-4 border-white shadow-md">
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-1">{{ $person->name }}</h4>
                    <p class="text-pjpm-600 font-semibold mb-3">{{ $person->position }}</p>
                    <p class="text-sm text-gray-500">Menerajui visi dan misi persatuan demi memperkasakan profesion Juruterapi Pergigian di seluruh Malaysia.</p>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Tier 2: Timbalan Presiden -->
            @if($tier2->count() > 0)
            <div class="flex justify-center mb-12">
                @foreach($tier2 as $person)
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-lg hover:shadow-xl transition-shadow w-full max-w-sm text-center group">
                    <div class="relative w-28 h-28 mx-auto mb-6">
                        <div class="absolute inset-0 bg-pjpm-100 rounded-full transform group-hover:scale-110 transition-transform duration-300"></div>
                        <img src="{{ $person->image ? asset('storage/org/' . $person->image) : 'https://placehold.co/200x200/9ca3af/ffffff?text=' . urlencode(strtoupper(substr($person->name, 0, 2))) }}" alt="{{ $person->name }}" class="relative z-10 w-28 h-28 object-cover rounded-full border-4 border-white shadow-md">
                    </div>
                    <h4 class="text-xl font-bold text-gray-900 mb-1">{{ $person->name }}</h4>
                    <p class="text-pjpm-600 font-semibold mb-3">{{ $person->position }}</p>
                    <p class="text-sm text-gray-500">Membantu Presiden dalam melaksanakan visi persatuan.</p>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Tier 3: Naib / Setiausaha / Bendahari -->
            @if($tier3->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                @foreach($tier3 as $person)
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-md hover:shadow-lg transition-shadow text-center group">
                    <div class="relative w-24 h-24 mx-auto mb-4">
                        <div class="absolute inset-0 bg-gray-100 rounded-full transform group-hover:scale-110 transition-transform duration-300"></div>
                        <img src="{{ $person->image ? asset('storage/org/' . $person->image) : 'https://placehold.co/200x200/9ca3af/ffffff?text=' . urlencode(strtoupper(substr($person->name, 0, 2))) }}" alt="{{ $person->name }}" class="relative z-10 w-24 h-24 object-cover rounded-full border-4 border-white shadow-sm">
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $person->name }}</h4>
                    <p class="text-pjpm-600 font-medium text-sm">{{ $person->position }}</p>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Tier 4: AJK -->
            @if($tier4->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 mb-12 max-w-5xl mx-auto">
                @foreach($tier4 as $person)
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-md hover:shadow-lg transition-shadow text-center group">
                    <div class="relative w-24 h-24 mx-auto mb-4">
                        <div class="absolute inset-0 bg-gray-100 rounded-full transform group-hover:scale-110 transition-transform duration-300"></div>
                        <img src="{{ $person->image ? asset('storage/org/' . $person->image) : 'https://placehold.co/200x200/9ca3af/ffffff?text=' . urlencode(strtoupper(substr($person->name, 0, 2))) }}" alt="{{ $person->name }}" class="relative z-10 w-24 h-24 object-cover rounded-full border-4 border-white shadow-sm">
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $person->name }}</h4>
                    <p class="text-pjpm-600 font-medium text-sm">{{ $person->position }}</p>
                </div>
                @endforeach
            </div>
            @endif

            <!-- Tier 5: Pemeriksa Kira-Kira -->
            @if($tier5->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 max-w-3xl mx-auto">
                @foreach($tier5 as $person)
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-md hover:shadow-lg transition-shadow text-center group">
                    <div class="relative w-24 h-24 mx-auto mb-4">
                        <div class="absolute inset-0 bg-gray-100 rounded-full transform group-hover:scale-110 transition-transform duration-300"></div>
                        <img src="{{ $person->image ? asset('storage/org/' . $person->image) : 'https://placehold.co/200x200/9ca3af/ffffff?text=' . urlencode(strtoupper(substr($person->name, 0, 2))) }}" alt="{{ $person->name }}" class="relative z-10 w-24 h-24 object-cover rounded-full border-4 border-white shadow-sm">
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $person->name }}</h4>
                    <p class="text-pjpm-600 font-medium text-sm">{{ $person->position }}</p>
                </div>
                @endforeach
            </div>
            @endif

        </div>
    </div>
</div>
@endsection