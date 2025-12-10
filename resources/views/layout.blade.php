<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Lelang')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auction-theme.css') }}">
</head>
<body>
    <!-- Header/Navigation -->
    <header class="header">
        <div class="nav-container">
            <a href="{{ route('dashboard') }}" class="nav-logo">LelangKu</a>
            <ul class="nav-menu">
                <li><a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('auctions') }}" class="nav-link {{ request()->routeIs('auctions') ? 'active' : '' }}">Lelang</a></li>
                <li><a href="{{ route('items') }}" class="nav-link {{ request()->routeIs('items') ? 'active' : '' }}">Barang</a></li>
                <li><a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">Profil</a></li>
            </ul>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- JavaScript for countdown timers -->
    <script>
        // Function to update countdown timers
        function updateCountdown() {
            const countdownElements = document.querySelectorAll('.countdown-timer');
            
            countdownElements.forEach(element => {
                const endTime = element.getAttribute('data-end-time');
                const endDateTime = new Date(endTime).getTime();
                const now = new Date().getTime();
                const timeLeft = endDateTime - now;

                if (timeLeft > 0) {
                    const days = Math.floor(timeLeft / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((timeLeft % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((timeLeft % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

                    element.innerHTML = `${days}h ${hours}j ${minutes}m ${seconds}d`;
                } else {
                    element.innerHTML = 'SELESAI';
                    element.style.color = 'var(--auction-danger)';
                }
            });
        }

        // Update countdown every second
        setInterval(updateCountdown, 1000);
        // Run once on page load
        updateCountdown();
    </script>
</body>
</html>