@php
    use Illuminate\Support\Str;
@endphp

<x-layouts.app :title="__('Dashboard')">
    {{-- Import Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        
        body {
            background-color: #E4C7FF !important;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        
        .animate-slideUp {
            animation: slideUp 0.6s ease-out forwards;
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.8s ease-out forwards;
        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }
        
        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            background-size: 1000px 100%;
            animation: shimmer 2s infinite;
        }
        
        .gradient-soft-purple {
            background: linear-gradient(135deg, #F3E5FF 0%, #E4C7FF 100%);
        }
        
        .gradient-soft-blue {
            background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 100%);
        }
        
        .gradient-soft-green {
            background: linear-gradient(135deg, #DCFCE7 0%, #BBF7D0 100%);
        }
        
        .gradient-soft-orange {
            background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
        }
        
        .bg-transparent-white {
            background-color: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }
        
        .bg-transparent-white-strong {
            background-color: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(15px);
        }
    </style>

    <div class="min-h-screen p-4 md:p-6 lg:p-8" style="background-color: #E4C7FF;">
        
        {{-- Header Section --}}
        <div class="mb-8 animate-slideUp">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-4xl font-bold text-white mb-2">
                        Selamat Datang, {{ Auth::user()->name }} 
                    </h1>
                    <p class="text-white text-base">Berikut adalah ringkasan sistem aspirasi siswa</p>
                </div>
                <a href="{{ route('admin.aspirations.index') }}" class="px-6 py-3 rounded-2xl bg-white text-purple-600 font-bold text-sm shadow-lg hover:shadow-xl transition-all hover:scale-105">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Kelola Aspirasi
                    </span>
                </a>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4 mb-8">
            {{-- Total Aspirasi --}}
            <div class="bg-white rounded-3xl p-6 card-hover cursor-pointer relative overflow-hidden animate-slideUp shadow-xl" style="animation-delay: 0.1s;">
                <div class="shimmer absolute inset-0 opacity-20"></div>
                <div class="relative z-10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 gradient-soft-purple rounded-2xl">
                            <svg class="w-7 h-7 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"/>
                                <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"/>
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-4xl font-black text-gray-800 mb-1">{{ $totalAspirasi ?? 0 }}</h3>
                    <p class="text-sm text-gray-600 font-semibold">Total Aspirasi</p>
                    <p class="text-xs text-gray-400 mt-1">Semua aspirasi masuk</p>
                </div>
            </div>

            {{-- Sedang Diproses --}}
            <div class="bg-white rounded-3xl p-6 card-hover cursor-pointer relative overflow-hidden animate-slideUp shadow-xl" style="animation-delay: 0.2s;">
                <div class="shimmer absolute inset-0 opacity-20"></div>
                <div class="relative z-10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 gradient-soft-blue rounded-2xl">
                            <svg class="w-7 h-7 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        @if(($totalAspirasi ?? 0) > 0)
                        <div class="px-3 py-1.5 bg-blue-50 rounded-full">
                            <span class="text-sm font-bold text-blue-600">{{ number_format((($diproses ?? 0) / $totalAspirasi) * 100, 1) }}%</span>
                        </div>
                        @endif
                    </div>
                    <h3 class="text-4xl font-black text-gray-800 mb-1">{{ $diproses ?? 0 }}</h3>
                    <p class="text-sm text-gray-600 font-semibold">Sedang Diproses</p>
                    <p class="text-xs text-gray-400 mt-1">Dalam penanganan</p>
                </div>
            </div>

            {{-- Selesai --}}
            <div class="bg-white rounded-3xl p-6 card-hover cursor-pointer relative overflow-hidden animate-slideUp shadow-xl" style="animation-delay: 0.3s;">
                <div class="shimmer absolute inset-0 opacity-20"></div>
                <div class="relative z-10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 gradient-soft-green rounded-2xl">
                            <svg class="w-7 h-7 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        @if(($totalAspirasi ?? 0) > 0)
                        <div class="px-3 py-1.5 bg-green-50 rounded-full">
                            <span class="text-sm font-bold text-green-600">{{ number_format((($selesai ?? 0) / $totalAspirasi) * 100, 1) }}%</span>
                        </div>
                        @endif
                    </div>
                    <h3 class="text-4xl font-black text-gray-800 mb-1">{{ $selesai ?? 0 }}</h3>
                    <p class="text-sm text-gray-600 font-semibold">Selesai Ditangani</p>
                    <p class="text-xs text-gray-400 mt-1">Telah diselesaikan</p>
                </div>
            </div>

            {{-- Pengguna Aktif --}}
            <div class="bg-white rounded-3xl p-6 card-hover cursor-pointer relative overflow-hidden animate-slideUp shadow-xl" style="animation-delay: 0.4s;">
                <div class="shimmer absolute inset-0 opacity-20"></div>
                <div class="relative z-10">
                    <div class="flex items-start justify-between mb-4">
                        <div class="p-3 gradient-soft-orange rounded-2xl">
                            <svg class="w-7 h-7 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                            </svg>
                        </div>
                        <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                    </div>
                    <h3 class="text-4xl font-black text-gray-800 mb-1">{{ $penggunaAktif ?? 0 }}</h3>
                    <p class="text-sm text-gray-600 font-semibold">Pengguna Aktif</p>
                    <p class="text-xs text-gray-400 mt-1">Total pengguna sistem</p>
                </div>
            </div>
        </div>

        {{-- Main Content Grid - Balanced 2 Columns --}}
        <div class="grid gap-6 lg:grid-cols-2">
            
            {{-- Left: Aspirasi Terbaru - Transparent Background --}}
            <div class="bg-transparent-white rounded-3xl p-8 shadow-xl animate-fadeIn border border-white/30"
     style="animation-delay: 0.5s;">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white mb-1">Aspirasi Terbaru</h2>
            <p class="text-sm text-white/80">5 aspirasi terakhir masuk</p>
        </div>

        <a href="{{ route('admin.aspirations.index') }}"
           class="text-sm font-bold hover:underline flex items-center gap-1 text-white">
            Semua
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    {{-- LIST --}}
    <div class="space-y-3">

        @forelse ($aspirasiTerbaru ?? [] as $item)
            @php
                $complaint = $item->complaint;
                $student   = $complaint->student ?? null;
                $user      = $student->user ?? null;
                $name      = $user->name ?? 'Siswa';
                $category  = $complaint->category?->name ?? '-';
                $location  = $complaint->location ?? '-';
                $status    = $item->status ?? 1;
            @endphp

            <a href="{{ route('admin.aspirations.show', $item) }}"
               class="flex items-start gap-4 p-4 rounded-2xl
                      bg-white/40 hover:bg-white/60
                      backdrop-blur-sm border border-white/30
                      transition-all duration-300">

                {{-- ICON STATUS --}}
                <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm
                    @if($status === 3) gradient-soft-green
                    @elseif($status === 2) gradient-soft-blue
                    @else gradient-soft-orange
                    @endif">

                    <svg class="w-6 h-6
                        @if($status === 3) text-green-700
                        @elseif($status === 2) text-blue-700
                        @else text-orange-700
                        @endif"
                        fill="currentColor" viewBox="0 0 20 20">

                        @if($status === 3)
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293
                                     a1 1 0 00-1.414-1.414L9
                                     10.586 7.707 9.293a1 1 0
                                     00-1.414 1.414l2 2a1 1
                                     0 001.414 0l4-4z"
                                  clip-rule="evenodd"/>
                        @elseif($status === 2)
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8
                                     0 000 16zm1-12a1 1 0
                                     10-2 0v4a1 1 0 00.293
                                     .707l2.828 2.829a1 1 0
                                     101.415-1.415L11 9.586V6z"
                                  clip-rule="evenodd"/>
                        @else
                            <path fill-rule="evenodd"
                                  d="M18 10a8 8 0 11-16 0
                                     8 8 0 0116 0zm-7 4a1
                                     1 0 11-2 0 1 1 0 012 0zm-1-9a1
                                     1 0 00-1 1v4a1 1 0 102 0V6a1
                                     1 0 00-1-1z"
                                  clip-rule="evenodd"/>
                        @endif
                    </svg>
                </div>

                {{-- CONTENT --}}
                <div class="flex-1 min-w-0">
                    <h3 class="font-bold text-gray-800 text-base mb-1">
                        {{ $name }}
                    </h3>

                    <p class="text-sm text-gray-700 mb-2">
                        {{ $category }} • {{ $location }}
                    </p>

                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="text-xs px-2.5 py-1 rounded-full font-bold
                            @if($status === 3) bg-green-100 text-green-700
                            @elseif($status === 2) bg-blue-100 text-blue-700
                            @else bg-orange-100 text-orange-700
                            @endif">

                            @if($status === 3)
                                Selesai
                            @elseif($status === 2)
                                Proses
                            @else
                                Pending
                            @endif
                        </span>

                        <span class="text-xs text-gray-600">
                            {{ $item->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>

            </a>
        @empty
            <div class="text-center py-12">
                <div class="w-20 h-20 mx-auto mb-4 rounded-full bg-white/50
                            flex items-center justify-center">
                    <svg class="w-10 h-10 text-white" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M20 13V6a2 2 0 00-2-2H6
                                 a2 2 0 00-2 2v7m16 0v5
                                 a2 2 0 01-2 2H6a2 2
                                 0 01-2-2v-5"/>
                    </svg>
                </div>
                <p class="text-white font-medium">Belum ada aspirasi</p>
            </div>
        @endforelse

    </div>
</div>


            {{-- Right Column: Statistics & Quick Menu --}}
            <div class="space-y-6">
                
                {{-- Statistics Chart - Diagram Donut --}}
                <div class="bg-white rounded-3xl p-8 shadow-xl animate-fadeIn" style="animation-delay: 0.6s;">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 mb-1">Statistik Status</h2>
                        <p class="text-sm text-gray-500">Distribusi status aspirasi</p>
                    </div>
                    
                    @php
                        $total = ($totalAspirasi ?? 0);
                        $menunggu = $total - (($diproses ?? 0) + ($selesai ?? 0));
                        $menungguPct = $total > 0 ? ($menunggu / $total) * 100 : 0;
                        $diprosesPct = $total > 0 ? (($diproses ?? 0) / $total) * 100 : 0;
                        $selesaiPct = $total > 0 ? (($selesai ?? 0) / $total) * 100 : 0;
                    @endphp
                    
                    {{-- Circular Diagram --}}
                    <div class="flex items-center justify-center mb-8">
                        <div class="relative w-64 h-64">
                            <svg class="transform -rotate-90" viewBox="0 0 200 200">
                                {{-- Background circle --}}
                                <circle cx="100" cy="100" r="80" fill="none" stroke="#f3f4f6" stroke-width="30"/>
                                
                                {{-- Selesai (Green) - Start at 0 --}}
                                <circle cx="100" cy="100" r="80" fill="none" stroke="#86EFAC" stroke-width="30"
                                    stroke-dasharray="{{ $selesaiPct * 5.03 }} 502.4"
                                    stroke-dashoffset="0"
                                    class="transition-all duration-1000"/>
                                
                                {{-- Diproses (Blue) - Start after Selesai --}}
                                <circle cx="100" cy="100" r="80" fill="none" stroke="#93C5FD" stroke-width="30"
                                    stroke-dasharray="{{ $diprosesPct * 5.03 }} 502.4"
                                    stroke-dashoffset="-{{ $selesaiPct * 5.03 }}"
                                    class="transition-all duration-1000"/>
                                
                                {{-- Menunggu (Orange) - Start after Diproses --}}
                                <circle cx="100" cy="100" r="80" fill="none" stroke="#FDE68A" stroke-width="30"
                                    stroke-dasharray="{{ $menungguPct * 5.03 }} 502.4"
                                    stroke-dashoffset="-{{ ($selesaiPct + $diprosesPct) * 5.03 }}"
                                    class="transition-all duration-1000"/>
                            </svg>
                            
                            {{-- Center Text --}}
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <p class="text-4xl font-black text-gray-800">{{ $total }}</p>
                                <p class="text-sm text-gray-500 font-semibold">Total</p>
                            </div>
                        </div>
                    </div>

                    {{-- Legend --}}
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <div class="w-3 h-3 rounded-full" style="background-color: #FDE68A;"></div>
                                <span class="text-xs font-semibold text-gray-600">Menunggu</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-800">{{ $menunggu }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($menungguPct, 1) }}%</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <div class="w-3 h-3 rounded-full" style="background-color: #93C5FD;"></div>
                                <span class="text-xs font-semibold text-gray-600">Diproses</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-800">{{ $diproses ?? 0 }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($diprosesPct, 1) }}%</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <div class="w-3 h-3 rounded-full" style="background-color: #86EFAC;"></div>
                                <span class="text-xs font-semibold text-gray-600">Selesai</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-800">{{ $selesai ?? 0 }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($selesaiPct, 1) }}%</p>
                        </div>
                    </div>
                </div>

                {{-- Quick Menu --}}
                <div class="bg-white rounded-3xl p-8 shadow-xl animate-fadeIn" style="animation-delay: 0.7s;">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Menu Cepat</h2>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('admin.categories.index') }}" class="flex flex-col items-center justify-center p-6 rounded-2xl transition-all hover:bg-purple-50 cursor-pointer group border border-gray-100 hover:border-purple-200">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-md gradient-soft-purple group-hover:scale-110 transition-transform mb-3">
                                <svg class="w-7 h-7 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/>
                                </svg>
                            </div>
                            <p class="font-bold text-gray-800 text-sm">Kategori</p>
                        </a>

                        <a href="{{ route('admin.students.index') }}" class="flex flex-col items-center justify-center p-6 rounded-2xl transition-all hover:bg-blue-50 cursor-pointer group border border-gray-100 hover:border-blue-200">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-md gradient-soft-blue group-hover:scale-110 transition-transform mb-3">
                                <svg class="w-7 h-7 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                </svg>
                            </div>
                            <p class="font-bold text-gray-800 text-sm">Siswa</p>
                        </a>

                        <a href="{{ route('admin.classrooms.index') }}" class="flex flex-col items-center justify-center p-6 rounded-2xl transition-all hover:bg-green-50 cursor-pointer group border border-gray-100 hover:border-green-200">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-md gradient-soft-green group-hover:scale-110 transition-transform mb-3">
                                <svg class="w-7 h-7 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"/>
                                </svg>
                            </div>
                            <p class="font-bold text-gray-800 text-sm">Kelas</p>
                        </a>

                        <a href="{{ route('admin.aspirations.index') }}" class="flex flex-col items-center justify-center p-6 rounded-2xl transition-all hover:bg-orange-50 cursor-pointer group border border-gray-100 hover:border-orange-200">
                            <div class="w-14 h-14 rounded-2xl flex items-center justify-center shadow-md gradient-soft-orange group-hover:scale-110 transition-transform mb-3">
                                <svg class="w-7 h-7 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <p class="font-bold text-gray-800 text-sm text-center">Semua Aspirasi</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>