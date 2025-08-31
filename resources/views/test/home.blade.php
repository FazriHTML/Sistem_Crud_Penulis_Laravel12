<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Manajemen Penulis - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        .typewriter h2 {
            overflow: hidden;
            border-right: .15em solid #4F46E5;
            white-space: nowrap;
            margin: 0 auto;
            letter-spacing: .10em;
            animation: 
                typing 3.5s steps(40, end),
                blink-caret .75s step-end infinite;
        }
        
        @keyframes typing {
            from { width: 0 }
            to { width: 100% }
        }
        
        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: #4F46E5; }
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
                                <a href="/home" aria-current="page"
                                    class="rounded-md bg-white/20 px-3 py-2 text-sm font-medium text-white backdrop-blur-sm transition-all duration-300 hover:bg-white/30">
                                    <i class="fas fa-home mr-1"></i> Home
                                </a>
                                <a href="/penulis"
                                    class="rounded-md px-3 py-2 text-sm font-medium text-white/90 transition-all duration-300 hover:bg-white/10 hover:text-white">
                                    <i class="fas fa-pen-fancy mr-1"></i> Penulis
                                </a>
                                <a href="/about"
                                    class="rounded-md px-3 py-2 text-sm font-medium text-white/90 transition-all duration-300 hover:bg-white/10 hover:text-white">
                                    <i class="fas fa-info-circle mr-1"></i> About
                                </a>
                                <a href="/contact"
                                    class="rounded-md px-3 py-2 text-sm font-medium text-white/90 transition-all duration-300 hover:bg-white/10 hover:text-white">
                                    <i class="fas fa-envelope mr-1"></i> Contact
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="hidden md:block">
                        <div class="ml-4 flex items-center md:ml-6 space-x-3">
                            <!-- Notification Bell with Counter -->
                            <div class="relative">
                                <button type="button" class="relative rounded-full p-1 text-white/90 hover:text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600 transition-all duration-300">
                                    <span class="absolute -inset-1.5"></span>
                                    <span class="sr-only">View notifications</span>
                                    <i class="fas fa-bell text-xl"></i>
                                </button>
                                <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-xs text-white">3</span>
                            </div>

                            <!-- User Profile -->
                            <div class="relative">
                                <button class="relative flex max-w-xs items-center rounded-full focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600 transition-all duration-300">
                                    <span class="absolute -inset-1.5"></span>
                                    <span class="sr-only">Open user menu</span>
                                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                        alt="Profile" class="size-8 rounded-full border-2 border-white/30" />
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Mobile menu button -->
                    <div class="md:hidden">
                        <button type="button" class="relative inline-flex items-center justify-center rounded-md p-2 text-white/90 hover:text-white focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-indigo-600">
                            <span class="absolute -inset-0.5"></span>
                            <span class="sr-only">Open main menu</span>
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="typewriter">
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        Selamat Datang di Dashboard
                    </h1>
                </div>
                <p class="mt-2 text-gray-600 animate-fade-in">Kelola sistem penulis dengan mudah dan efisien</p>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl shadow-md p-6 card-hover animate-slide-up">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-blue-100">
                                <i class="fas fa-pen-fancy text-blue-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Penulis</p>
                                <p class="text-2xl font-bold text-gray-900">24</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-xs text-green-600">
                                <i class="fas fa-arrow-up mr-1"></i> 12% dari bulan lalu
                            </p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-6 card-hover animate-slide-up" style="animation-delay: 0.1s;">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-green-100">
                                <i class="fas fa-book text-green-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Buku</p>
                                <p class="text-2xl font-bold text-gray-900">156</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-xs text-green-600">
                                <i class="fas fa-arrow-up mr-1"></i> 8% dari bulan lalu
                            </p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-6 card-hover animate-slide-up" style="animation-delay: 0.2s;">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-orange-100">
                                <i class="fas fa-users text-orange-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Pengguna Aktif</p>
                                <p class="text-2xl font-bold text-gray-900">1,234</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-xs text-green-600">
                                <i class="fas fa-arrow-up mr-1"></i> 5% dari bulan lalu
                            </p>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-6 card-hover animate-slide-up" style="animation-delay: 0.3s;">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-purple-100">
                                <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Pertumbuhan</p>
                                <p class="text-2xl font-bold text-gray-900">18.2%</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-xs text-green-600">
                                <i class="fas fa-arrow-up mr-1"></i> 2.3% dari bulan lalu
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Main Action Card -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl shadow-xl p-8 text-white animate-fade-in">
                        <h2 class="text-2xl font-bold mb-4">Kelola Data Penulis</h2>
                        <p class="mb-6 opacity-90">Tambahkan, edit, dan kelola data penulis dengan antarmuka yang intuitif dan mudah digunakan.</p>
                        <a href="/penulis" class="inline-flex items-center px-6 py-3 bg-white text-indigo-600 rounded-lg font-semibold transition-all duration-300 hover:bg-gray-100 hover:scale-105">
                            <i class="fas fa-arrow-right mr-2"></i> Mulai Kelola Penulis
                        </a>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-6 animate-fade-in" style="animation-delay: 0.2s;">
                        <h3 class="text-xl font-semibold mb-4">Aktivitas Terbaru</h3>
                        <div class="space-y-4">
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <div class="p-2 bg-green-100 rounded-full">
                                    <i class="fas fa-user-plus text-green-600"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium">Penulis baru ditambahkan</p>
                                    <p class="text-xs text-gray-500">2 menit yang lalu</p>
                                </div>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <div class="p-2 bg-blue-100 rounded-full">
                                    <i class="fas fa-edit text-blue-600"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium">Data penulis diperbarui</p>
                                    <p class="text-xs text-gray-500">1 jam yang lalu</p>
                                </div>
                            </div>
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <div class="p-2 bg-purple-100 rounded-full">
                                    <i class="fas fa-chart-line text-purple-600"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium">Laporan bulanan dihasilkan</p>
                                    <p class="text-xs text-gray-500">Hari ini</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-md p-6 mb-8 animate-fade-in">
                    <h3 class="text-xl font-semibold mb-6">Akses Cepat</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="/penulis/create" class="flex flex-col items-center p-4 bg-indigo-50 rounded-lg transition-all duration-300 hover:bg-indigo-100 hover:scale-105">
                            <div class="p-3 bg-indigo-100 rounded-full mb-2">
                                <i class="fas fa-plus text-indigo-600 text-xl"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Tambah Penulis</span>
                        </a>
                        
                        <a href="/penulis" class="flex flex-col items-center p-4 bg-green-50 rounded-lg transition-all duration-300 hover:bg-green-100 hover:scale-105">
                            <div class="p-3 bg-green-100 rounded-full mb-2">
                                <i class="fas fa-list text-green-600 text-xl"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Daftar Penulis</span>
                        </a>
                        
                        <a href="/about" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg transition-all duration-300 hover:bg-blue-100 hover:scale-105">
                            <div class="p-3 bg-blue-100 rounded-full mb-2">
                                <i class="fas fa-info-circle text-blue-600 text-xl"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Tentang Kami</span>
                        </a>
                        
                        <a href="/contact" class="flex flex-col items-center p-4 bg-purple-50 rounded-lg transition-all duration-300 hover:bg-purple-100 hover:scale-105">
                            <div class="p-3 bg-purple-100 rounded-full mb-2">
                                <i class="fas fa-envelope text-purple-600 text-xl"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700">Kontak</span>
                        </a>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-8 mt-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <h4 class="text-lg font-semibold mb-4">Sistem Manajemen Penulis</h4>
                        <p class="text-gray-400">Platform modern untuk mengelola data penulis dan karya tulis secara efisien.</p>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-4">Tautan Cepat</h4>
                        <ul class="space-y-2">
                            <li><a href="/home" class="text-gray-400 hover:text-white transition-colors">Home</a></li>
                            <li><a href="/penulis" class="text-gray-400 hover:text-white transition-colors">Penulis</a></li>
                            <li><a href="/about" class="text-gray-400 hover:text-white transition-colors">Tentang</a></li>
                            <li><a href="/contact" class="text-gray-400 hover:text-white transition-colors">Kontak</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold mb-4">Hubungi Kami</h4>
                        <p class="text-gray-400 mb-2"><i class="fas fa-envelope mr-2"></i> info@manajemenpenulis.com</p>
                        <p class="text-gray-400 mb-2"><i class="fas fa-phone mr-2"></i> +62 123 456 789</p>
                        <div class="flex space-x-4 mt-4">
                            <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-facebook text-lg"></i></a>
                            <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-twitter text-lg"></i></a>
                            <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-instagram text-lg"></i></a>
                            <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fab fa-linkedin text-lg"></i></a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400">
                    <p>&copy; 2024 Sistem Manajemen Penulis. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>

    <script>
        // Animasi scroll
        document.addEventListener('DOMContentLoaded', function() {
            // Typewriter effect
            setTimeout(() => {
                document.querySelector('.typewriter h2').style.borderRight = 'none';
            }, 3500);

            // Hover effects
            const cards = document.querySelectorAll('.card-hover');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-5px)';
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0)';
                });
            });

            // Notification bell animation
            const bell = document.querySelector('.fa-bell');
            setInterval(() => {
                bell.style.transform = 'rotate(10deg)';
                setTimeout(() => {
                    bell.style.transform = 'rotate(-10deg)';
                }, 300);
                setTimeout(() => {
                    bell.style.transform = 'rotate(0deg)';
                }, 600);
            }, 5000);
        });
    </script>
</body>

</html>