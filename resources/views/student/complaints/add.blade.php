<x-layouts.app :title="__('Buat Complaint')">
    {{-- Import Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        
        body {
            background-color: #e8dcf3;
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

        .animate-slideUp {
            animation: slideUp 0.6s ease-out forwards;
        }

        .smooth-border {
            border: 1px solid rgba(216, 180, 254, 0.3);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .animate-shake {
            animation: shake 0.5s ease-in-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }

        .animate-slideIn {
            animation: slideIn 0.3s ease-out forwards;
        }

        .animate-slideOut {
            animation: slideOut 0.3s ease-in forwards;
        }
    </style>

    <div class="min-h-screen p-4 md:p-6 lg:p-8" style="background-color: #e8dcf3;">
        @include('partials.head')
        <x-alert />

        {{-- HEADER --}}
        <div class="relative overflow-hidden rounded-3xl bg-purple-300 p-6 md:p-8 mb-8 animate-slideUp" style="background-color: #ce9cfd; border-color: #D8B4FE; animation: slideUp 0.6s ease-out 0.2s forwards; opacity: 0;">
            <div class="absolute inset-0 bg-white/10"></div>
            
            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-white mb-2"> Buat Komplain / Aspirasi</h1>
                    <p class="text-white-800 text-sm md:text-white font-bold">
                        Sampaikan aspirasi atau keluhan anda dengan detail
                    </p>
                </div>
                <a href="{{ route('student.complaints.index') }}"   
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-white hover:bg-purple-50 backdrop-blur-sm border-2 border-purple-200 text-purple-700 text-sm font-bold transition-all hover:scale-105 active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        {{-- FORM CARD --}}
        <div class="rounded-3xl p-6 md:p-10  border-2" style="background-color: #F3E5FF; border-color: #D8B4FE; animation: slideUp 0.6s ease-out 0.2s forwards; opacity: 0;">
            <form action="{{ route('student.complaints.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-7">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Kategori --}}
                    <div class="space-y-3">
                        <label for="category_id"
                            class="block text-sm font-bold text-gray-800">
                            Kategori Keluhan 
                        </label>
                        <div class="relative">
                            <select name="category_id" id="category_id"
                                class="w-full rounded-2xl bg-white px-4 py-3.5 text-sm font-medium text-gray-800 focus:ring-2 focus:border-transparent transition-all appearance-none @error('category_id') border-red-400 @enderror"
                                style="border: 2px solid #D8B4FE;">
                                <option value="">Pilih Kategori</option>
                                @foreach($category as $item)
                                    <option value="{{ $item->id }}" {{ old('category_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                        @error('category_id')
                            <p class="text-xs text-red-600 mt-2 flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Lokasi --}}
                    <div class="space-y-3">
                        <label for="location"
                            class="block text-sm font-bold text-gray-800">
                            Lokasi Kejadian 
                        </label>
                        <input type="text" name="location" id="location" value="{{ old('location') }}"
                            placeholder="Contoh: Kantin, Kelas 10A, Lapangan, dsb."
                            class="w-full rounded-2xl bg-white px-4 py-3.5 text-sm font-medium text-gray-800 placeholder:text-gray-400 focus:ring-2 focus:border-transparent transition-all @error('location') border-red-400 @enderror"
                            style="border: 2px solid #D8B4FE;">
                        @error('location')
                            <p class="text-xs text-red-600 mt-2 flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="space-y-3">
                    <label for="description" class="block text-sm font-bold text-gray-800">
                        Isi Keluhan 
                    </label>
                    <textarea name="description" id="description" rows="6"
                        placeholder="Ceritakan detail keluhan atau aspirasi Anda dengan lengkap..."
                        class="w-full rounded-2xl bg-white px-4 py-3.5 text-sm font-medium text-gray-800 placeholder:text-gray-400 focus:ring-2 focus:border-transparent transition-all resize-none  @error('description') border-red-400 @enderror"
                        style="border: 2px solid #D8B4FE;">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-xs text-red-600 mt-2 flex items-center gap-1.5 font-medium">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Upload Gambar --}}
               <div class="space-y-3">
    <label for="image" class="block text-sm font-bold text-gray-800">
        📸 Foto Pendukung (Opsional)
    </label>

    <div class="relative">
        <input type="file" name="image" id="image" accept="image/*" class="hidden">

        <label for="image"
            class="flex flex-col items-center justify-center w-full min-h-[10rem] py-6 rounded-2xl border-2 border-dashed bg-white cursor-pointer transition-all group hover:bg-purple-50/30"
            style="border-color:#D8B4FE;"
        >

            {{-- PLACEHOLDER --}}
            <div id="file-placeholder"
                class="flex flex-col items-center justify-center text-center">
                <div class="w-14 h-14 rounded-full flex items-center justify-center mb-3 group-hover:scale-110 transition-transform"
                    style="background:#F3E5FF;">
                    <svg class="w-7 h-7 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-sm font-bold text-gray-700 mb-1">
                    Klik untuk upload gambar
                </p>
                <p class="text-xs text-gray-500 font-medium">
                    atau drag & drop file di sini
                </p>
            </div>

            {{-- PREVIEW IMAGE --}}
            <img
                id="image-preview"
                class="hidden max-h-48 w-auto rounded-xl object-contain transition-all duration-300"
            />

            {{-- FILE NAME --}}
            <div
                id="file-name"
                class="hidden mt-3 text-sm font-semibold text-purple-600"
            ></div>
        </label>
    </div>

    @error('image')
        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
    @enderror

    {{-- FOTO LAMA (EDIT MODE) --}}
    @isset($complaint)
        @if($complaint->image)
            <img
                src="{{ asset('storage/'.$complaint->image) }}"
                class="max-h-48 rounded-xl mt-3 border"
            >
        @endif
    @endisset
</div>

<script>
    const inputImage = document.getElementById('image');
    const preview = document.getElementById('image-preview');
    const placeholder = document.getElementById('file-placeholder');
    const fileName = document.getElementById('file-name');

    inputImage.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        fileName.textContent = file.name;
        fileName.classList.remove('hidden');

        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    });
</script>


                {{-- SUBMIT BUTTON --}}
                <div class="pt-6 flex flex-col sm:flex-row justify-end gap-3 border-t-2" style="border-color: #D8B4FE;">
                    <a href="{{ route('student.complaints.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-2xl bg-white hover:bg-gray-50 font-bold text-gray-700 border-2 border-gray-200 transition-all hover:scale-105 active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                        <span>Batal</span>
                    </a>
                    <button type="submit"
                        class="group relative inline-flex items-center justify-center gap-2 px-8 py-3.5 rounded-2xl font-black text-white transition-all hover:scale-105 active:scale-95 border-2"
                        style="background-color: #A78BFA; border-color: #8B5CF6;">
                        <span>Kirim Aspirasi</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="size-5 group-hover:translate-x-1 transition-transform">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        // Enhanced file input handler
        document.getElementById('image').addEventListener('change', function(e) {
            const placeholder = document.getElementById('file-placeholder');
            const fileName = document.getElementById('file-name');
            
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                
                // Validate file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('⚠️ Ukuran file terlalu besar! Maksimal 2MB.');
                    this.value = '';
                    return;
                }
                
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                if (!allowedTypes.includes(file.type)) {
                    alert('⚠️ Format file tidak didukung! Gunakan JPG, JPEG, atau PNG.');
                    this.value = '';
                    return;
                }
                
                placeholder.classList.add('hidden');
                fileName.classList.remove('hidden');
                fileName.textContent = '✓ ' + file.name;
            } else {
                placeholder.classList.remove('hidden');
                fileName.classList.add('hidden');
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            let isValid = true;
            const errors = [];

            // Clear previous error messages
            document.querySelectorAll('.error-message').forEach(el => el.remove());
            document.querySelectorAll('.border-red-400').forEach(el => {
                el.classList.remove('border-red-400');
                el.style.borderColor = '#D8B4FE';
            });

            // Validate category
            const category = document.getElementById('category_id');
            if (!category.value || category.value === '') {
                isValid = false;
                showError(category, 'Kategori keluhan wajib dipilih!');
                errors.push('Kategori belum dipilih');
            }

            // Validate location
            const location = document.getElementById('location');
            if (!location.value.trim()) {
                isValid = false;
                showError(location, 'Lokasi kejadian wajib diisi!');
                errors.push('Lokasi belum diisi');
            } else if (location.value.trim().length < 3) {
                isValid = false;
                showError(location, 'Lokasi minimal 3 karakter!');
                errors.push('Lokasi terlalu pendek');
            }

            // Validate description
            const description = document.getElementById('description');
            if (!description.value.trim()) {
                isValid = false;
                showError(description, 'Isi keluhan wajib diisi!');
                errors.push('Deskripsi belum diisi');
            } else if (description.value.trim().length < 10) {
                isValid = false;
                showError(description, 'Isi keluhan minimal 10 karakter!');
                errors.push('Deskripsi terlalu pendek');
            }

            // If validation fails, prevent submit and show alert
            if (!isValid) {
                e.preventDefault();
                
                // Scroll to first error
                const firstError = document.querySelector('.border-red-400');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }

                // Show notification
                showNotification('error', 'Mohon lengkapi semua field yang wajib diisi!');
            }
        });

        // Real-time validation on input
        document.getElementById('category_id').addEventListener('change', function() {
            if (this.value) {
                removeError(this);
            }
        });

        document.getElementById('location').addEventListener('input', function() {
            if (this.value.trim().length >= 3) {
                removeError(this);
            }
        });

        document.getElementById('description').addEventListener('input', function() {
            if (this.value.trim().length >= 10) {
                removeError(this);
            }
        });

        // Helper function to show error
        function showError(element, message) {
            // Add red border
            element.style.borderColor = '#F87171';
            element.classList.add('border-red-400');

            // Create error message
            const errorDiv = document.createElement('p');
            errorDiv.className = 'text-xs text-red-600 mt-2 flex items-center gap-1.5 font-medium error-message';
            errorDiv.innerHTML = `
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                ${message}
            `;

            // Insert after element's parent (the space-y-3 div)
            element.parentElement.appendChild(errorDiv);

            // Add shake animation
            element.classList.add('animate-shake');
            setTimeout(() => element.classList.remove('animate-shake'), 500);
        }

        // Helper function to remove error
        function removeError(element) {
            element.classList.remove('border-red-400');
            element.style.borderColor = '#D8B4FE';
            
            const errorMsg = element.parentElement.querySelector('.error-message');
            if (errorMsg) {
                errorMsg.remove();
            }
        }

        // Helper function to show notification
        function showNotification(type, message) {
            const notification = document.createElement('div');
            const bgColor = type === 'error' ? 'bg-red-500' : 'bg-green-500';
            
            notification.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-4 rounded-2xl z-50 flex items-center gap-3 animate-slideIn font-semibold`;
            notification.innerHTML = `
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <span>${message}</span>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.add('animate-slideOut');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    </script>
    @endpush
</x-layouts.app>