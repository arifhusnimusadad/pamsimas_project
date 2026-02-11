<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - PAMSIMAS Kampung Galeong</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('pamsimas.png') }}">
    <link rel="shortcut icon" href="{{ asset('pamsimas2.png') }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <style>
        .bg-glass {
            background-color: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center bg-cyan-100">
    @include('components.succes-modal')
    <div class="w-full max-w-4xl mx-auto bg-white rounded-3xl shadow-lg overflow-hidden flex flex-col md:flex-row">

        <!-- Left Side -->
        <div class="md:w-1/2 h-64 md:h-auto relative">
            <img src="{{ asset('pams.jpeg') }}" alt="PAMSIMAS Background" class="w-full h-full object-cover" />
            <!-- Icon Air -->
            <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-40">
                <i class="fas fa-tint text-white text-6xl"></i>
            </div>
        </div>

        <!-- Right Side -->
        <div class="md:w-1/2 p-10 bg-glass flex flex-col justify-center">
            <h2 class="text-3xl font-bold text-green-800 mb-2">Welcome!</h2>
            <p class="text-sm text-gray-700 mb-6 italic">Selamat datang di Website PAMSIMAS <strong>Kampung
                    Galeong</strong></p>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Email Input -->
                <div class="relative">
                    <input type="email" name="email" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 pl-10 focus:ring-2 focus:ring-green-400"
                        placeholder="Email" />
                    <i class="fas fa-envelope absolute left-3 top-2.5 text-gray-400"></i>
                </div>

                <!-- Password Input -->
                <div class="relative">
                    <input type="password" name="password" id="password" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 pl-10 pr-10 focus:ring-2 focus:ring-green-400"
                        placeholder="Password" />
                    <i class="fas fa-lock absolute left-3 top-2.5 text-gray-400"></i>
                    <span onclick="togglePassword()" class="absolute right-3 top-2.5 cursor-pointer text-gray-500">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </span>
                </div>

                <!-- Login Button -->
                <button type="submit"
                    class="w-full bg-green-600 text-white py-2 rounded-md hover:bg-green-700 transition">
                    <i class="fas fa-sign-in-alt mr-1"></i> LOGIN
                </button>
            </form>

            <!-- CS Help -->
            <div class="mt-5 text-center">
                <a href="https://wa.me/6281234567890" target="_blank"
                    class="inline-flex items-center text-green-700 hover:underline text-sm">
                    <i class="fas fa-headset mr-2"></i> Perlu Bantuan?
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Error -->
    @if (session('error'))
        <div id="errorModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-60 z-50">
            <div class="bg-white rounded-xl p-6 max-w-sm w-full shadow-lg text-center">
                <h2 class="text-xl font-semibold text-red-600 mb-4">
                    <i class="fas fa-exclamation-circle mr-2"></i>Login Gagal
                </h2>
                <p class="text-gray-700 mb-4">{{ session('error') }}</p>
                <button onclick="closeModal()" class="mt-2 px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Tutup
                </button>
            </div>
        </div>
    @endif

    <script>
        function togglePassword() {
            const input = document.getElementById("password");
            const eyeIcon = document.getElementById("eyeIcon");
            if (input.type === "password") {
                input.type = "text";
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        function closeModal() {
            document.getElementById("errorModal").style.display = "none";
        }
    </script>
</body>

</html>
