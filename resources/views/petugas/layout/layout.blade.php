<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('pamsimas.png') }}">
    <link rel="shortcut icon" href="{{ asset('pamsimas2.png') }}">

    <title>Pamsimas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ url('petugas/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <!--<html class="text-sm sm:text-base"> -->
    @include('petugas.layout.top_bar')
    <div class="page-container">
        @yield('content')
    </div>
    @include('petugas.layout.bottom_nav')


    <script>
        const navItems = document.querySelectorAll('.nav-item');
        const pages = document.querySelectorAll('.page');

        navItems.forEach(item => {
            item.addEventListener('click', () => {
                const target = item.getAttribute('data-target');

                // Aktifkan menu
                navItems.forEach(i => i.classList.remove('active'));
                item.classList.add('active');

                // Tampilkan konten yang sesuai
                pages.forEach(page => {
                    if (page.id === target) {
                        page.classList.remove('hidden');
                    } else {
                        page.classList.add('hidden');
                    }
                });
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @yield('scripts')
</body>

</html>
