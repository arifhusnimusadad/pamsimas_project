@if (session('success'))
    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col items-center animate-fade-in relative">
            <!-- Tombol Close -->
            <button onclick="closeSuccessModal()"
                class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 text-xl">&times;</button>

            <!-- Icon Ceklis -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-green-500 mb-4 animate-ping-slow" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>

            <!-- Pesan -->
            <h2 class="text-xl font-semibold text-gray-800 text-center mb-2">Berhasil!</h2>
            <p class="text-gray-600 text-center">{{ session('success') }}</p>
        </div>
    </div>

    <!-- Script Auto Close -->
    <script>
        function closeSuccessModal() {
            document.getElementById('successModal').style.display = 'none';
        }

        setTimeout(function() {
            closeSuccessModal();
        }, 2000);
    </script>

    <!-- Animasi Tailwind -->
    <style>
        .animate-fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-ping-slow {
            animation: pingSlow 1.5s infinite;
        }

        @keyframes pingSlow {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.7;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>
@endif
