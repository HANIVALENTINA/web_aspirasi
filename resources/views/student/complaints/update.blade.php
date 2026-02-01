<x-layouts.app :title="__('Detail Complaint')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
        @include('partials.head')
        <x-alert />

        {{-- HEADER --}}
        <div class="relative overflow-hidden rounded-3xl p-8 border border-purple-200/30" style="background-color: #ce9cfd;">
            <div class="relative z-10 flex items-center justify-between w-full">
                <div class="space-y-2">
                    <h1 class="text-3xl font-bold text-white tracking-tight">Detail Complaint</h1>
                    <p class="text-white/90 text-sm font-medium">Informasi lengkap dari laporan kamu</p>
                </div>
                <a href="{{ route('student.complaints.index') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-white/90 hover:bg-white transition-all duration-200 text-purple-700 border border-white/50 shadow-sm hover:shadow">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <form action="{{ route('student.complaints.update', $complaint) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @php
                $status = $complaint->aspiration?->status;
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- LEFT COLUMN - DETAIL INFORMASI --}}
                <div class="lg:col-span-2">
                    <div class="rounded-3xl border border-purple-100/50 bg-white p-8 shadow-sm">

                        {{-- HEADER WITH STATUS --}}
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-purple-50">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <h2 class="text-lg font-bold text-neutral-800">Detail Informasi</h2>
                            </div>

                            {{-- STATUS BADGE --}}
                            @if($status === 1)
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/50">
                                    <span class="w-2 h-2 bg-amber-400 rounded-full"></span>
                                    Menunggu
                                </span>
                            @elseif($status === 2)
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/50">
                                    <span class="w-2 h-2 bg-blue-400 rounded-full"></span>
                                    Diproses
                                </span>
                            @elseif($status === 3)
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/50">
                                    <span class="w-2 h-2 bg-emerald-400 rounded-full"></span>
                                    Selesai
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold bg-neutral-50 text-neutral-500 border border-neutral-200/50">
                                    <span class="w-2 h-2 bg-neutral-300 rounded-full"></span>
                                    -
                                </span>
                            @endif
                        </div>

                        <div class="space-y-6">

                            {{-- KATEGORI --}}
                            <div class="space-y-2">
                                <label class="text-xs font-semibold text-purple-400 uppercase tracking-wide">
                                    Kategori 
                                    @if($status === 1)@endif
                                </label>

                                @if($status === 1)
                                    <select name="category_id" required
                                        class="w-full px-4 py-3 rounded-xl border border-grey-100 to-br from-grey-50 to-pink-50 focus:border-grey-300 focus:ring-2 focus:ring-purple-200 transition-all outline-none text-sm font-semibold text-neutral-800">
                                        <option value="">Pilih Kategori</option>
                                        @foreach($category ?? [] as $cat)
                                            <option value="{{ $cat->id }}" {{ old('category_id', $complaint->category_id) == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <p class="text-xs text-red-600 mt-1 flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                @else
                                    <p class="text-base font-semibold text-neutral-800">
                                        {{ $complaint->category?->name ?? '-' }}
                                    </p>
                                @endif
                            </div>

                            {{-- LOKASI --}}
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <label class="text-xs font-semibold text-purple-400 uppercase tracking-wide">
                                        Lokasi Kejadian 
                                        @if($status === 1)@endif
                                    </label>
                                </div>

                                @if($status === 1)
                                    <input type="text" name="location" required
                                        value="{{ old('location', $complaint->location) }}"
                                        placeholder="Contoh: Lab Komputer 2, Kantin Utama"
                                        class="w-full px-4 py-3 rounded-xl border border-grey-100 to-br from-grey-50 to-pink-50 focus:border-grey-300 focus:ring-2 focus:ring-purple-200 transition-all outline-none text-sm text-neutral-700">
                                    @error('location')
                                        <p class="text-xs text-red-600 mt-1 flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                @else
                                    <div class="rounded-xl bg-purple-50/50 border border-purple-100/50 p-3 text-sm text-neutral-700">
                                        {{ $complaint->location }}
                                    </div>
                                @endif
                            </div>

                            {{-- ISI KELUHAN --}}
                            <div class="space-y-2">
                                <label class="text-xs font-semibold text-purple-400 uppercase tracking-wide">
                                    Isi Keluhan 
                                    @if($status === 1)@endif
                                </label>

                                @if($status === 1)
                                    <textarea name="description" rows="6" required
                                        placeholder="Jelaskan keluhan kamu secara detail..."
                                        class="w-full px-4 py-3 rounded-xl border border-grey-100 to-br from-grey-50 to-pink-50 focus:border-grey-300 focus:ring-2 focus:ring-purple-200 transition-all outline-none text-sm text-neutral-700 resize-none">{{ old('description', $complaint->description) }}</textarea>
                                    @error('description')
                                        <p class="text-xs text-red-600 mt-1 flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                @else
                                    <div class="rounded-xl bg-purple-50/50 border border-purple-100/50 p-4 text-sm text-neutral-700 leading-relaxed whitespace-pre-line">
                                        {{ $complaint->description }}
                                    </div>
                                @endif
                            </div>

                            {{-- TANGGAL DIBUAT --}}
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-xs font-semibold text-purple-400 uppercase tracking-wide">Tanggal Dibuat</p>
                                </div>
                                <p class="text-sm text-neutral-600">
                                    {{ $complaint->created_at->format('d M Y, H:i') }} WIB
                                </p>
                            </div>

                            {{-- FOTO PENDUKUNG --}}
                            <div class="space-y-3 pt-4 border-t border-purple-50">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <label class="text-xs font-semibold text-purple-400 uppercase tracking-wide">
                                        Foto Pendukung
                                        <span class="text-xs text-neutral-400 font-normal normal-case">(Opsional)</span>
                                    </label>
                                </div>

                                @if($status === 1)
                                    {{-- File Input --}}
                                    <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/jpg" class="hidden" onchange="previewNewImage(event)">

                                    @if($complaint->image)
                                        {{-- Current Image --}}
                                        <div id="currentImageContainer" class="rounded-2xl overflow-hidden border border-purple-100/50 bg-neutral-50 p-4">
                                            <div class="flex items-center justify-between mb-2">
                                                <p class="text-xs text-neutral-500 font-medium">Foto Saat Ini:</p>
                                                <button type="button" onclick="document.getElementById('imageInput').click()"
                                                    class="text-xs text-purple-600 hover:text-purple-700 font-semibold underline flex items-center gap-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                    </svg>
                                                    Ganti Foto
                                                </button>
                                            </div>
                                            <img src="{{ asset('storage/' . $complaint->image) }}" alt="Current Photo"
                                                class="w-full h-auto max-h-96 object-contain rounded-xl border border-purple-100/50">
                                        </div>
                                    @else
                                        {{-- Upload Area --}}
                                        <label for="imageInput" class="flex flex-col items-center justify-center w-full h-48 rounded-2xl border-2 border-dashed border-purple-200 bg-gradient-to-br from-purple-50 to-pink-50 hover:border-purple-300 hover:bg-purple-100/50 transition-all cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-purple-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            <span class="text-sm text-neutral-600 font-semibold">Klik untuk upload foto</span>
                                            <span class="text-xs text-neutral-400 mt-1">PNG, JPG, JPEG (Max 2MB)</span>
                                        </label>
                                    @endif

                                    {{-- New Image Preview --}}
                                    <div id="newImagePreview" class="hidden rounded-2xl overflow-hidden border border-green-200 bg-green-50 p-4">
                                        <div class="flex items-center justify-between mb-2">
                                            <p class="text-xs text-green-700 font-semibold flex items-center gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Foto Baru:
                                            </p>
                                            <button type="button" onclick="cancelNewImage()"
                                                class="text-xs text-red-600 hover:text-red-700 font-semibold underline">
                                                Batal
                                            </button>
                                        </div>
                                        <img src="" alt="New Preview" id="newImageDisplay" class="w-full h-auto max-h-96 object-contain rounded-xl border border-green-200">
                                    </div>

                                    @error('image')
                                        <p class="text-xs text-red-600 mt-1 flex items-center gap-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                @else
                                    {{-- View Only --}}
                                    @if($complaint->image)
                                        <div class="rounded-2xl overflow-hidden border border-purple-100/50 bg-neutral-50">
                                            <img src="{{ asset('storage/' . $complaint->image) }}" alt="Foto Complaint"
                                                class="w-full h-auto object-contain">
                                        </div>
                                    @else
                                        <p class="text-sm text-neutral-400 italic">Tidak ada foto pendukung</p>
                                    @endif
                                @endif
                            </div>

                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN - AKSI --}}
                <div class="lg:col-span-1">
                    <div class="rounded-3xl border border-purple-100/50 bg-white p-6 shadow-sm space-y-4">

                        {{-- HEADER AKSI --}}
                        <div class="space-y-1 pb-4 border-b border-purple-50">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                                </svg>
                                <p class="text-xs font-semibold text-purple-400 uppercase tracking-wide">Aksi</p>
                            </div>
                            <h3 class="text-lg font-bold text-neutral-800">Kelola Complaint</h3>
                        </div>

                        @if($status === 1)
                            {{-- SAVE BUTTON --}}
