<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pamsimas</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('pamsimas.png') }}">
    <link rel="shortcut icon" href="{{ asset('pamsimas2.png') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ url('pelanggan/style.css') }}">

</head>

<body>

    @include('pelanggan.layout.top_bar')
    <div class="page-container">
        @yield('content')
    </div>
    @include('pelanggan.layout.bottom_nav')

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
    <script src="https://cdn.tailwindcss.com"></script>

</body>

</html>
