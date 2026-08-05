@extends('layouts.app')

@section('title', 'Sejarah - PJPM')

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
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white tracking-tight">Sejarah Profession</h1>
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
                        <span class="ml-1 md:ml-2 text-pjpm-600 font-semibold">Sejarah</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</div>

<!-- Main Content -->
<div class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Intro Text -->
        <div class="mb-16 text-center max-w-3xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-900 mb-6 uppercase">Sejarah Profesion Juruterapi Pergigian</h2>
            <div class="w-24 h-1.5 bg-pjpm-500 rounded-full mx-auto mb-8"></div>
            <p class="text-lg text-gray-700 leading-relaxed bg-pjpm-50 p-6 rounded-2xl border border-pjpm-100 shadow-sm text-left">
                Juruterapi Pergigian adalah personel 'front-line' pergigian yang memainkan peranan penting dalam perkhidmatan kesihatan pergigian kepada kumpulan sasar umur 18 tahun ke bawah. Kumpulan Juruterapi Pergigian adalah satu-satunya kumpulan 'operating auxiliary' yang menjalankan rawatan kesihatan pergigian asas kepada murid sekolah sekolah, tadika, pra-sekolah dan toddler di bawah pengawasan Pegawai Pergigian. Juruterapi Pergigian juga melaksanakan aktiviti pendidikan dan promosi kesihatan pergigian.
            </p>
        </div>

        <!-- Timeline Section -->
        <div class="relative">
            <!-- Vertical Line -->
            <div class="absolute left-4 md:left-1/2 top-0 bottom-0 w-1 bg-gradient-to-b from-pjpm-200 via-pjpm-400 to-pjpm-200 transform md:-translate-x-1/2 rounded-full hidden sm:block"></div>

            <div class="space-y-12">
                
                <!-- 1948 -->
                <div class="relative flex flex-col sm:flex-row items-center group">
                    <div class="flex sm:w-1/2 justify-start sm:justify-end sm:pr-8 mb-4 sm:mb-0 w-full z-10 pl-12 sm:pl-0">
                        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 w-full hover:shadow-xl transition-shadow group-hover:-translate-y-1 duration-300 relative">
                            <!-- Mobile line connector -->
                            <div class="absolute left-[-2rem] top-8 w-8 h-1 bg-pjpm-300 sm:hidden"></div>
                            
                            <span class="inline-block px-3 py-1 bg-pjpm-100 text-pjpm-700 font-bold rounded-full text-sm mb-3">Diwujudkan</span>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Skim Perkhidmatan Juruterapi Pergigian Diwujudkan</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                Skim perkhidmatan ini diwujudkan untuk mengatasi kekurangan doktor pergigian yang kritikal pada ketika itu. Skim ini pada mulanya bertaraf sijil dengan kumpulan seramai 5 orang yang diambil dari Jururawat Kesihatan Umum. Juruterapi Pergigian menjalani latihan selama 3 tahun di Institut Latihan Kementerian Kesihatan Malaysia (Pergigian) Georgetown & Pusat Pergigian Kanak-Kanak dimana sebelum ini dikenali sebagai Sekolah Latihan Pergigian Malaysia.
                            </p>
                        </div>
                    </div>
                    <!-- Timeline Dot -->
                    <div class="absolute left-0 sm:left-1/2 transform sm:-translate-x-1/2 w-8 h-8 rounded-full bg-pjpm-600 border-4 border-white shadow-md flex items-center justify-center z-20 group-hover:scale-125 transition-transform duration-300">
                        <div class="w-2 h-2 bg-white rounded-full"></div>
                    </div>
                    <!-- Year Text -->
                    <div class="flex sm:w-1/2 justify-start sm:pl-8 w-full z-10 hidden sm:flex">
                        <h2 class="text-4xl font-black text-pjpm-200 group-hover:text-pjpm-600 transition-colors duration-300">1948</h2>
                    </div>
                    <!-- Mobile Year Text (Absolute positioning relative to parent) -->
                    <div class="absolute left-10 top-0 sm:hidden z-10 bg-white px-2">
                        <h2 class="text-2xl font-black text-pjpm-600">1948</h2>
                    </div>
                    <!-- Mobile vertical line piece -->
                    <div class="absolute left-3.5 top-8 bottom-[-3rem] w-1 bg-pjpm-200 sm:hidden z-0"></div>
                </div>

                <!-- 1975 -->
                <div class="relative flex flex-col sm:flex-row items-center group">
                    <div class="flex sm:w-1/2 justify-start sm:pr-8 w-full z-10 hidden sm:flex">
                        <h2 class="text-4xl font-black text-pjpm-200 group-hover:text-pjpm-600 transition-colors duration-300 text-right w-full">1975</h2>
                    </div>
                    <div class="absolute left-0 sm:left-1/2 transform sm:-translate-x-1/2 w-8 h-8 rounded-full bg-pjpm-600 border-4 border-white shadow-md flex items-center justify-center z-20 group-hover:scale-125 transition-transform duration-300 mt-8 sm:mt-0">
                        <div class="w-2 h-2 bg-white rounded-full"></div>
                    </div>
                    <div class="flex sm:w-1/2 justify-start sm:pl-8 mb-4 sm:mb-0 w-full z-10 pl-12 sm:pl-0 mt-8 sm:mt-0">
                        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 w-full hover:shadow-xl transition-shadow group-hover:-translate-y-1 duration-300 relative">
                             <!-- Mobile line connector -->
                             <div class="absolute left-[-2rem] top-8 w-8 h-1 bg-pjpm-300 sm:hidden"></div>
                            
                            <span class="inline-block px-3 py-1 bg-indigo-100 text-indigo-700 font-bold rounded-full text-sm mb-3">Evolusi</span>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Had Umur Pesakit Dinaikkan</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                Had umur pesakit ditingkatkan ke 17 tahun pada tahun ini. Latihan Juruterapi Pergigian telah dipertingkatkan untuk merangkumi kompetensi pengendalian tampalan gigi hadapan dengan tampalan sewarna pada tahun yang sama.
                            </p>
                        </div>
                    </div>
                     <!-- Mobile Year Text -->
                     <div class="absolute left-10 top-8 sm:hidden z-10 bg-white px-2">
                        <h2 class="text-2xl font-black text-pjpm-600">1975</h2>
                    </div>
                    <!-- Mobile vertical line piece -->
                    <div class="absolute left-3.5 top-8 bottom-[-3rem] w-1 bg-pjpm-200 sm:hidden z-0"></div>
                </div>

                <!-- 1996 -->
                <div class="relative flex flex-col sm:flex-row items-center group">
                    <div class="flex sm:w-1/2 justify-start sm:justify-end sm:pr-8 mb-4 sm:mb-0 w-full z-10 pl-12 sm:pl-0 mt-8 sm:mt-0">
                        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 w-full hover:shadow-xl transition-shadow group-hover:-translate-y-1 duration-300 relative">
                             <!-- Mobile line connector -->
                             <div class="absolute left-[-2rem] top-8 w-8 h-1 bg-pjpm-300 sm:hidden"></div>
                             
                            <span class="inline-block px-3 py-1 bg-green-100 text-green-700 font-bold rounded-full text-sm mb-3">Naik Taraf</span>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Status Sijil Dinaik Taraf</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                Sijil Kejururawatan Pergigian telah dinaik taraf ke status Diploma Kejururawatan Pergigian.
                            </p>
                        </div>
                    </div>
                    <div class="absolute left-0 sm:left-1/2 transform sm:-translate-x-1/2 w-8 h-8 rounded-full bg-pjpm-600 border-4 border-white shadow-md flex items-center justify-center z-20 group-hover:scale-125 transition-transform duration-300 mt-8 sm:mt-0">
                        <div class="w-2 h-2 bg-white rounded-full"></div>
                    </div>
                    <div class="flex sm:w-1/2 justify-start sm:pl-8 w-full z-10 hidden sm:flex">
                        <h2 class="text-4xl font-black text-pjpm-200 group-hover:text-pjpm-600 transition-colors duration-300">1996</h2>
                    </div>
                    <!-- Mobile Year Text -->
                    <div class="absolute left-10 top-8 sm:hidden z-10 bg-white px-2">
                        <h2 class="text-2xl font-black text-pjpm-600">1996</h2>
                    </div>
                     <!-- Mobile vertical line piece -->
                     <div class="absolute left-3.5 top-8 bottom-[-3rem] w-1 bg-pjpm-200 sm:hidden z-0"></div>
                </div>

                <!-- 1998 -->
                <div class="relative flex flex-col sm:flex-row items-center group">
                    <div class="flex sm:w-1/2 justify-start sm:pr-8 w-full z-10 hidden sm:flex">
                        <h2 class="text-4xl font-black text-pjpm-200 group-hover:text-pjpm-600 transition-colors duration-300 text-right w-full">1998</h2>
                    </div>
                    <div class="absolute left-0 sm:left-1/2 transform sm:-translate-x-1/2 w-8 h-8 rounded-full bg-pjpm-600 border-4 border-white shadow-md flex items-center justify-center z-20 group-hover:scale-125 transition-transform duration-300 mt-8 sm:mt-0">
                        <div class="w-2 h-2 bg-white rounded-full"></div>
                    </div>
                    <div class="flex sm:w-1/2 justify-start sm:pl-8 mb-4 sm:mb-0 w-full z-10 pl-12 sm:pl-0 mt-8 sm:mt-0">
                        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 w-full hover:shadow-xl transition-shadow group-hover:-translate-y-1 duration-300 relative">
                             <!-- Mobile line connector -->
                             <div class="absolute left-[-2rem] top-8 w-8 h-1 bg-pjpm-300 sm:hidden"></div>
                             
                            <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 font-bold rounded-full text-sm mb-3">Latihan</span>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Latihan Pos Basik Diperkenalkan</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                Latihan pos basik untuk Juruterapi Pergigian telah diperkenalkan dengan empat (4) disiplin kepakaran pergigian dimana Juruterapi Pergigian memainkan peranan sokongan dalam membantu mengurangkan beban kerja pakar pergigian.
                            </p>
                        </div>
                    </div>
                     <!-- Mobile Year Text -->
                     <div class="absolute left-10 top-8 sm:hidden z-10 bg-white px-2">
                        <h2 class="text-2xl font-black text-pjpm-600">1998</h2>
                    </div>
                    <!-- Mobile vertical line piece -->
                    <div class="absolute left-3.5 top-8 bottom-[-3rem] w-1 bg-pjpm-200 sm:hidden z-0"></div>
                </div>

                <!-- 2002 -->
                <div class="relative flex flex-col sm:flex-row items-center group">
                    <div class="flex sm:w-1/2 justify-start sm:justify-end sm:pr-8 mb-4 sm:mb-0 w-full z-10 pl-12 sm:pl-0 mt-8 sm:mt-0">
                        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 w-full hover:shadow-xl transition-shadow group-hover:-translate-y-1 duration-300 relative">
                             <!-- Mobile line connector -->
                             <div class="absolute left-[-2rem] top-8 w-8 h-1 bg-pjpm-300 sm:hidden"></div>
                             
                            <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 font-bold rounded-full text-sm mb-3">Latihan</span>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Latihan Dilanjutkan</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                Latihan Juruterapi Pergigian telah dilanjutkan kepada penggunaan Hanpis Berkelajuan Tinggi untuk mempertingkatkan produktiviti kerja di samping mengesyorkan keselesaan pesakit semasa rawatan.
                            </p>
                        </div>
                    </div>
                    <div class="absolute left-0 sm:left-1/2 transform sm:-translate-x-1/2 w-8 h-8 rounded-full bg-pjpm-600 border-4 border-white shadow-md flex items-center justify-center z-20 group-hover:scale-125 transition-transform duration-300 mt-8 sm:mt-0">
                        <div class="w-2 h-2 bg-white rounded-full"></div>
                    </div>
                    <div class="flex sm:w-1/2 justify-start sm:pl-8 w-full z-10 hidden sm:flex">
                        <h2 class="text-4xl font-black text-pjpm-200 group-hover:text-pjpm-600 transition-colors duration-300">2002</h2>
                    </div>
                     <!-- Mobile Year Text -->
                     <div class="absolute left-10 top-8 sm:hidden z-10 bg-white px-2">
                        <h2 class="text-2xl font-black text-pjpm-600">2002</h2>
                    </div>
                     <!-- Mobile vertical line piece -->
                     <div class="absolute left-3.5 top-8 bottom-[-3rem] w-1 bg-pjpm-200 sm:hidden z-0"></div>
                </div>

                <!-- 1 Julai 2016 -->
                <div class="relative flex flex-col sm:flex-row items-center group">
                    <div class="flex sm:w-1/2 justify-start sm:pr-8 w-full z-10 hidden sm:flex">
                        <h2 class="text-3xl lg:text-4xl font-black text-pjpm-200 group-hover:text-pjpm-600 transition-colors duration-300 text-right w-full">1 Jul 2016</h2>
                    </div>
                    <div class="absolute left-0 sm:left-1/2 transform sm:-translate-x-1/2 w-8 h-8 rounded-full bg-pjpm-600 border-4 border-white shadow-md flex items-center justify-center z-20 group-hover:scale-125 transition-transform duration-300 mt-8 sm:mt-0">
                        <div class="w-2 h-2 bg-white rounded-full"></div>
                    </div>
                    <div class="flex sm:w-1/2 justify-start sm:pl-8 mb-4 sm:mb-0 w-full z-10 pl-12 sm:pl-0 mt-8 sm:mt-0">
                        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 w-full hover:shadow-xl transition-shadow group-hover:-translate-y-1 duration-300 relative">
                             <!-- Mobile line connector -->
                             <div class="absolute left-[-2rem] top-8 w-8 h-1 bg-pjpm-300 sm:hidden"></div>
                             
                            <span class="inline-block px-3 py-1 bg-purple-100 text-purple-700 font-bold rounded-full text-sm mb-3">JPA</span>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Penjenamaan Semula</h3>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                Penjenamaan semula gelaran jawatan dari Jururawat Pergigian kepada Juruterapi Pergigian yang diluluskan oleh Jabatan Perkhidmatan Awam.
                            </p>
                        </div>
                    </div>
                     <!-- Mobile Year Text -->
                     <div class="absolute left-10 top-8 sm:hidden z-10 bg-white px-2">
                        <h2 class="text-xl font-black text-pjpm-600">1 Jul 2016</h2>
                    </div>
                    <!-- Mobile vertical line piece -->
                    <div class="absolute left-3.5 top-8 bottom-[-3rem] w-1 bg-pjpm-200 sm:hidden z-0"></div>
                </div>

                <!-- 2018 -->
                <div class="relative flex flex-col sm:flex-row items-center group">
                    <div class="flex sm:w-1/2 justify-start sm:justify-end sm:pr-8 mb-4 sm:mb-0 w-full z-10 pl-12 sm:pl-0 mt-8 sm:mt-0">
                        <div class="bg-white p-6 rounded-2xl shadow-lg border-2 border-pjpm-200 w-full hover:shadow-xl transition-shadow group-hover:-translate-y-1 duration-300 relative overflow-hidden">
                            <!-- Decorative background icon -->
                            <div class="absolute -right-6 -bottom-6 text-pjpm-50 opacity-50 z-0 transform rotate-12">
                                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                            </div>
                             <!-- Mobile line connector -->
                             <div class="absolute left-[-2rem] top-8 w-8 h-1 bg-pjpm-300 sm:hidden"></div>
                             
                            <div class="relative z-10">
                                <span class="inline-block px-3 py-1 bg-red-100 text-red-700 font-bold rounded-full text-sm mb-3">Akta</span>
                                <h3 class="text-xl font-bold text-gray-900 mb-3">Akta Pergigian 2018</h3>
                                <p class="text-gray-700 text-sm leading-relaxed mb-4 font-medium">
                                    Juruterapi Pergigian mendapat pengiktirafan apabila Akta Pergigian 2018 diwartakan dengan peruntukan penubuhan Lembaga Juruterapi Pergigian Malaysia untuk pendaftaran juruterapi pergigian dan mengawal selia amalan pergigian dan bagi perkara-perkara berkaitan seperti:
                                </p>
                                <ul class="list-disc pl-5 text-gray-600 text-sm space-y-2">
                                    <li>Kelayakan untuk pendaftaran seperti dalam Jadual 2 dan Jadual 3.</li>
                                    <li>Menjalankan amalan di sektor swasta di bawah pengawasan langsung Dr Pergigian dengan skop tugas di bawah Jadual 5 (had umur <18 tahun bagi tatacara klinikal) dan Jadual 6.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="absolute left-0 sm:left-1/2 transform sm:-translate-x-1/2 w-10 h-10 rounded-full bg-pjpm-600 border-4 border-white shadow-lg flex items-center justify-center z-20 group-hover:scale-125 transition-transform duration-300 mt-8 sm:mt-0">
                        <div class="w-3 h-3 bg-white rounded-full"></div>
                    </div>
                    <div class="flex sm:w-1/2 justify-start sm:pl-8 w-full z-10 hidden sm:flex">
                        <h2 class="text-4xl font-black text-pjpm-600 transition-colors duration-300">2018</h2>
                    </div>
                     <!-- Mobile Year Text -->
                     <div class="absolute left-12 top-8 sm:hidden z-10 bg-white px-2">
                        <h2 class="text-2xl font-black text-pjpm-600">2018</h2>
                    </div>
                </div>

            </div>
        </div>

        <!-- Conclusion -->
        <div class="mt-20 p-8 bg-blue-50 rounded-2xl border border-blue-100 text-center relative overflow-hidden">
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, #1e3a8a 1px, transparent 0); background-size: 24px 24px;"></div>
            <div class="relative z-10">
                <svg class="w-12 h-12 text-pjpm-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <p class="text-xl md:text-2xl font-bold text-gray-900 mb-2">Pencapaian Semasa</p>
                <p class="text-lg text-pjpm-800 font-medium">Sehingga kini terdapat seramai <span class="text-2xl font-black text-pjpm-600">lebih dari 2800</span> orang Juruterapi Pergigian yang berdaftar di Malaysia.</p>
            </div>
        </div>

    </div>
</div>
@endsection