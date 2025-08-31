<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Daftar Penulis - Manajemen Penulis</title>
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
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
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
        
        .action-btn {
            transition: all 0.2s ease;
        }
        
        .action-btn:hover {
            transform: scale(1.15);
        }
        
        .empty-state {
            transition: all 0.3s ease;
        }
        
        .empty-state:hover {
            transform: scale(1.02);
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
                                <a href="/penulis" aria-current="page" class="rounded-md bg-white/20 px-3 py-2 text-sm font-medium text-white backdrop-blur-sm">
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
                            Manajemen Penulis
                        </h1>
                        <p class="mt-2 text-gray-600">Kelola data penulis dengan mudah dan efisien</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('penulis.create') }}" class="inline-flex items-center px-5 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg font-semibold transition-all duration-300 hover:from-indigo-700 hover:to-purple-700 hover:shadow-lg hover:scale-105">
                            <i class="fas fa-plus-circle mr-2"></i> Tambah Penulis Baru
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main>
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <!-- Search and Filter Section -->
                <div class="bg-white rounded-xl shadow-md p-6 mb-6 animate-slide-up">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                                <input type="text" id="searchInput" placeholder="Cari penulis berdasarkan nama, email, atau nomor WA..." 
                                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-300">
                            </div>
                        </div>
                        <div>
                            <select id="sortSelect" class="block w-full px-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-300">
                                <option value="">Urutkan berdasarkan</option>
                                <option value="name_asc">Nama A-Z</option>
                                <option value="name_desc">Nama Z-A</option>
                                <option value="newest">Terbaru</option>
                                <option value="oldest">Terlama</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Stats Overview -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl p-4 shadow-lg card-hover">
                        <div class="flex items-center">
                            <div class="p-2 bg-white/20 rounded-full">
                                <i class="fas fa-users text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm">Total Penulis</p>
                                <p class="text-2xl font-bold">{{ $penulis->count() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl p-4 shadow-lg card-hover">
                        <div class="flex items-center">
                            <div class="p-2 bg-white/20 rounded-full">
                                <i class="fas fa-check-circle text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm">Aktif</p>
                                <p class="text-2xl font-bold">{{ $penulis->count() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl p-4 shadow-lg card-hover">
                        <div class="flex items-center">
                            <div class="p-2 bg-white/20 rounded-full">
                                <i class="fas fa-envelope text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm">Email Terverifikasi</p>
                                <p class="text-2xl font-bold">{{ $penulis->count() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl p-4 shadow-lg card-hover">
                        <div class="flex items-center">
                            <div class="p-2 bg-white/20 rounded-full">
                                <i class="fas fa-clock text-xl"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm">Ditambahkan Bulan Ini</p>
                                <p class="text-2xl font-bold">3</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Authors Table -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden animate-slide-up" style="animation-delay: 0.2s;">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-600 uppercase text-sm">
                                    <th class="py-4 px-6 text-left font-semibold">Penulis</th>
                                    <th class="py-4 px-6 text-left font-semibold">Kontak</th>
                                    <th class="py-4 px-6 text-center font-semibold">Bergabung</th>
                                    <th class="py-4 px-6 text-center font-semibold">Status</th>
                                    <th class="py-4 px-6 text-center font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                                @forelse($penulis as $item)
                                <tr class="border-b border-gray-100 hover:bg-indigo-50/30 transition-all duration-200 transform hover:scale-[1.002]">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                                <span class="text-indigo-600 font-semibold">{{ substr($item->nama_penulis, 0, 1) }}</span>
                                            </div>
                                            <div class="ml-4">
                                                <div class="font-medium text-gray-900">{{ $item->nama_penulis }}</div>
                                                <div class="text-sm text-gray-500">ID: {{ $item->id_penulis }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex flex-col">
                                            <div class="flex items-center text-sm">
                                                <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                                <span class="truncate max-w-xs">{{ $item->email }}</span>
                                            </div>
                                            <div class="flex items-center text-sm mt-1">
                                                <i class="fas fa-phone text-gray-400 mr-2"></i>
                                                <span>{{ $item->nomor_wa }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <div class="text-sm font-medium">{{ $item->create_at->format('d M Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->create_at->format('H:i') }}</div>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Aktif
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <div class="flex justify-center space-x-3">
                                            <a href="{{ route('penulis.show', $item->id_penulis) }}" 
                                               class="action-btn text-blue-600 hover:text-blue-800 transition-colors"
                                               title="Lihat Detail">
                                                <i class="fas fa-eye text-lg"></i>
                                            </a>
                                            <a href="{{ route('penulis.edit', $item->id_penulis) }}" 
                                               class="action-btn text-green-600 hover:text-green-800 transition-colors"
                                               title="Edit">
                                                <i class="fas fa-edit text-lg"></i>
                                            </a>
                                            <form action="{{ route('penulis.destroy', $item->id_penulis) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="action-btn text-red-600 hover:text-red-800 transition-colors"
                                                        title="Hapus"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus penulis ini?')">
                                                    <i class="fas fa-trash text-lg"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-12 px-6 text-center">
                                        <div class="empty-state inline-block p-6 bg-gray-50 rounded-lg max-w-md">
                                            <div class="flex justify-center mb-4">
                                                <i class="fas fa-users text-4xl text-gray-300"></i>
                                            </div>
                                            <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum ada penulis</h3>
                                            <p class="text-gray-500 mb-4">Mulai dengan menambahkan penulis pertama Anda</p>
                                            <a href="{{ route('penulis.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                                                <i class="fas fa-plus mr-2"></i> Tambah Penulis
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination (jika ada) -->
                    @if($penulis->hasPages())
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-700">
                                Menampilkan {{ $penulis->firstItem() }} hingga {{ $penulis->lastItem() }} dari {{ $penulis->total() }} hasil
                            </div>
                            <div class="flex space-x-2">
                                @if($penulis->onFirstPage())
                                <span class="px-3 py-1 rounded bg-gray-200 text-gray-500">Sebelumnya</span>
                                @else
                                <a href="{{ $penulis->previousPageUrl() }}" class="px-3 py-1 rounded bg-indigo-100 text-indigo-700 hover:bg-indigo-200 transition-colors">Sebelumnya</a>
                                @endif
                                
                                @if($penulis->hasMorePages())
                                <a href="{{ $penulis->nextPageUrl() }}" class="px-3 py-1 rounded bg-indigo-100 text-indigo-700 hover:bg-indigo-200 transition-colors">Selanjutnya</a>
                                @else
                                <span class="px-3 py-1 rounded bg-gray-200 text-gray-500">Selanjutnya</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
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
            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const tableRows = document.querySelectorAll('tbody tr');
            
            searchInput.addEventListener('input', function() {
                const searchText = this.value.toLowerCase();
                
                tableRows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchText)) {
                        row.style.display = '';
                        row.classList.add('animate-fade-in');
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
            
            // Sort functionality
            const sortSelect = document.getElementById('sortSelect');
            sortSelect.addEventListener('change', function() {
                // Implementasi sorting bisa ditambahkan di sini
                // Untuk sekarang kita hanya menunjukkan feedback visual
                const rows = Array.from(tableRows).filter(row => row.style.display !== 'none');
                
                rows.forEach(row => {
                    row.classList.add('animate-fade-in');
                });
            });
            
            // Hover effects for action buttons
            const actionButtons = document.querySelectorAll('.action-btn');
            actionButtons.forEach(btn => {
                btn.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.2)';
                });
                btn.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            });
        });
    </script>
</body>

</html>