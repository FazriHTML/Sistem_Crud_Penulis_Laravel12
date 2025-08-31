<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Penulis - Manajemen Penulis</title>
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
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .animate-shake {
            animation: shake 0.5s ease-in-out;
        }
        
        .progress-bar {
            transition: width 0.3s ease;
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
                            Tambah Penulis Baru
                        </h1>
                        <p class="mt-2 text-gray-600">Tambahkan penulis baru ke dalam sistem</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('penulis.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-500 text-white rounded-lg font-semibold transition-all duration-300 hover:bg-gray-600 btn-hover">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
                <!-- Progress Steps -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6 animate-slide-up">
                    <div class="flex justify-between items-center mb-6">
                        <div class="flex-1">
                            <div class="text-sm font-medium text-indigo-600">Langkah 1 dari 3</div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-indigo-600 h-2 rounded-full progress-bar" style="width: 33%"></div>
                            </div>
                        </div>
                        <div class="ml-4 text-sm text-gray-500">Informasi Dasar</div>
                    </div>
                </div>

                <!-- Form Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover animate-slide-up" style="animation-delay: 0.1s;">
                    <!-- Form Header -->
                    <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-6 text-white">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-user-plus text-2xl"></i>
                            </div>
                            <div class="ml-6">
                                <h2 class="text-2xl font-bold">Formulir Penulis Baru</h2>
                                <p class="text-green-100">Isi data dengan lengkap dan benar</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Content -->
                    <div class="p-6">
                        <form action="{{ route('penulis.store') }}" method="POST" id="createForm">
                            @csrf
                            
                            <!-- Nama Penulis -->
                            <div class="mb-6">
                                <label for="nama_penulis" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                                    <i class="fas fa-user text-green-600 mr-2"></i>
                                    Nama Penulis
                                    <span class="text-red-500 ml-1">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" name="nama_penulis" id="nama_penulis" 
                                           value="{{ old('nama_penulis') }}" 
                                           class="input-focus w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300"
                                           placeholder="Masukkan nama lengkap penulis"
                                           required
                                           autofocus>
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
                                <p class="text-gray-500 text-xs mt-1">Minimal 2 karakter, maksimal 255 karakter</p>
                            </div>
                            
                            <!-- Email -->
                            <div class="mb-6">
                                <label for="email" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                                    <i class="fas fa-envelope text-green-600 mr-2"></i>
                                    Email
                                    <span class="text-red-500 ml-1">*</span>
                                </label>
                                <div class="relative">
                                    <input type="email" name="email" id="email" 
                                           value="{{ old('email') }}" 
                                           class="input-focus w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300"
                                           placeholder="contoh: penulis@email.com"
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
                                <p class="text-gray-500 text-xs mt-1">Gunakan format email yang valid</p>
                            </div>
                            
                            <!-- Nomor WhatsApp -->
                            <div class="mb-8">
                                <label for="nomor_wa" class="block text-gray-700 text-sm font-bold mb-2 flex items-center">
                                    <i class="fab fa-whatsapp text-green-600 mr-2"></i>
                                    Nomor WhatsApp
                                    <span class="text-red-500 ml-1">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" name="nomor_wa" id="nomor_wa" 
                                           value="{{ old('nomor_wa') }}" 
                                           class="input-focus w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300"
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
                                <p class="text-gray-500 text-xs mt-1">Format: 08xxxxxxxxxx (10-15 digit, tanpa spasi atau karakter khusus)</p>
                            </div>
                            
                            <!-- Form Actions -->
                            <div class="flex flex-col sm:flex-row items-center justify-between space-y-4 sm:space-y-0 border-t pt-6">
                                <a href="{{ route('penulis.index') }}" 
                                   class="flex items-center px-6 py-3 bg-gray-500 text-white rounded-lg font-semibold transition-all duration-300 hover:bg-gray-600 btn-hover">
                                    <i class="fas fa-times mr-2"></i> Batal
                                </a>
                                
                                <button type="submit" 
                                        class="flex items-center px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg font-semibold transition-all duration-300 hover:from-green-700 hover:to-emerald-700 btn-hover"
                                        id="submitBtn">
                                    <i class="fas fa-plus-circle mr-2"></i> Tambah Penulis
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Tips Card -->
                <div class="bg-white rounded-xl shadow-lg p-6 mt-8 animate-slide-up" style="animation-delay: 0.2s;">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                        Tips Pengisian
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mt-1">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="font-medium text-gray-800">Nama Lengkap</h4>
                                <p class="text-sm text-gray-600">Gunakan nama lengkap yang resmi dan valid</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mt-1">
                                <i class="fas fa-envelope text-green-600"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="font-medium text-gray-800">Email Aktif</h4>
                                <p class="text-sm text-gray-600">Pastikan email aktif untuk notifikasi</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mt-1">
                                <i class="fas fa-phone text-purple-600"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="font-medium text-gray-800">WhatsApp Valid</h4>
                                <p class="text-sm text-gray-600">Nomor harus terdaftar di WhatsApp</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mt-1">
                                <i class="fas fa-shield-alt text-orange-600"></i>
                            </div>
                            <div class="ml-3">
                                <h4 class="font-medium text-gray-800">Data Akurat</h4>
                                <p class="text-sm text-gray-600">Pastikan semua data yang dimasukkan akurat</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8 mt-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 text-center">
                <p class="text-gray-400">&copy; 2025 Sistem Manajemen Penulis. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get form elements
            const form = document.getElementById('createForm');
            const namaInput = document.getElementById('nama_penulis');
            const emailInput = document.getElementById('email');
            const waInput = document.getElementById('nomor_wa');
            const submitBtn = document.getElementById('submitBtn');
            const progressBar = document.querySelector('.progress-bar');
            
            // Validation elements
            const namaValidation = document.getElementById('nama-validation');
            const emailValidation = document.getElementById('email-validation');
            const waValidation = document.getElementById('wa-validation');
            
            // Real-time validation
            namaInput.addEventListener('input', function() {
                validateNama();
                updateProgress();
            });
            
            emailInput.addEventListener('input', function() {
                validateEmail();
                updateProgress();
            });
            
            waInput.addEventListener('input', function() {
                validateWA();
                updateProgress();
            });
            
            // Validation functions
            function validateNama() {
                const value = namaInput.value.trim();
                const isValid = value.length >= 2 && value.length <= 255;
                
                if (isValid) {
                    namaValidation.innerHTML = '<i class="fas fa-check-circle text-green-500"></i>';
                    namaInput.classList.remove('border-red-500', 'animate-shake');
                    namaInput.classList.add('border-green-500');
                } else if (value.length > 0) {
                    namaValidation.innerHTML = '<i class="fas fa-exclamation-circle text-red-500"></i>';
                    namaInput.classList.remove('border-green-500');
                    namaInput.classList.add('border-red-500');
                } else {
                    namaValidation.innerHTML = '';
                    namaInput.classList.remove('border-green-500', 'border-red-500', 'animate-shake');
                }
                
                return isValid;
            }
            
            function validateEmail() {
                const value = emailInput.value.trim();
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                const isValid = emailRegex.test(value);
                
                if (isValid) {
                    emailValidation.innerHTML = '<i class="fas fa-check-circle text-green-500"></i>';
                    emailInput.classList.remove('border-red-500', 'animate-shake');
                    emailInput.classList.add('border-green-500');
                } else if (value.length > 0) {
                    emailValidation.innerHTML = '<i class="fas fa-exclamation-circle text-red-500"></i>';
                    emailInput.classList.remove('border-green-500');
                    emailInput.classList.add('border-red-500');
                } else {
                    emailValidation.innerHTML = '';
                    emailInput.classList.remove('border-green-500', 'border-red-500', 'animate-shake');
                }
                
                return isValid;
            }
            
            function validateWA() {
                const value = waInput.value.trim();
                const waRegex = /^[0-9]{10,15}$/;
                const isValid = waRegex.test(value);
                
                if (isValid) {
                    waValidation.innerHTML = '<i class="fas fa-check-circle text-green-500"></i>';
                    waInput.classList.remove('border-red-500', 'animate-shake');
                    waInput.classList.add('border-green-500');
                } else if (value.length > 0) {
                    waValidation.innerHTML = '<i class="fas fa-exclamation-circle text-red-500"></i>';
                    waInput.classList.remove('border-green-500');
                    waInput.classList.add('border-red-500');
                } else {
                    waValidation.innerHTML = '';
                    waInput.classList.remove('border-green-500', 'border-red-500', 'animate-shake');
                }
                
                return isValid;
            }
            
            // Update progress bar
            function updateProgress() {
                let completedFields = 0;
                if (validateNama()) completedFields++;
                if (validateEmail()) completedFields++;
                if (validateWA()) completedFields++;
                
                const progress = (completedFields / 3) * 100;
                progressBar.style.width = progress + '%';
                
                // Update step text
                const stepText = document.querySelector('.text-sm.font-medium');
                if (progress === 100) {
                    stepText.textContent = 'Semua data sudah valid!';
                    stepText.classList.add('text-green-600');
                    stepText.classList.remove('text-indigo-600');
                } else {
                    stepText.textContent = `Langkah ${completedFields + 1} dari 3`;
                    stepText.classList.add('text-indigo-600');
                    stepText.classList.remove('text-green-600');
                }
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
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Menyimpan...';
                    submitBtn.disabled = true;
                    
                    // Add slight delay to show loading state
                    setTimeout(() => {
                        form.submit();
                    }, 500);
                }
            });
            
            // Initialize validation on page load
            validateNama();
            validateEmail();
            validateWA();
            updateProgress();
        });
    </script>
</body>

</html>