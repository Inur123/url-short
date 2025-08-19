<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard URL Shortener</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Added QR code library -->
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <style>
        .notification-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            max-width: 400px;
            width: 100%;
        }

        .notification {
            position: relative;
            padding: 16px;
            padding-right: 40px;
            /* Space for close button */
            margin-bottom: 12px;
            border-radius: 6px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: flex-start;
        }

        .notification-close {
            position: absolute;
            top: 12px;
            right: 12px;
            background: none;
            border: none;
            cursor: pointer;
            color: inherit;
            opacity: 0.7;
            transition: opacity 0.2s;
        }

        .notification-close:hover {
            opacity: 1;
        }

        .notification-icon {
            margin-right: 12px;
            font-size: 18px;
            margin-top: 2px;
        }

        @media (max-width: 640px) {
            .notification-container {
                max-width: calc(100% - 40px);
                left: 20px;
                right: 20px;
            }
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <div class="notification-container space-y-3">
        @if ($errors->any())
            <div class="notification bg-red-50 text-red-700 border-l-4 border-red-500">
                <i class="notification-icon fas fa-exclamation-circle"></i>
                <div>
                    <p class="font-medium">Terjadi kesalahan!</p>
                    <ul class="mt-1 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button class="notification-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if (session('success'))
            <div class="notification bg-green-50 text-green-700 border-l-4 border-green-500">
                <i class="notification-icon fas fa-check-circle"></i>
                <div>
                    <p class="font-medium">Sukses!</p>
                    <p class="mt-1 text-sm">{{ session('success') }}</p>
                </div>
                <button class="notification-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif
    </div>
    <!-- Header -->
    <header class="bg-white shadow-sm border-b sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-14 sm:h-16">
                <div class="flex items-center">
                    <i class="fas fa-link text-blue-600 text-xl sm:text-2xl mr-2 sm:mr-3"></i>
                    <h1 class="text-lg sm:text-xl font-bold text-gray-900">URL Shortener</h1>
                </div>
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <span class="text-gray-600 text-sm sm:text-base hidden sm:inline"> {{ Auth::user()->name }}</span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 sm:px-4 rounded-lg text-xs sm:text-sm flex items-center">
                            <i class="fas fa-sign-out-alt mr-1 sm:mr-2"></i>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8">
        <!-- Stats Cards -->
        <!-- Added QR code stats -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-6 mb-6 sm:mb-8">
            <div class="bg-white rounded-lg shadow p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center">
                    <div class="p-2 sm:p-3 rounded-full bg-blue-100 text-blue-600 mb-2 sm:mb-0 self-start">
                        <i class="fas fa-link text-sm sm:text-xl"></i>
                    </div>
                    <div class="sm:ml-4">
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Total URL</p>
                        <p class="text-lg sm:text-2xl font-bold text-gray-900">1,234</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center">
                    <div class="p-2 sm:p-3 rounded-full bg-purple-100 text-purple-600 mb-2 sm:mb-0 self-start">
                        <i class="fas fa-qrcode text-sm sm:text-xl"></i>
                    </div>
                    <div class="sm:ml-4">
                        <p class="text-xs sm:text-sm font-medium text-gray-600">QR Code</p>
                        <p class="text-lg sm:text-2xl font-bold text-gray-900">456</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center">
                    <div class="p-2 sm:p-3 rounded-full bg-green-100 text-green-600 mb-2 sm:mb-0 self-start">
                        <i class="fas fa-mouse-pointer text-sm sm:text-xl"></i>
                    </div>
                    <div class="sm:ml-4">
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Total Klik</p>
                        <p class="text-lg sm:text-2xl font-bold text-gray-900">45,678</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center">
                    <div class="p-2 sm:p-3 rounded-full bg-yellow-100 text-yellow-600 mb-2 sm:mb-0 self-start">
                        <i class="fas fa-calendar-day text-sm sm:text-xl"></i>
                    </div>
                    <div class="sm:ml-4">
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Hari Ini</p>
                        <p class="text-lg sm:text-2xl font-bold text-gray-900">89</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center">
                    <div class="p-2 sm:p-3 rounded-full bg-indigo-100 text-indigo-600 mb-2 sm:mb-0 self-start">
                        <i class="fas fa-chart-line text-sm sm:text-xl"></i>
                    </div>
                    <div class="sm:ml-4">
                        <p class="text-xs sm:text-sm font-medium text-gray-600">Rata-rata/Hari</p>
                        <p class="text-lg sm:text-2xl font-bold text-gray-900">156</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Short URL Form -->
        <!-- Removed mode toggle, simplified to URL shortening only -->
        <div class="bg-white rounded-lg shadow mb-6 sm:mb-8">
            <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200">
                <h2 class="text-base sm:text-lg font-semibold text-gray-900">Buat URL Pendek</h2>
            </div>
            <div class="p-4 sm:p-6">
                <form class="space-y-4" id="mainForm">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">URL Asli</label>
                            <input type="url" id="originalUrl"
                                placeholder="https://forms.google.com/d/1234567890/viewform"
                                class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Custom Alias (Opsional)</label>
                            <input type="text" id="customAlias" placeholder="linkpendaftaran"
                                class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (Opsional)</label>
                        <input type="text" id="description" placeholder="Form Pendaftaran Event 2024"
                            class="w-full px-3 sm:px-4 py-2 sm:py-3 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 sm:px-6 py-2 sm:py-3 rounded-lg font-medium text-sm sm:text-base">
                            <i class="fas fa-plus mr-2"></i>Buat URL Pendek
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- URL List -->
        <div class="bg-white rounded-lg shadow">
            <div
                class="px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0">
                <h2 class="text-base sm:text-lg font-semibold text-gray-900">Daftar URL Pendek</h2>
                <div class="flex space-x-2">
                    <input type="text" placeholder="Cari URL..."
                        class="flex-1 sm:flex-none px-3 sm:px-4 py-2 text-sm sm:text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <button class="bg-gray-100 hover:bg-gray-200 px-3 sm:px-4 py-2 rounded-lg">
                        <i class="fas fa-search text-sm sm:text-base"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Card View -->
            <div class="block lg:hidden">
                <div class="divide-y divide-gray-200">
                    <div class="p-4 hover:bg-gray-50">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span
                                    class="text-blue-600 font-medium text-sm truncate flex-1 mr-2">yourdomain.com/linkpendaftaran</span>
                                <button class="text-gray-400 hover:text-gray-600 p-1"
                                    onclick="copyToClipboard('yourdomain.com/linkpendaftaran')">
                                    <i class="fas fa-copy text-sm"></i>
                                </button>
                            </div>
                            <div class="text-xs text-gray-600 truncate">
                                https://forms.google.com/d/1234567890/viewform
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <span
                                        class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        1,234 klik
                                    </span>
                                    <span class="text-xs text-gray-500">15 Jan 2024</span>
                                </div>
                                <div class="flex space-x-3">
                                    <button class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-chart-bar text-sm"></i>
                                    </button>
                                    <!-- Added QR code generation button -->
                                    <button class="text-purple-600 hover:text-purple-900"
                                        onclick="openQRModal('yourdomain.com/linkpendaftaran')"
                                        title="Generate QR Code">
                                        <i class="fas fa-qrcode text-sm"></i>
                                    </button>
                                    <button class="text-green-600 hover:text-green-900">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 hover:bg-gray-50">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span
                                    class="text-blue-600 font-medium text-sm truncate flex-1 mr-2">yourdomain.com/abc123</span>
                                <button class="text-gray-400 hover:text-gray-600 p-1"
                                    onclick="copyToClipboard('yourdomain.com/abc123')">
                                    <i class="fas fa-copy text-sm"></i>
                                </button>
                            </div>
                            <div class="text-xs text-gray-600 truncate">
                                https://www.youtube.com/watch?v=dQw4w9WgXcQ
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <span
                                        class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        89 klik
                                    </span>
                                    <span class="text-xs text-gray-500">10 Jan 2024</span>
                                </div>
                                <div class="flex space-x-3">
                                    <button class="text-blue-600 hover:text-blue-900">
                                        <i class="fas fa-chart-bar text-sm"></i>
                                    </button>
                                    <!-- Added QR code generation button -->
                                    <button class="text-purple-600 hover:text-purple-900"
                                        onclick="openQRModal('yourdomain.com/abc123')" title="Generate QR Code">
                                        <i class="fas fa-qrcode text-sm"></i>
                                    </button>
                                    <button class="text-green-600 hover:text-green-900">
                                        <i class="fas fa-edit text-sm"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Desktop Table View -->
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                URL Pendek</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                URL Asli</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Klik</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Dibuat</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="text-blue-600 font-medium">yourdomain.com/linkpendaftaran</span>
                                    <button class="ml-2 text-gray-400 hover:text-gray-600"
                                        onclick="copyToClipboard('yourdomain.com/linkpendaftaran')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 truncate max-w-xs">
                                    https://forms.google.com/d/1234567890/viewform
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    1,234 klik
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                15 Jan 2024
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button class="text-blue-600 hover:text-blue-900" title="Statistik">
                                        <i class="fas fa-chart-bar"></i>
                                    </button>
                                    <!-- Added QR code generation button -->
                                    <button class="text-purple-600 hover:text-purple-900"
                                        onclick="openQRModal('yourdomain.com/linkpendaftaran')"
                                        title="Generate QR Code">
                                        <i class="fas fa-qrcode"></i>
                                    </button>
                                    <button class="text-green-600 hover:text-green-900" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-900" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="text-blue-600 font-medium">yourdomain.com/abc123</span>
                                    <button class="ml-2 text-gray-400 hover:text-gray-600"
                                        onclick="copyToClipboard('yourdomain.com/abc123')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 truncate max-w-xs">
                                    https://www.youtube.com/watch?v=dQw4w9WgXcQ
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    89 klik
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                10 Jan 2024
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button class="text-blue-600 hover:text-blue-900" title="Statistik">
                                        <i class="fas fa-chart-bar"></i>
                                    </button>
                                    <!-- Added QR code generation button -->
                                    <button class="text-purple-600 hover:text-purple-900"
                                        onclick="openQRModal('yourdomain.com/abc123')" title="Generate QR Code">
                                        <i class="fas fa-qrcode"></i>
                                    </button>
                                    <button class="text-green-600 hover:text-green-900" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-600 hover:text-red-900" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <!-- Made pagination responsive with better mobile layout -->
            <div
                class="px-4 sm:px-6 py-3 sm:py-4 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0">
                <div class="text-xs sm:text-sm text-gray-700 text-center sm:text-left">
                    Menampilkan <span class="font-medium">1</span> sampai <span class="font-medium">10</span> dari
                    <span class="font-medium">97</span> hasil
                </div>
                <div class="flex justify-center sm:justify-end space-x-1 sm:space-x-2">
                    <button
                        class="px-2 sm:px-3 py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Sebelumnya
                    </button>
                    <button
                        class="px-2 sm:px-3 py-2 text-xs sm:text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700">
                        1
                    </button>
                    <button
                        class="px-2 sm:px-3 py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        2
                    </button>
                    <button
                        class="px-2 sm:px-3 py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        3
                    </button>
                    <button
                        class="px-2 sm:px-3 py-2 text-xs sm:text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Selanjutnya
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Added QR Code Customization Modal -->
    <div id="qrModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-screen overflow-y-auto">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900">Generate QR Code</h3>
                    <button onclick="closeQRModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="p-6">
                    <div class="space-y-6">
                        <!-- URL Info -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">URL yang akan
                                di-generate</label>
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <span id="qrModalUrl" class="text-blue-600 font-medium"></span>
                            </div>
                        </div>

                        <!-- QR Code Customization -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Ukuran QR Code</label>
                                    <select id="modalQrSize" onchange="updateQRPreview()"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="200">200x200 px</option>
                                        <option value="300" selected>300x300 px</option>
                                        <option value="400">400x400 px</option>
                                        <option value="500">500x500 px</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Warna QR Code</label>
                                    <input type="color" id="modalQrForeground" value="#000000"
                                        onchange="updateQRPreview()"
                                        class="w-full h-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Warna
                                        Background</label>
                                    <input type="color" id="modalQrBackground" value="#ffffff"
                                        onchange="updateQRPreview()"
                                        class="w-full h-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Logo di Tengah
                                        (Opsional)</label>
                                    <input type="file" id="modalQrLogo" accept="image/*"
                                        onchange="updateQRPreview()"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <p class="text-xs text-gray-500 mt-1">Upload logo PNG/JPG (max 100KB)</p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Preview QR Code</label>
                                <div class="flex justify-center p-4 bg-gray-50 rounded-lg">
                                    <canvas id="modalQrCanvas"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-3 sm:justify-end">
                            <button onclick="closeQRModal()"
                                class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                Batal
                            </button>
                            <button onclick="downloadQRCode()"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                <i class="fas fa-download mr-2"></i>Download QR Code
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- QR Code Library -->
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>

    <script>
        let currentUrl = '';

        function openQRModal(url) {
            currentUrl = url;
            document.getElementById('qrModalUrl').textContent = url;
            document.getElementById('qrModal').classList.remove('hidden');
            updateQRPreview();
        }

        function closeQRModal() {
            document.getElementById('qrModal').classList.add('hidden');
            currentUrl = '';
        }

        function updateQRPreview() {
            if (!currentUrl) return;

            const canvas = document.getElementById('modalQrCanvas');
            const size = parseInt(document.getElementById('modalQrSize').value);
            const foreground = document.getElementById('modalQrForeground').value;
            const background = document.getElementById('modalQrBackground').value;
            const logoFile = document.getElementById('modalQrLogo').files[0];

            const options = {
                width: size,
                height: size,
                color: {
                    dark: foreground,
                    light: background
                },
                margin: 2
            };

            QRCode.toCanvas(canvas, currentUrl, options, function(error) {
                if (error) {
                    console.error('Error generating QR code:', error);
                    return;
                }

                // Add logo if uploaded
                if (logoFile) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = new Image();
                        img.onload = function() {
                            const ctx = canvas.getContext('2d');
                            const logoSize = size * 0.2; // 20% of QR code size
                            const x = (size - logoSize) / 2;
                            const y = (size - logoSize) / 2;

                            // Draw white background for logo
                            ctx.fillStyle = 'white';
                            ctx.fillRect(x - 5, y - 5, logoSize + 10, logoSize + 10);

                            // Draw logo
                            ctx.drawImage(img, x, y, logoSize, logoSize);
                        };
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(logoFile);
                }
            });
        }

        function downloadQRCode() {
            const canvas = document.getElementById('modalQrCanvas');
            const link = document.createElement('a');
            link.download = `qrcode-${currentUrl.replace(/[^a-zA-Z0-9]/g, '_')}.png`;
            link.href = canvas.toDataURL();
            link.click();

            // Show success message
            showToast('QR Code berhasil didownload!', 'success');
        }

        let currentMode = 'url';

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                showToast('URL berhasil disalin!', 'success');
            });
        }

        function showToast(message, type = 'success') {
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
            toast.className = `fixed top-4 right-4 ${bgColor} text-white px-4 py-2 rounded-lg shadow-lg z-50 text-sm`;
            toast.textContent = message;
            document.body.appendChild(toast);

            setTimeout(() => {
                document.body.removeChild(toast);
            }, 3000);
        }

        // Form submission handler
        document.getElementById('mainForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const url = document.getElementById('originalUrl').value;
            if (!url) {
                showToast('Masukkan URL terlebih dahulu!', 'error');
                return;
            }

            // Handle URL shortening
            showToast('URL pendek berhasil dibuat!', 'success');

            // Reset form
            this.reset();
        });
        document.querySelectorAll('.notification').forEach(notification => {
            // Manual close
            const closeButton = notification.querySelector('.notification-close');
            if (closeButton) {
                closeButton.addEventListener('click', function() {
                    notification.remove();
                });
            }

            // Auto-close after 3 seconds
            setTimeout(() => {
                notification.style.transition = 'opacity 0.5s ease';
                notification.style.opacity = '0';

                // Remove the element after the fade out completes
                setTimeout(() => {
                    notification.remove();
                }, 500);
            }, 3000);
        });
    </script>
</body>

</html>
