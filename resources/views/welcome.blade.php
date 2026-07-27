<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>EcoGarden System - Community Gardening</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">

        <!-- Styles -->
        <style>
            :root {
                --accent-emerald: #10b981;
                --accent-dark: #064e3b;
                --bg-light: #f8fafc;
                --text-main: #1e293b;
                --text-muted: #64748b;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Outfit', sans-serif;
                background-color: var(--bg-light);
                color: var(--text-main);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                overflow-x: hidden;
            }

            .container {
                max-width: 1200px;
                width: 100%;
                padding: 2rem;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .hero-card {
                background: white;
                padding: 4rem;
                border-radius: 3rem;
                box-shadow: 0 40px 100px -20px rgba(0,0,0,0.1);
                max-width: 800px;
                width: 100%;
                position: relative;
                overflow: hidden;
                border: 1px solid rgba(255,255,255,0.8);
                backdrop-filter: blur(10px);
            }

            .hero-card::before {
                content: '';
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: radial-gradient(circle, rgba(16, 185, 129, 0.05) 0%, transparent 70%);
                z-index: 0;
            }

            .logo-container {
                position: relative;
                z-index: 1;
                margin-bottom: 2.5rem;
                display: inline-block;
                background: linear-gradient(135deg, #ffffff, #f0fdf4);
                padding: 2rem;
                border-radius: 2.5rem;
                box-shadow: 0 20px 40px -10px rgba(16, 185, 129, 0.2);
            }

            .logo-svg {
                width: 120px;
                height: 120px;
            }

            h1 {
                font-size: 4rem;
                font-weight: 800;
                background: linear-gradient(135deg, var(--accent-dark), var(--accent-emerald));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                margin-bottom: 1rem;
                letter-spacing: -2px;
                line-height: 1;
            }

            p.subtitle {
                font-size: 1.25rem;
                color: var(--text-muted);
                margin-bottom: 3rem;
                max-width: 500px;
                margin-left: auto;
                margin-right: auto;
                line-height: 1.6;
            }

            .cta-group {
                display: flex;
                gap: 1.5rem;
                justify-content: center;
                z-index: 1;
                position: relative;
            }

            .btn {
                padding: 1.25rem 2.5rem;
                border-radius: 1.25rem;
                font-weight: 700;
                text-decoration: none;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                font-size: 1.1rem;
                display: inline-flex;
                align-items: center;
                gap: 0.75rem;
            }

            .btn-primary {
                background: var(--accent-emerald);
                color: white;
                box-shadow: 0 15px 30px -5px rgba(16, 185, 129, 0.4);
            }

            .btn-primary:hover {
                transform: translateY(-4px);
                box-shadow: 0 20px 40px -8px rgba(16, 185, 129, 0.5);
                background: var(--accent-dark);
            }

            .btn-secondary {
                background: #f1f5f9;
                color: var(--text-main);
                border: 1px solid #e2e8f0;
            }

            .btn-secondary:hover {
                background: #e2e8f0;
                transform: translateY(-4px);
            }

            .footer {
                margin-top: 4rem;
                color: var(--text-muted);
                font-size: 0.9rem;
                font-weight: 500;
            }

            /* Animations */
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .hero-card {
                animation: fadeIn 0.8s ease-out;
            }

            @media (max-width: 640px) {
                h1 { font-size: 3rem; }
                .hero-card { padding: 2rem; border-radius: 2rem; }
                .cta-group { flex-direction: column; }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="hero-card">
                <div class="logo-container">
                    <svg class="logo-svg" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="ecoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#059669;stop-opacity:1" />
                            </linearGradient>
                        </defs>
                        <path d="M100,20 C100,20 160,70 160,120 C160,170 100,180 100,180 C100,180 40,170 40,120 C40,70 100,20 100,20 Z" fill="url(#ecoGrad)" />
                        <path d="M100,40 Q130,90 100,160 Q70,90 100,40" fill="rgba(255,255,255,0.2)" />
                        <path d="M100,180 L100,120" stroke="white" stroke-width="4" stroke-linecap="round" opacity="0.5" />
                    </svg>
                </div>

                <h1>EcoGarden</h1>
                <p class="subtitle">Empowering communities through sustainable urban gardening and resource sharing.</p>

                <div class="cta-group">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                            Enter Dashboard
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            Get Started
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-secondary">Create Account</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="footer">
                &copy; {{ date('Y') }} EcoGarden System. Built for sustainability.
            </div>
        </div>
    </body>
</html>