<button type="submit"
    class="group flex items-center justify-center gap-2 w-full p-3 rounded-xl
           bg-purple-100 text-purple-700
           hover:bg-purple-200 transition-all duration-200
           border border-purple-200/60
           shadow-sm hover:shadow">
    <svg xmlns="http://www.w3.org/2000/svg"
        class="h-5 w-5 transition-transform group-hover:scale-110"
        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M5 13l4 4L19 7" />
    </svg>
    <span class="font-semibold text-sm">Simpan Perubahan</span>
</button>

{{-- DELETE BUTTON --}}
<div class="pt-3 border-t border-purple-50">
    <button type="button"
        onclick="if(confirm('⚠️ Yakin ingin menghapus complaint ini?\n\nComplaint yang sudah dihapus tidak dapat dikembalikan.')) { document.getElementById('deleteForm').submit(); }"
        class="group flex items-center justify-center gap-2 w-full p-3 rounded-xl
               bg-rose-50 text-rose-600
               hover:bg-rose-100 transition-all duration-200
               border border-rose-200/60
               shadow-sm hover:shadow">
        <svg xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5 transition-transform group-hover:scale-110"
            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
        <span class="font-semibold text-sm">Hapus Complaint</span>
    </button>
</div>


                            {{-- INFO BOX --}}
                            <div class="mt-4 p-3 rounded-xl bg-blue-50 border border-blue-200/50">
                                <div class="flex gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="text-xs text-blue-700 leading-relaxed">
                                        Ubah informasi di form, lalu klik <span class="font-semibold">Simpan Perubahan</span> untuk menyimpan.
                                    </p>
                                </div>
                            </div>
                        @else
                            {{-- LOCKED STATE --}}
                            <div class="text-center space-y-3 py-6">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-neutral-300 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <div>
                                    <p class="text-neutral-600 text-sm font-semibold">Tidak dapat diedit</p>
                                    <p class="text-neutral-400 text-xs mt-1">Complaint sudah diproses petugas</p>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </form>

        {{-- DELETE FORM (Hidden) --}}
        @if($status === 1)
        <form id="deleteForm" action="{{ route('student.complaints.destroy', $complaint) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
        @endif
    </div>

    {{-- JavaScript --}}
    <script>
        function previewNewImage(event) {
            const file = event.target.files[0];
            if (file) {
                // Validate size (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('❌ Ukuran file terlalu besar!\nMaksimal 2MB.');
                    event.target.value = '';
                    return;
                }

                // Validate type
                if (!file.type.match('image/(jpeg|jpg|png)')) {
                    alert('❌ Format file tidak didukung!\nGunakan JPG, JPEG, atau PNG.');
                    event.target.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('newImageDisplay').src = e.target.result;
                    document.getElementById('newImagePreview').classList.remove('hidden');
                    
                    const currentContainer = document.getElementById('currentImageContainer');
                    if (currentContainer) {
                        currentContainer.classList.add('opacity-50');
                    }
                }
                reader.readAsDataURL(file);
            }
        }

        function cancelNewImage() {
            document.getElementById('imageInput').value = '';
            document.getElementById('newImagePreview').classList.add('hidden');
            
            const currentContainer = document.getElementById('currentImageContainer');
            if (currentContainer) {
                currentContainer.classList.remove('opacity-50');
            }
        }

        // Auto redirect after success
        @if(session('success'))
            setTimeout(function() {
                window.location.href = "{{ route('student.complaints.index') }}";
            }, 1500);
        @endif
    </script>
</x-layouts.app>