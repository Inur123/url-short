<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Masuk - LinkPendek</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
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

<body class="bg-gray-50 min-h-screen flex items-center justify-center">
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
    <!-- Card Container -->
    <div class="w-full max-w-md mx-4">

        <!-- Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Card Content -->
            <div class="p-8">
                <div class="text-center">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">
                        Masuk ke Akun Anda
                    </h2>
                    <p class="text-gray-600">
                        Kelola semua link pendek Anda dalam satu tempat
                    </p>
                </div>

                <!-- Login Form -->
                <form action="{{ route('login') }}" method="POST" class="mt-8 space-y-6">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                Email
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400"></i>
                                </div>
                                <input id="email" name="email" type="email" required
                                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="nama@email.com" value="{{ old('email') }}" />
                            </div>
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                Password
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input id="password" name="password" type="password" required
                                    class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    placeholder="Masukkan password" />
                                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center"
                                    onclick="togglePassword()">
                                    <i id="toggleIcon" class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember" name="remember" type="checkbox"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" />
                            <label for="remember" class="ml-2 block text-sm text-gray-700">
                                Ingat saya
                            </label>
                        </div>
                    </div>

                    <button type="submit" id="loginButton"
                        class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors"
                        onclick="showLoading()">
                        <i class="fas fa-sign-in-alt mr-2" id="loginIcon"></i>
                        <span id="loginText">Masuk</span>
                    </button>
                </form>

            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("password");
            const toggleIcon = document.getElementById("toggleIcon");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
            }
        }
    </script>
    <script>
        function showLoading(event) {
            // Mencegah form submit jika validasi gagal
            const form = event.target.closest('form');
            if (!form.checkValidity()) {
                return;
            }

            // Dapatkan elemen-elemen yang diperlukan
            const button = document.getElementById("loginButton");
            const icon = document.getElementById("loginIcon");
            const text = document.getElementById("loginText");

            // Nonaktifkan tombol sementara
            button.disabled = true;

            // Ganti ikon dengan spinner loading
            icon.classList.remove("fa-sign-in-alt");
            icon.classList.add("fa-spinner", "fa-spin");

            // Ganti teks
            text.textContent = "Memproses...";
        }

        // Tambahkan event listener untuk form submit
        document.querySelector('form').addEventListener('submit', function(e) {
            // Biarkan form submit secara normal setelah loading ditampilkan
            showLoading(e);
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
