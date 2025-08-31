<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Penulis - Manajemen Penulis</title>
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
        
        .info-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .info-card:hover {
            border-left-color: #4F46E5;
            background-color: #f8fafc;
        }
        
        .action-btn {
            transition: all 0.2s ease;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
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
                            Detail Penulis
                        </h1>
                        <p class="mt-2 text-gray-600">Informasi lengkap tentang penulis</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex space-x-3">
                        <a href="{{ route('penulis.edit', $penulis->id_penulis) }}" 
                           class="inline-flex items-center px-4 py-2 bg-yellow-500 text-white rounded-lg font-semibold transition-all duration-300 hover:bg-yellow-600 hover:shadow-lg action-btn">
                            <i class="fas fa-edit mr-2"></i> Edit
                        </a>
                        <a href="{{ route('penulis.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-500 text-white rounded-lg font-semibold transition-all duration-300 hover:bg-gray-600 hover:shadow-lg action-btn">
                            <i class="fas fa-arrow-left mr-2"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
                <!-- Author Profile Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8 card-hover animate-slide-up">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6 text-white">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 w-20 h-20 bg-white/20 rounded-full flex items-center justify-center">
                                <span class="text-2xl font-bold text-white">{{ substr($penulis->nama_penulis, 0, 1) }}</span>
                            </div>
                            <div class="ml-6">
                                <h2 class="text-2xl font-bold">{{ $penulis->nama_penulis }}</h2>
                                <p class="text-indigo-100">ID: {{ $penulis->id_penulis }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <!-- Quick Stats -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="bg-blue-50 rounded-lg p-4 text-center info-card">
                                <div class="text-blue-600 mb-2">
                                    <i class="fas fa-envelope text-2xl"></i>
                                </div>
                                <h3 class="font-semibold text-gray-700">Email</h3>
                                <p class="text-sm text-gray-600 truncate">{{ $penulis->email }}</p>
                            </div>
                            
                            <div class="bg-green-50 rounded-lg p-4 text-center info-card">
                                <div class="text-green-600 mb-2">
                                    <i class="fas fa-phone text-2xl"></i>
                                </div>
                                <h3 class="font-semibold text-gray-700">WhatsApp</h3>
                                <p class="text-sm text-gray-600">{{ $penulis->nomor_wa }}</p>
                            </div>
                            
                            <div class="bg-purple-50 rounded-lg p-4 text-center info-card">
                                <div class="text-purple-600 mb-2">
                                    <i class="fas fa-calendar-alt text-2xl"></i>
                                </div>
                                <h3 class="font-semibold text-gray-700">Bergabung</h3>
                                <p class="text-sm text-gray-600">{{ $penulis->create_at->format('d M Y') }}</p>
                            </div>
                        </div>

                        <!-- Detailed Information -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Personal Information -->
                            <div class="bg-gray-50 rounded-lg p-5 info-card">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-user-circle text-indigo-600 mr-2"></i>
                                    Informasi Pribadi
                                </h3>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Nama Lengkap</label>
                                        <p class="text-gray-900 font-medium">{{ $penulis->nama_penulis }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">ID Penulis</label>
                                        <p class="text-gray-900 font-medium">{{ $penulis->id_penulis }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div class="bg-gray-50 rounded-lg p-5 info-card">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-address-book text-indigo-600 mr-2"></i>
                                    Informasi Kontak
                                </h3>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Email</label>
                                        <p class="text-gray-900 font-medium">{{ $penulis->email }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Nomor WhatsApp</label>
                                        <p class="text-gray-900 font-medium">{{ $penulis->nomor_wa }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- System Information -->
                            <div class="bg-gray-50 rounded-lg p-5 info-card">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-database text-indigo-600 mr-2"></i>
                                    Informasi Sistem
                                </h3>
                                <div class="space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Dibuat Pada</label>
                                        <p class="text-gray-900 font-medium">
                                            <i class="fas fa-calendar-plus text-indigo-500 mr-1"></i>
                                            {{ $penulis->create_at->format('d F Y') }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            <i class="fas fa-clock text-indigo-500 mr-1"></i>
                                            {{ $penulis->create_at->format('H:i:s') }}
                                        </p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-600">Diperbarui Pada</label>
                                        <p class="text-gray-900 font-medium">
                                            <i class="fas fa-calendar-check text-indigo-500 mr-1"></i>
                                            {{ $penulis->update_at->format('d F Y') }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            <i class="fas fa-clock text-indigo-500 mr-1"></i>
                                            {{ $penulis->update_at->format('H:i:s') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="bg-gray-50 rounded-lg p-5 info-card">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-bolt text-indigo-600 mr-2"></i>
                                    Aksi Cepat
                                </h3>
                                <div class="space-y-3">
                                    <a href="mailto:{{ $penulis->email }}" 
                                       class="flex items-center p-3 bg-blue-100 text-blue-700 rounded-lg transition-all duration-300 hover:bg-blue-200 hover:transform hover:scale-105">
                                        <i class="fas fa-envelope mr-3"></i>
                                        Kirim Email
                                    </a>
                                    <a href="https://wa.me/{{ $penulis->nomor_wa }}?text=Halo%20{{ urlencode($penulis->nama_penulis) }}" 
                                       target="_blank"
                                       class="flex items-center p-3 bg-green-100 text-green-700 rounded-lg transition-all duration-300 hover:bg-green-200 hover:transform hover:scale-105">
                                        <i class="fab fa-whatsapp mr-3"></i>
                                        Chat WhatsApp
                                    </a>
                                    <a href="{{ route('penulis.edit', $penulis->id_penulis) }}" 
                                       class="flex items-center p-3 bg-yellow-100 text-yellow-700 rounded-lg transition-all duration-300 hover:bg-yellow-200 hover:transform hover:scale-105">
                                        <i class="fas fa-edit mr-3"></i>
                                        Edit Profil
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Activity Timeline (Placeholder) -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-8 animate-slide-up" style="animation-delay: 0.2s;">
                    <h3 class="text-xl font-semibold text-gray-800 mb-6 flex items-center">
                        <i class="fas fa-history text-indigo-600 mr-2"></i>
                        Aktivitas Terbaru
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mt-1">
                                <i class="fas fa-user-plus text-green-600"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium">Profil penulis dibuat</p>
                                <p class="text-xs text-gray-500">{{ $penulis->create_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mt-1">
                                <i class="fas fa-sync-alt text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium">Profil terakhir diperbarui</p>
                                <p class="text-xs text-gray-500">{{ $penulis->update_at->diffForHumans() }}</p>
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
            // Animasi untuk card
            const cards = document.querySelectorAll('.info-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate-fade-in');
            });

            // Hover effects untuk action buttons
            const actionButtons = document.querySelectorAll('.action-btn');
            actionButtons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1)';
                });
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            });

            // Copy to clipboard functionality
            const copyButtons = document.querySelectorAll('[data-copy]');
            copyButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const textToCopy = this.getAttribute('data-copy');
                    navigator.clipboard.writeText(textToCopy).then(() => {
                        const originalHtml = this.innerHTML;
                        this.innerHTML = '<i class="fas fa-check mr-1"></i> Disalin!';
                        setTimeout(() => {
                            this.innerHTML = originalHtml;
                        }, 2000);
                    });
                });
            });
        });
    </script>
</body>

</html>