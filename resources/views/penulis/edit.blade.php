<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Penulis - Manajemen Penulis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .card-hover {
            transition: all 0.3s ease;
            transform: translateY(0);
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .animate-fade-in {
            animation: fadeIn 0.8s ease-in-out;
        }
        
        .animate-slide-up {
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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
        
        .input-focus {
            transition: all 0.3s ease;
        }
        
        .input-focus:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.1), 0 4px 6px -2px rgba(79, 70, 229, 0.05);
        }
        
        .btn-hover {
            transition: all 0.3s ease;
        }
        
        .btn-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        .validation-icon {
            transition: all 0.3s ease;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <div class="min-h-full">
        <!-- Navigation -->
        <nav class="bg-gradient-to-r from-indigo-600 to-purple-700 shadow-lg">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center">
                        <div class="shrink-0">
                            <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=white" 
                                 alt="Logo" class="size-8" />
                        </div>
                        <div class="hidden md:block">
                            <div class="ml-10 flex items-baseline space-x-4">
                                <a href="/home" class="rounded-md px-3 py-2 text-sm font-medium text-white/90 transition-all duration-300 hover:bg-white/10 hover:text-white">
                                    <i class="fas fa-home mr-1"></i> Home
                                </a>
                                <a href="/penulis" class="rounded-md px-3 py-2 text-sm font-medium text-white/90 transition-all duration-300 hover:bg-white/10 hover:text-white">
                                    <i class="fas fa-pen-fancy mr-1"></i> Penulis
                                </a>
                                <a href="/about" class="rounded-md px-3 py-2 text-sm font-medium text-white/90 transition-all duration-300 hover:bg-white/10 hover:text-white">
                                    <i class="fas fa-info-circle mr-1"></i> About
                                </a>
                                <a href="/contact" class="rounded-md px-3 py-2 text-sm font-medium text-white/90 transition-all duration-300 hover:bg-white/10 hover:text-white">
                                    <i class="fas fa-envelope mr-1"></i> Contact
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="hidden md:block">
                        <div class="ml-4 flex items-center md:ml-6 space-x-3">
                            <!-- Notification Bell -->
                            <div class="relative">
                                <button type="button" class="relative rounded-full p-1 text-white/90 hover:text-white focus:outline-none transition-all duration-300">
                                    <i class="fas fa-bell text-xl"></i>
                                </button>
                            </div>

                            <!-- User Profile -->
                            <div class="relative">
                                <button class="relative flex max-w-xs items-center rounded-full focus:outline-none">
                                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                        alt="Profile" class="size-8 rounded-full border-2 border-white/30" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent animate-fade-in">
                            Edit Data Penulis
                        </h1>
                        <p class="mt-2 text-gray-600">Perbarui informasi penulis dengan data terbaru</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('penulis.show', $penulis->id_penulis) }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-lg font-semibold transition-all duration-300 hover:bg-blue-600 btn-hover">
                            <i class="fas fa-eye mr-2"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
                <!-- Form Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover animate-slide-up">
                    <!-- Form Header -->
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 text-white">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-edit text-2xl"></i>
                            </div>
                            <div class="ml-6">
                                <h2 class="text-2xl font-bold">Edit Profil Penulis</h2>
                                <p class="text-indigo-100">ID: {{ $penulis->id_penulis }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Content -->
                    <div class="p-6">
                        <form action="{{ route('penulis.update', $penulis->id_penulis) }}" method="POST" id="editForm">
                            @csrf
                            @method('PUT')
                            
                            <!-- Nama Penulis -->
                            <div class="mb-6">
                                <label for="nama_penulis" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                                    <i class="fas fa-user text-indigo-600 mr-2"></i>
                                    Nama Penulis
                                </label>
                                <div class="relative">
                                    <input type="text" name="nama_penulis" id="nama_penulis" 
                                           value="{{ old('nama_penulis', $penulis->nama_penulis) }}" 
                                           class="input-focus w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-300"
                                           placeholder="Masukkan nama lengkap penulis"
                                           required>
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <div id="nama-validation" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none validation-icon">
                                        <i class="fas fa-check-circle text-green-500 opacity-0"></i>
                                    </div>
                                </div>
                                @error('nama_penulis')
                                    <p class="text-red-500 text-xs italic mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                                <p id="nama-error" class="text-red-500 text-xs italic mt-2 hidden"></p>
                            </div>
                            
                            <!-- Email -->
                            <div class="mb-6">
                                <label for="email" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                                    <i class="fas fa-envelope text-indigo-600 mr-2"></i>
                                    Email
                                </label>
                                <div class="relative">
                                    <input type="email" name="email" id="email" 
                                           value="{{ old('email', $penulis->email) }}" 
                                           class="input-focus w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-300"
                                           placeholder="Masukkan alamat email"
                                           required>
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-gray-400"></i>
                                    </div>
                                    <div id="email-validation" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none validation-icon">
                                        <i class="fas fa-check-circle text-green-500 opacity-0"></i>
                                    </div>
                                </div>
                                @error('email')
                                    <p class="text-red-500 text-xs italic mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                                <p id="email-error" class="text-red-500 text-xs italic mt-2 hidden"></p>
                            </div>
                            
                            <!-- Nomor WhatsApp -->
                            <div class="mb-8">
                                <label for="nomor_wa" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                                    <i class="fab fa-whatsapp text-indigo-600 mr-2"></i>
                                    Nomor WhatsApp
                                </label>
                                <div class="relative">
                                    <input type="text" name="nomor_wa" id="nomor_wa" 
                                           value="{{ old('nomor_wa', $penulis->nomor_wa) }}" 
                                           class="input-focus w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-300"
                                           placeholder="Contoh: 081234567890"
                                           required>
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-gray-400"></i>
                                    </div>
                                    <div id="wa-validation" class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none validation-icon">
                                        <i class="fas fa-check-circle text-green-500 opacity-0"></i>
                                    </div>
                                </div>
                                @error('nomor_wa')
                                    <p class="text-red-500 text-xs italic mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                                <p id="wa-error" class="text-red-500 text-xs italic mt-2 hidden"></p>
                                <p class="text-gray-500 text-xs mt-1">Format: 08xxxxxxxxxx (tanpa spasi atau karakter khusus)</p>
                            </div>
                            
                            <!-- Form Actions -->
                            <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0">
                                <a href="{{ route('penulis.index') }}" 
                                   class="flex items-center px-6 py-3 bg-gray-500 text-white rounded-lg font-semibold transition-all duration-300 hover:bg-gray-600 btn-hover">
                                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
                                </a>
                                
                                <div class="flex space-x-3">
                                    <a href="{{ route('penulis.show', $penulis->id_penulis) }}" 
                                       class="flex items-center px-6 py-3 bg-blue-500 text-white rounded-lg font-semibold transition-all duration-300 hover:bg-blue-600 btn-hover">
                                        <i class="fas fa-times mr-2"></i> Batal
                                    </a>
                                    <button type="submit" 
                                            class="flex items-center px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg font-semibold transition-all duration-300 hover:from-indigo-700 hover:to-purple-700 btn-hover"
                                            id="submitBtn">
                                        <i class="fas fa-save mr-2"></i> Perbarui Data
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Preview Card -->
                <div class="bg-white rounded-xl shadow-lg p-6 mt-8 animate-slide-up" style="animation-delay: 0.2s;">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-eye text-indigo-600 mr-2"></i>
                        Pratinjau Data
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-600">Nama Penulis</p>
                            <p id="preview-nama" class="font-semibold text-gray-800">{{ $penulis->nama_penulis }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-600">Email</p>
                            <p id="preview-email" class="font-semibold text-gray-800">{{ $penulis->email }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-600">WhatsApp</p>
                            <p id="preview-wa" class="font-semibold text-gray-800">{{ $penulis->nomor_wa }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8 mt-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-gray-400">&copy; 2024 Sistem Manajemen Penulis. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get form elements
            const form = document.getElementById('editForm');
            const namaInput = document.getElementById('nama_penulis');
            const emailInput = document.getElementById('email');
            const waInput = document.getElementById('nomor_wa');
            const submitBtn = document.getElementById('submitBtn');
            
            // Preview elements
            const previewNama = document.getElementById('preview-nama');
            const previewEmail = document.getElementById('preview-email');
            const previewWa = document.getElementById('preview-wa');
            
            // Validation elements
            const namaValidation = document.getElementById('nama-validation');
            const emailValidation = document.getElementById('email-validation');
            const waValidation = document.getElementById('wa-validation');
            
            // Real-time validation and preview update
            namaInput.addEventListener('input', function() {
                validateNama();
                updatePreview();
            });
            
            emailInput.addEventListener('input', function() {
                validateEmail();
                updatePreview();
            });
            
            waInput.addEventListener('input', function() {
                validateWA();
                updatePreview();
            });
            
            // Validation functions
            function validateNama() {
                const value = namaInput.value.trim();
                const isValid = value.length >= 2 && value.length <= 255;
                
                if (isValid) {
                    namaValidation.innerHTML = '<i class="fas fa-check-circle text-green-500"></i>';
                    namaInput.classList.remove('border-red-500');
                    namaInput.classList.add('border-green-500');
                } else {
                    namaValidation.innerHTML = '<i class="fas fa-exclamation-circle text-red-500"></i>';
                    namaInput.classList.remove('border-green-500');
                    namaInput.classList.add('border-red-500');
                }
                
                return isValid;
            }
            
            function validateEmail() {
                const value = emailInput.value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                const isValid = emailRegex.test(value);
                
                if (isValid) {
                    emailValidation.innerHTML = '<i class="fas fa-check-circle text-green-500"></i>';
                    emailInput.classList.remove('border-red-500');
                    emailInput.classList.add('border-green-500');
                } else {
                    emailValidation.innerHTML = '<i class="fas fa-exclamation-circle text-red-500"></i>';
                    emailInput.classList.remove('border-green-500');
                    emailInput.classList.add('border-red-500');
                }
                
                return isValid;
            }
            
            function validateWA() {
                const value = waInput.value.trim();
                const waRegex = /^[0-9]{10,15}$/;
                const isValid = waRegex.test(value);
                
                if (isValid) {
                    waValidation.innerHTML = '<i class="fas fa-check-circle text-green-500"></i>';
                    waInput.classList.remove('border-red-500');
                    waInput.classList.add('border-green-500');
                } else {
                    waValidation.innerHTML = '<i class="fas fa-exclamation-circle text-red-500"></i>';
                    waInput.classList.remove('border-green-500');
                    waInput.classList.add('border-red-500');
                }
                
                return isValid;
            }
            
            // Update preview
            function updatePreview() {
                previewNama.textContent = namaInput.value || '{{ $penulis->nama_penulis }}';
                previewEmail.textContent = emailInput.value || '{{ $penulis->email }}';
                previewWa.textContent = waInput.value || '{{ $penulis->nomor_wa }}';
            }
            
            // Form submission
            form.addEventListener('submit', function(e) {
                const isNamaValid = validateNama();
                const isEmailValid = validateEmail();
                const isWAValid = validateWA();
                
                if (!isNamaValid || !isEmailValid || !isWAValid) {
                    e.preventDefault();
                    
                    // Add shake animation to invalid fields
                    if (!isNamaValid) {
                        namaInput.classList.add('animate-shake');
                        setTimeout(() => namaInput.classList.remove('animate-shake'), 500);
                    }
                    if (!isEmailValid) {
                        emailInput.classList.add('animate-shake');
                        setTimeout(() => emailInput.classList.remove('animate-shake'), 500);
                    }
                    if (!isWAValid) {
                        waInput.classList.add('animate-shake');
                        setTimeout(() => waInput.classList.remove('animate-shake'), 500);
                    }
                    
                    // Show error message
                    alert('Harap perbaiki data yang masih error sebelum melanjutkan.');
                } else {
                    // Change button to loading state
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
                    submitBtn.disabled = true;
                }
            });
            
            // Initialize validation on page load
            validateNama();
            validateEmail();
            validateWA();
        });
    </script>
</body>

</html>