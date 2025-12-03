<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Auction Dashboard - {{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            :root {
                --primary-gold: #D4AF37;
                --primary-dark: #0a0a0a;
                --secondary-dark: #1a1a1a;
                --accent-orange: #FF6B35;
                --text-light: #f5f5f5;
                --text-muted: #a0a0a0;
                --card-bg: #1a1a1a;
                --border-color: #2a2a2a;
            }

            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #0f0f0f 100%);
                color: var(--text-light);
                min-height: 100vh;
                overflow-x: hidden;
            }

            /* Animated Background */
            body::before {
                content: '';
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: 
                    radial-gradient(circle at 20% 50%, rgba(212, 175, 55, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 80%, rgba(255, 107, 53, 0.1) 0%, transparent 50%);
                pointer-events: none;
                z-index: 0;
            }

            .container {
                max-width: 1400px;
                margin: 0 auto;
                padding: 0 2rem;
                position: relative;
                z-index: 1;
            }

            /* Header */
            header {
                padding: 1.5rem 0;
                border-bottom: 1px solid var(--border-color);
                background: rgba(10, 10, 10, 0.8);
                backdrop-filter: blur(10px);
                position: sticky;
                top: 0;
                z-index: 100;
            }

            header .container {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .logo {
                font-size: 1.5rem;
                font-weight: 800;
                background: linear-gradient(135deg, var(--primary-gold), var(--accent-orange));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            nav {
                display: flex;
                gap: 1rem;
            }

            nav a {
                padding: 0.5rem 1.5rem;
                border-radius: 0.5rem;
                text-decoration: none;
                color: var(--text-light);
                font-weight: 500;
                transition: all 0.3s ease;
                border: 1px solid transparent;
            }

            nav a:hover {
                border-color: var(--primary-gold);
                background: rgba(212, 175, 55, 0.1);
            }

            nav a.primary {
                background: linear-gradient(135deg, var(--primary-gold), var(--accent-orange));
                color: var(--primary-dark);
                border: none;
            }

            nav a.primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
            }

            /* Hero Section */
            .hero {
                padding: 5rem 0;
                text-align: center;
            }

            .hero h1 {
                font-size: 4rem;
                font-weight: 800;
                margin-bottom: 1rem;
                background: linear-gradient(135deg, var(--primary-gold), var(--accent-orange), var(--primary-gold));
                background-size: 200% 200%;
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                animation: gradientShift 5s ease infinite;
            }

            @keyframes gradientShift {
                0%, 100% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
            }

            .hero p {
                font-size: 1.25rem;
                color: var(--text-muted);
                margin-bottom: 2rem;
                max-width: 600px;
                margin-left: auto;
                margin-right: auto;
            }

            .hero-cta {
                display: flex;
                gap: 1rem;
                justify-content: center;
                flex-wrap: wrap;
            }

            .btn {
                padding: 1rem 2rem;
                border-radius: 0.75rem;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
                border: none;
                cursor: pointer;
                font-size: 1rem;
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--primary-gold), var(--accent-orange));
                color: var(--primary-dark);
            }

            .btn-primary:hover {
                transform: translateY(-3px);
                box-shadow: 0 15px 40px rgba(212, 175, 55, 0.4);
            }

            .btn-secondary {
                background: transparent;
                color: var(--text-light);
                border: 2px solid var(--primary-gold);
            }

            .btn-secondary:hover {
                background: rgba(212, 175, 55, 0.1);
            }

            /* Statistics Section */
            .stats {
                padding: 4rem 0;
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 2rem;
            }

            .stat-card {
                background: var(--card-bg);
                border: 1px solid var(--border-color);
                border-radius: 1rem;
                padding: 2rem;
                position: relative;
                overflow: hidden;
                transition: all 0.3s ease;
            }

            .stat-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 4px;
                background: linear-gradient(90deg, var(--primary-gold), var(--accent-orange));
            }

            .stat-card:hover {
                transform: translateY(-5px);
                border-color: var(--primary-gold);
                box-shadow: 0 20px 50px rgba(212, 175, 55, 0.2);
            }

            .stat-icon {
                font-size: 2.5rem;
                margin-bottom: 1rem;
            }

            .stat-value {
                font-size: 2.5rem;
                font-weight: 800;
                color: var(--primary-gold);
                margin-bottom: 0.5rem;
            }

            .stat-label {
                color: var(--text-muted);
                font-size: 1rem;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            /* Auctions Section */
            .auctions {
                padding: 4rem 0;
            }

            .section-header {
                text-align: center;
                margin-bottom: 3rem;
            }

            .section-header h2 {
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 1rem;
            }

            .section-header p {
                color: var(--text-muted);
                font-size: 1.1rem;
            }

            .auctions-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
                gap: 2rem;
            }

            .auction-card {
                background: var(--card-bg);
                border: 1px solid var(--border-color);
                border-radius: 1rem;
                overflow: hidden;
                transition: all 0.3s ease;
                cursor: pointer;
            }

            .auction-card:hover {
                transform: translateY(-8px);
                border-color: var(--primary-gold);
                box-shadow: 0 25px 60px rgba(212, 175, 55, 0.25);
            }

            .auction-image {
                width: 100%;
                height: 200px;
                background: linear-gradient(135deg, #2a2a2a, #1a1a1a);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 4rem;
                position: relative;
                overflow: hidden;
            }

            .auction-image::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, rgba(212, 175, 55, 0.2), rgba(255, 107, 53, 0.2));
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .auction-card:hover .auction-image::after {
                opacity: 1;
            }

            .auction-content {
                padding: 1.5rem;
            }

            .auction-title {
                font-size: 1.25rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
            }

            .auction-meta {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 1rem;
                padding-bottom: 1rem;
                border-bottom: 1px solid var(--border-color);
            }

            .current-bid {
                display: flex;
                flex-direction: column;
            }

            .bid-label {
                font-size: 0.75rem;
                color: var(--text-muted);
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .bid-amount {
                font-size: 1.5rem;
                font-weight: 700;
                color: var(--primary-gold);
            }

            .countdown {
                display: flex;
                flex-direction: column;
                align-items: flex-end;
            }

            .countdown-label {
                font-size: 0.75rem;
                color: var(--text-muted);
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .countdown-time {
                font-size: 1.25rem;
                font-weight: 600;
                color: var(--accent-orange);
            }

            .auction-btn {
                width: 100%;
                padding: 0.75rem;
                background: linear-gradient(135deg, var(--primary-gold), var(--accent-orange));
                color: var(--primary-dark);
                border: none;
                border-radius: 0.5rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .auction-btn:hover {
                transform: scale(1.02);
                box-shadow: 0 10px 25px rgba(212, 175, 55, 0.3);
            }

            /* Footer */
            footer {
                padding: 3rem 0;
                text-align: center;
                border-top: 1px solid var(--border-color);
                margin-top: 4rem;
            }

            footer p {
                color: var(--text-muted);
            }

            /* Responsive */
            @media (max-width: 768px) {
                .hero h1 {
                    font-size: 2.5rem;
                }

                .hero p {
                    font-size: 1rem;
                }

                .stats-grid {
                    grid-template-columns: 1fr;
                }

                .auctions-grid {
                    grid-template-columns: 1fr;
                }

                .container {
                    padding: 0 1rem;
                }
            }
        </style>
    </head>
    <body>
        <!-- Header -->
        <header>
            <div class="container">
                <div class="logo">🏆 AUCTION</div>
                @if (Route::has('login'))
                    <nav>
                        @auth
                            <a href="{{ url('/dashboard') }}" class="primary">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="primary">Register</a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </div>
        </header>

        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <h1>Auction Dashboard</h1>
                <p>Temukan barang impian Anda atau jual koleksi berharga melalui platform lelang terpercaya kami</p>
                <div class="hero-cta">
                    <a href="#auctions" class="btn btn-primary">Jelajahi Lelang</a>
                    <a href="#" class="btn btn-secondary">Cara Kerja</a>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="stats">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">🔥</div>
                        <div class="stat-value">24</div>
                        <div class="stat-label">Lelang Aktif</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-value">1,234</div>
                        <div class="stat-label">Total Bidders</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📦</div>
                        <div class="stat-value">567</div>
                        <div class="stat-label">Items Terjual</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">✨</div>
                        <div class="stat-value">98%</div>
                        <div class="stat-label">Success Rate</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Auctions Section -->
        <section class="auctions" id="auctions">
            <div class="container">
                <div class="section-header">
                    <h2>Lelang Aktif Saat Ini</h2>
                    <p>Jangan lewatkan kesempatan untuk mendapatkan item eksklusif dengan harga terbaik</p>
                </div>
                <div class="auctions-grid">
                    <!-- Auction Card 1 -->
                    <div class="auction-card">
                        <div class="auction-image">🎨</div>
                        <div class="auction-content">
                            <h3 class="auction-title">Lukisan Klasik Eropa</h3>
                            <div class="auction-meta">
                                <div class="current-bid">
                                    <span class="bid-label">Current Bid</span>
                                    <span class="bid-amount">Rp 15.000.000</span>
                                </div>
                                <div class="countdown">
                                    <span class="countdown-label">Berakhir dalam</span>
                                    <span class="countdown-time">2j 35m</span>
                                </div>
                            </div>
                            <button class="auction-btn">Place Bid</button>
                        </div>
                    </div>

                    <!-- Auction Card 2 -->
                    <div class="auction-card">
                        <div class="auction-image">⌚</div>
                        <div class="auction-content">
                            <h3 class="auction-title">Jam Tangan Antik</h3>
                            <div class="auction-meta">
                                <div class="current-bid">
                                    <span class="bid-label">Current Bid</span>
                                    <span class="bid-amount">Rp 25.000.000</span>
                                </div>
                                <div class="countdown">
                                    <span class="countdown-label">Berakhir dalam</span>
                                    <span class="countdown-time">5j 12m</span>
                                </div>
                            </div>
                            <button class="auction-btn">Place Bid</button>
                        </div>
                    </div>

                    <!-- Auction Card 3 -->
                    <div class="auction-card">
                        <div class="auction-image">💎</div>
                        <div class="auction-content">
                            <h3 class="auction-title">Perhiasan Berlian</h3>
                            <div class="auction-meta">
                                <div class="current-bid">
                                    <span class="bid-label">Current Bid</span>
                                    <span class="bid-amount">Rp 50.000.000</span>
                                </div>
                                <div class="countdown">
                                    <span class="countdown-label">Berakhir dalam</span>
                                    <span class="countdown-time">1j 45m</span>
                                </div>
                            </div>
                            <button class="auction-btn">Place Bid</button>
                        </div>
                    </div>

                    <!-- Auction Card 4 -->
                    <div class="auction-card">
                        <div class="auction-image">🏺</div>
                        <div class="auction-content">
                            <h3 class="auction-title">Vas Keramik Antik</h3>
                            <div class="auction-meta">
                                <div class="current-bid">
                                    <span class="bid-label">Current Bid</span>
                                    <span class="bid-amount">Rp 8.500.000</span>
                                </div>
                                <div class="countdown">
                                    <span class="countdown-label">Berakhir dalam</span>
                                    <span class="countdown-time">3h 20m</span>
                                </div>
                            </div>
                            <button class="auction-btn">Place Bid</button>
                        </div>
                    </div>

                    <!-- Auction Card 5 -->
                    <div class="auction-card">
                        <div class="auction-image">🎸</div>
                        <div class="auction-content">
                            <h3 class="auction-title">Gitar Vintage Limited</h3>
                            <div class="auction-meta">
                                <div class="current-bid">
                                    <span class="bid-label">Current Bid</span>
                                    <span class="bid-amount">Rp 18.000.000</span>
                                </div>
                                <div class="countdown">
                                    <span class="countdown-label">Berakhir dalam</span>
                                    <span class="countdown-time">4j 55m</span>
                                </div>
                            </div>
                            <button class="auction-btn">Place Bid</button>
                        </div>
                    </div>

                    <!-- Auction Card 6 -->
                    <div class="auction-card">
                        <div class="auction-image">📚</div>
                        <div class="auction-content">
                            <h3 class="auction-title">Buku Langka Edisi Pertama</h3>
                            <div class="auction-meta">
                                <div class="current-bid">
                                    <span class="bid-label">Current Bid</span>
                                    <span class="bid-amount">Rp 12.000.000</span>
                                </div>
                                <div class="countdown">
                                    <span class="countdown-label">Berakhir dalam</span>
                                    <span class="countdown-time">6j 10m</span>
                                </div>
                            </div>
                            <button class="auction-btn">Place Bid</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer>
            <div class="container">
                <p>&copy; 2024 Auction Platform. All rights reserved. Built with Laravel.</p>
            </div>
        </footer>
    </body>
</html>
