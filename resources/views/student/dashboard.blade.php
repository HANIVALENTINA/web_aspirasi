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
        
        .animate-slideUp {
            animation: slideUp 0.6s ease-out forwards;
        }
        
        .animate-fadeIn {
            animation: fadeIn 0.8s ease-out forwards;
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
    </style>

    <div class="min-h-screen p-4 md:p-6 lg:p-8" style="background-color: #E4C7FF;">
        
        {{-- Stats Cards - Like Image 2 --}}
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4 mb-8 animate-slideUp">
            {{-- Total Complaint --}}
            <div class="bg-white rounded-3xl p-6 shadow-lg">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-purple-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"/>
                            <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-4xl font-black text-gray-900 mb-2">{{ $totalComplaint ?? 0 }}</h3>
                <p class="text-base font-semibold text-gray-700">Total Komplain</p>
                <p class="text-sm text-gray-400 mt-1">Semua komplain masuk</p>
            </div>

            {{-- Pending --}}
            <div class="bg-white rounded-3xl p-6 shadow-lg">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-4xl font-black text-gray-900 mb-2">{{ $pendingCount ?? 0 }}</h3>
                <p class="text-base font-semibold text-gray-700">Menunggu</p>
                <p class="text-sm text-gray-400 mt-1">Belum diproses</p>
            </div>

            {{-- In Progress --}}
            <div class="bg-white rounded-3xl p-6 shadow-lg">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-orange-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-4xl font-black text-gray-900 mb-2">{{ $inProgressCount ?? 0 }}</h3>
                <p class="text-base font-semibold text-gray-700">Sedang Diproses</p>
                <p class="text-sm text-gray-400 mt-1">Dalam penanganan</p>
            </div>

            {{-- Done --}}
            <div class="bg-white rounded-3xl p-6 shadow-lg relative">
                <div class="absolute top-6 right-6">
                    <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>
                </div>
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
                <h3 class="text-4xl font-black text-gray-900 mb-2">{{ $doneCount ?? 0 }}</h3>
                <p class="text-base font-semibold text-gray-700">Selesai</p>
                <p class="text-sm text-gray-400 mt-1">Telah diselesaikan</p>
            </div>
        </div>

        {{-- Complaint Terbaru Section --}}
        <div class="bg-white/30 backdrop-blur-md rounded-3xl p-8 shadow-lg animate-fadeIn" style="animation-delay: 0.2s;">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-3xl font-bold text-white mb-1">Riwayat Komplain Terbaru</h2>
                    <p class="text-sm text-white/80">5 komplain terakhir yang kamu kirim</p>
                </div>
                <a href="{{ route('student.complaints.index') }}" class="text-sm font-bold hover:underline transition-all flex items-center gap-1 text-white">
                    Lihat Semua
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="space-y-5">
                @forelse ($complaintsTerbaru as $item)
                    <a href="{{ route('student.complaints.show', $item) }}" class="block">
                        <div class="bg-white/60 backdrop-blur-sm rounded-2xl p-6 hover:bg-white/80 transition-all duration-300 border border-white/40">
                            <div class="flex items-start justify-between gap-4 mb-4">
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-800 text-lg mb-2">
                                        {{ $item->category?->name ?? 'Tanpa Kategori' }}
                                    </h3>
                                    <p class="text-sm text-gray-600 flex items-start gap-2">
                                        <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>{{ $item->location }}</span>
                                    </p>
                                </div>
                                
                                {{-- Status Badge --}}
                                @php $status = $item->aspiration?->status; @endphp
                                @if ($status === 1)
                                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700 whitespace-nowrap">
                                        Menunggu
                                    </span>
                                @elseif ($status === 2)
                                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-blue-100 text-blue-700 whitespace-nowrap">
                                        Sedang Diproses
                                    </span>
                                @elseif ($status === 3)
                                    <span class="px-4 py-2 rounded-full text-xs font-bold bg-green-100 text-green-700 whitespace-nowrap">
                                        Selesai
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-4 pt-3 border-t border-gray-200">
                                <span class="text-xs text-gray-500 flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $item->created_at->locale('id')->diffForHumans() }}
                                </span>

                                @if ($status === 1)
                                    <div class="flex gap-2">

    {{-- EDIT --}}
    <a href="{{ route('student.complaints.edit', $item) }}"
        onclick="event.preventDefault(); event.stopPropagation(); window.location.href='{{ route('student.complaints.edit', $item) }}';"
        class="group relative p-2.5 rounded-xl
               bg-purple-50 text-purple-600
               hover:bg-purple-100 transition-all duration-200
               border border-purple-200/60
               shadow-sm hover:shadow"
        title="Ubah Complaint">
        <svg xmlns="http://www.w3.org/2000/svg"
            class="h-4 w-4 transition-transform group-hover:scale-110"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
        </svg>
    </a>

    {{-- DELETE --}}
    <form action="{{ route('student.complaints.destroy', $item) }}"
        method="POST"
        onclick="event.stopPropagation();"
        onsubmit="event.preventDefault(); if(confirm('Yakin ingin menghapus komplain ini?')) { this.submit(); }">
        @csrf
        @method('DELETE')

        <button type="submit"
            class="group relative p-2.5 rounded-xl
                   bg-rose-50 text-rose-600
                   hover:bg-rose-100 transition-all duration-200
                   border border-rose-200/60
                   shadow-sm hover:shadow"
            title="Hapus Complaint">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4 transition-transform group-hover:scale-110"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </button>
    </form>

</div>

                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-20">
                        <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-white/50 flex items-center justify-center">
                            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <p class="text-white font-bold text-xl mb-2">Belum Ada Komplain</p>
                        <p class="text-white/80 text-sm mb-8">Kamu belum pernah mengirim komplain apapun</p>
                        <a href="{{ route('student.complaints.create') }}" 
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-white text-purple-600 font-bold text-sm shadow-lg hover:shadow-xl transition-all hover:scale-105">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Buat Komplain Pertama
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>