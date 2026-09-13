<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SiLomba - Login')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
       
        
        @keyframes gradientFlow {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }
        
        /* Overlay pattern */
        .auth-bg::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 25% 25%, rgba(213, 237, 159, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(0, 113, 45, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(184, 228, 163, 0.15) 0%, transparent 70%);
            pointer-events: none;
            z-index: 1;
        }
        
        /* Elegant Particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }
        
        .particle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(213, 237, 159, 0.4), rgba(0, 113, 45, 0.2));
            box-shadow: 
                0 0 16px rgba(213, 237, 159, 0.3),
                inset 0 0 16px rgba(255, 255, 255, 0.1);
            animation: floatElegant 25s linear infinite;
        }
        
        @keyframes floatElegant {
            0% {
                transform: translateY(100vh) rotate(0deg) scale(0.5);
                opacity: 0;
            }
            10% {
                opacity: 0.5;
            }
            90% {
                opacity: 0.5;
            }
            100% {
                transform: translateY(-100vh) rotate(360deg) scale(1);
                opacity: 0;
            }
        }
        
        /* Luxury Card Design */
        .auth-card {
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.98) 0%, 
                rgba(248, 250, 252, 0.99) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(213, 237, 159, 0.4);
            box-shadow: 
                0 20px 40px -12px rgba(0, 113, 45, 0.2),
                0 0 0 1px rgba(213, 237, 159, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: all 0.45s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .auth-card:hover {
            transform: translateY(-6px) scale(1.005);
            box-shadow: 
                0 30px 60px -12px rgba(0, 113, 45, 0.3),
                0 0 0 1px rgba(213, 237, 159, 0.6),
                0 0 40px rgba(184, 228, 163, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 1);
            border-color: rgba(213, 237, 159, 0.7);
        }
        
        /* Premium Logo Design - Warna Kombinasi */
        .logo-icon {
            background: linear-gradient(135deg, 
                #D5ED9F 0%, 
                #9DD87F 40%, 
                #00712D 80%);
            box-shadow: 
                0 15px 35px rgba(0, 113, 45, 0.3),
                inset 0 -1px 0 rgba(255, 255, 255, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
            border: 2px solid rgba(213, 237, 159, 0.8);
        }
        
        .logo-icon::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom right,
                rgba(255, 255, 255, 0.6) 0%,
                rgba(213, 237, 159, 0.4) 50%,
                transparent 100%
            );
            transform: rotate(45deg);
        }
        
        /* Trophy icon styling */
        .trophy-icon {
            color: white;
            text-shadow: 
                0 2px 4px rgba(0, 113, 45, 0.4),
                0 0 10px rgba(213, 237, 159, 0.5);
            position: relative;
            z-index: 2;
            transform-style: preserve-3d;
        }
        
        .trophy-icon::after {
            content: '';
            position: absolute;
            top: 10%;
            left: 10%;
            width: 80%;
            height: 80%;
            background: linear-gradient(135deg, 
                rgba(255, 255, 255, 0.5) 0%, 
                transparent 50%);
            border-radius: 50%;
            z-index: 1;
            filter: blur(2px);
        }
        
        /* Logo text - Warna Solid dari kombinasi */
        .logo-text {
            font-family: 'Georgia', 'Times New Roman', serif;
            font-weight: 900;
            letter-spacing: 1px;
            color: #00712D; /* Dark Green Solid */
            text-shadow: 
                0 2px 4px rgba(0, 113, 45, 0.15),
                0 4px 8px rgba(0, 113, 45, 0.08);
            position: relative;
        }
        
        /* Accent dot effect */
        .logo-text::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 60%;
            height: 3px;
            background: linear-gradient(90deg, 
                transparent, 
                #D5ED9F, 
                #00712D, 
                transparent);
            border-radius: 3px;
            opacity: 0.8;
        }
        
        /* Glow Effect untuk Logo */
        .logo-glow {
            animation: logoGlow 3s ease-in-out infinite;
        }
        
        @keyframes logoGlow {
            0%, 100% {
                box-shadow: 
                    0 0 25px rgba(213, 237, 159, 0.6),
                    inset 0 0 25px rgba(255, 255, 255, 0.4),
                    0 0 0 2px rgba(213, 237, 159, 0.8);
            }
            50% {
                box-shadow: 
                    0 0 35px rgba(213, 237, 159, 0.8),
                    inset 0 0 35px rgba(255, 255, 255, 0.6),
                    0 0 0 2px rgba(213, 237, 159, 1);
            }
        }
        
        /* Luxury Input Fields */
        .input-group {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .input-group:hover {
            transform: translateX(8px);
        }
        
        .input-field {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            background: #FFFFFF;
            border: 1px solid rgba(213, 237, 159, 0.4);
            color: #1a1f2c;
            padding: .75rem .9rem;
            border-radius: .5rem;
            backdrop-filter: none;
        }
        
        .input-field::placeholder {
            color: rgba(100, 116, 139, 0.6);
        }
        
        .input-field:hover {
            background: #f8fdf0;
            border-color: rgba(213, 237, 159, 0.6);
            box-shadow: 0 6px 18px rgba(213, 237, 159, 0.15);
        }
        
        .input-field:focus {
            background: #ffffff;
            border-color: rgba(0, 113, 45, 0.8);
            box-shadow: 0 6px 30px rgba(0, 113, 45, 0.15);
            color: #1a1f2c;
            outline: none;
        }

        /* Force readable dark text */
        .auth-card .z-10.p-8,
        .auth-card .z-10.p-8 * {
            color: #1a1f2c !important;
        }
        
        /* Premium Button Design dengan warna kombinasi */
        .auth-button {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            background: linear-gradient(135deg, 
                #00712D 0%, 
                #1B8A3E 30%, 
                #D5ED9F 100%);
            position: relative;
            overflow: hidden;
            border: none;
            color: white;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        .auth-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, 
                transparent, 
                rgba(255, 255, 255, 0.4), 
                transparent);
            transition: all 0.6s ease;
        }
        
        .auth-button:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 15px 35px rgba(0, 113, 45, 0.4),
                0 5px 15px rgba(213, 237, 159, 0.3);
            letter-spacing: 1px;
            background: linear-gradient(135deg, 
                #1B8A3E 0%, 
                #2DA653 30%, 
                #E3F4B9 100%);
        }
        
        .auth-button:hover::before {
            left: 100%;
        }
        
        .auth-button:active {
            transform: translateY(-1px);
            box-shadow: 
                0 10px 20px rgba(0, 113, 45, 0.3),
                0 3px 10px rgba(213, 237, 159, 0.2);
        }
        
        /* Elegant Link Design */
        .auth-link {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            color: #00712D;
            position: relative;
            font-weight: 600;
        }
        
        .auth-link:hover {
            color: #00481E;
            transform: translateX(5px);
        }
        
        .auth-link::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: -2px;
            left: 0;
            background: linear-gradient(90deg, 
                transparent, 
                #D5ED9F, 
                #00712D, 
                transparent);
            transform: scaleX(0);
            transform-origin: bottom right;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .auth-link:hover::after {
            transform: scaleX(1);
            transform-origin: bottom left;
        }
        
        /* Luxury Alert Design */
        .alert-message {
            animation: slideInLuxury 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            background: linear-gradient(135deg, 
                rgba(213, 237, 159, 0.95) 0%, 
                rgba(233, 246, 205, 0.95) 100%);
            border-left: 4px solid #00712D;
            backdrop-filter: blur(10px);
            border-radius: 12px;
            box-shadow: 
                0 10px 25px rgba(0, 113, 45, 0.15),
                0 0 0 1px rgba(213, 237, 159, 0.3);
            color: #00481E;
        }
        
        @keyframes slideInLuxury {
            from {
                opacity: 0;
                transform: translateY(-30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        /* Text Styles */
        .text-muted {
            color: rgba(0, 113, 45, 0.7);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(213, 237, 159, 0.2);
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, 
                #D5ED9F 0%, 
                #9DD87F 50%, 
                #00712D 100%);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, 
                #E3F4B9 0%, 
                #B8E4A3 50%, 
                #1B8A3E 100%);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .auth-card {
                margin: 1rem;
                padding: 1.5rem !important;
            }
            
            .logo-icon {
                width: 60px;
                height: 60px;
            }
            
            h1.text-5xl {
                font-size: 2.5rem;
            }
            
            .auth-button {
                padding: 0.75rem 1rem;
            }
            
            .particle {
                display: none;
            }
            
            .trophy-icon {
                font-size: 2rem;
            }
            
            .logo-text::after {
                bottom: -6px;
                height: 2px;
            }
        }
        
        @media (max-width: 640px) {
            .min-h-screen {
                padding: 1rem;
            }
            
            .auth-card {
                border-radius: 1.5rem !important;
            }
            
            .input-field {
                padding: 0.75rem;
                font-size: 16px;
            }
            
            h1.text-5xl {
                font-size: 2rem;
            }
            
            .alert-message {
                padding: 1rem !important;
            }
            
            .logo-icon {
                width: 50px;
                height: 50px;
            }
            
            .trophy-icon {
                font-size: 1.75rem;
            }
            
            .logo-text::after {
                width: 70%;
                bottom: -5px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                background: linear-gradient(135deg, 
                    #D5ED9F 0%, 
                    #B8E4A3 50%, 
                    #5AC474 100%);
            }
            
            .auth-bg::before {
                display: none;
            }
            
            .auth-card {
                box-shadow: 0 10px 30px rgba(0, 113, 45, 0.15);
            }
            
            .auth-card:hover {
                transform: translateY(-4px);
            }
            
            .logo-icon {
                width: 45px;
                height: 45px;
            }
            
            .trophy-icon {
                font-size: 1.5rem;
            }
            
            .logo-text::after {
                width: 80%;
                bottom: -4px;
            }
        }
        
        /* Fix untuk autofill di Chrome */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #1a1f2c;
            -webkit-box-shadow: 0 0 0px 1000px #f8fdf0 inset;
            transition: background-color 5000s ease-in-out 0s;
        }
        
        /* Touch-friendly untuk mobile */
        @media (hover: none) {
            .input-group:hover {
                transform: none;
            }
            
            .auth-card:hover {
                transform: translateY(-4px);
            }
            
            .auth-link:hover {
                transform: none;
            }
        }
    </style>
</head>
<body class="auth-bg">
    <!-- Elegant Particles -->
    <div class="particles" id="particles"></div>
    
    <div class="min-h-screen flex flex-col justify-center items-center p-4 relative z-10">
        <!-- Premium Logo Section dengan warna kombinasi -->
        <div class="mb-6 md:mb-10 text-center transform transition-all duration-500 hover:scale-105">
            <a href="{{ url('/') }}" class="inline-block group">
                <div class="flex items-center justify-center mb-4 md:mb-5">
                    <div class="w-16 h-16 md:w-20 md:h-20 logo-icon rounded-2xl flex items-center justify-center logo-glow relative overflow-hidden">
                        <!-- Trophy icon with special effects -->
                        <div class="absolute inset-0 bg-gradient-to-br from-transparent via-D5ED9F/40 to-transparent opacity-60"></div>
                        <i class="fas fa-trophy text-2xl md:text-3xl trophy-icon relative z-10"></i>
                        
                        <!-- Additional shine effect -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-transparent via-white/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </div>
                </div>
                <h1 class="text-3xl md:text-5xl font-bold logo-text tracking-tight mb-2">SiLomba</h1>
                <p class="text-muted text-base md:text-lg font-light tracking-wide uppercase">
                    Platform <span class="font-medium text-00712D">Kompetisi</span> Berkualitas
                </p>
                <div class="mt-3 md:mt-4 h-1 w-16 md:w-24 bg-gradient-to-r from-transparent via-D5ED9F to-transparent mx-auto opacity-70 group-hover:opacity-100 transition-opacity duration-500"></div>
            </a>
        </div>

        <!-- Auth Card Container -->
        <div class="w-full max-w-md mx-2 md:mx-0">
            <!-- Luxury Alert Messages -->
            @if(session('error'))
                <div class="mb-4 md:mb-6 p-4 md:p-5 alert-message">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-gradient-to-br from-red-500/20 to-red-600/20 flex items-center justify-center">
                                <i class="fas fa-exclamation-circle text-red-500 md:text-red-400"></i>
                            </div>
                        </div>
                        <div class="ml-3 md:ml-4">
                            <h4 class="text-base md:text-lg font-semibold text-red-800 mb-1">Perhatian</h4>
                            <p class="text-red-600 text-sm">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 md:mb-6 p-4 md:p-5 alert-message border-l-green-600">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-gradient-to-br from-green-500/20 to-green-600/20 flex items-center justify-center">
                                <i class="fas fa-check-circle text-green-600 md:text-green-500"></i>
                            </div>
                        </div>
                        <div class="ml-3 md:ml-4">
                            <h4 class="text-base md:text-lg font-semibold text-green-800 mb-1">Berhasil</h4>
                            <p class="text-green-700 text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 md:mb-6 p-4 md:p-5 alert-message border-l-yellow-500">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-gradient-to-br from-yellow-500/20 to-yellow-600/20 flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-yellow-600 md:text-yellow-500"></i>
                            </div>
                        </div>
                        <div class="ml-3 md:ml-4">
                            <h4 class="text-base md:text-lg font-semibold text-yellow-800 mb-2">Perbaiki Input Anda</h4>
                            <ul class="text-yellow-700 text-sm space-y-1">
                                @foreach($errors->all() as $error)
                                    <li class="flex items-start">
                                        <i class="fas fa-circle text-xs mt-1 mr-2 opacity-50"></i>
                                        <span class="break-words">{{ $error }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Luxury Auth Card -->
            <div class="auth-card rounded-2xl md:rounded-3xl overflow-hidden relative group">
                <!-- Card Glow Effect -->
                <div class="absolute inset-0 bg-gradient-to-r from-D5ED9F/0 via-D5ED9F/10 to-D5ED9F/0 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                
                <!-- Card Content -->
                <div class="relative z-10 p-6 md:p-8">
                    @yield('content')
                </div>
                
                <!-- Luxury Footer -->
                <div class="relative z-10 bg-gradient-to-b from-transparent to-gray-50/30 px-6 md:px-8 py-4 md:py-6 border-t border-D5ED9F/40">
                    @hasSection('auth-footer')
                        @yield('auth-footer')
                    @else
                        <div class="text-center">
                            <p class="text-muted text-xs md:text-sm mb-2 md:mb-3 font-light">
                                @if(Route::currentRouteName() == 'login')
                                    Baru di platform <span class="font-medium text-00712D">kompetisi</span> kami?
                                @elseif(Route::currentRouteName() == 'register')
                                    Sudah menjadi bagian dari <span class="font-medium text-00712D">komunitas</span> kami?
                                @endif
                            </p>
                            <div class="flex items-center justify-center">
                                @if(Route::currentRouteName() == 'login')
                                    <a href="{{ route('register') }}" 
                                       class="auth-link font-medium inline-flex items-center text-00712D hover:text-00481E px-3 md:px-4 py-2 rounded-lg bg-D5ED9F/30 hover:bg-D5ED9F/50 transition-all duration-300 text-sm md:text-base">
                                        <span>Buat Akun Baru</span>
                                        <i class="fas fa-arrow-right ml-2 md:ml-3 text-xs md:text-sm transition-transform group-hover:translate-x-1 md:group-hover:translate-x-2"></i>
                                    </a>
                                @elseif(Route::currentRouteName() == 'register')
                                    <a href="{{ route('login') }}" 
                                       class="auth-link font-medium inline-flex items-center text-00712D hover:text-00481E px-3 md:px-4 py-2 rounded-lg bg-D5ED9F/30 hover:bg-D5ED9F/50 transition-all duration-300 text-sm md:text-base">
                                        <i class="fas fa-sign-in-alt mr-2 md:mr-3 text-xs md:text-sm transition-transform group-hover:-translate-x-1 md:group-hover:-translate-x-2"></i>
                                        <span>Masuk ke Akun</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                    
                    <!-- Copyright -->
                    <div class="mt-4 md:mt-6 pt-3 md:pt-4 border-t border-D5ED9F/40 text-center">
                        <p class="text-xs text-muted font-light">
                            &copy; {{ date('Y') }} SiLomba. <span class="text-00712D font-medium">Bergabunglah dengan Komunitas Pemenang!</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Luxury Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create luxury particles (hanya di desktop)
            if (window.innerWidth > 768) {
                const particlesContainer = document.getElementById('particles');
                const particleCount = 12;
                
                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.classList.add('particle');
                    
                    // Random size
                    const size = Math.random() * 12 + 4;
                    particle.style.width = `${size}px`;
                    particle.style.height = `${size}px`;
                    
                    // Random position
                    particle.style.left = `${Math.random() * 100}%`;
                    particle.style.top = `${Math.random() * 100}%`;
                    
                    // Random animation
                    const delay = Math.random() * 5;
                    const duration = Math.random() * 15 + 20;
                    particle.style.animationDelay = `${delay}s`;
                    particle.style.animationDuration = `${duration}s`;
                    
                    // Random blur
                    const blur = Math.random() * 4 + 2;
                    particle.style.filter = `blur(${blur}px)`;
                    
                    particlesContainer.appendChild(particle);
                }
            }
            
            // Luxury button effects
            const buttons = document.querySelectorAll('.auth-button');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    if (!this.dataset.originalBg) {
                        this.dataset.originalBg = this.style.background;
                    }
                });
            });
            
            // Input focus effects (hanya di desktop)
            if (window.innerWidth > 768) {
                const inputs = document.querySelectorAll('.input-field');
                inputs.forEach(input => {
                    const parent = input.closest('.input-group');
                    
                    input.addEventListener('focus', function() {
                        if (parent) {
                            parent.style.transform = 'translateX(8px) scale(1.02)';
                        }
                    });
                    
                    input.addEventListener('blur', function() {
                        if (parent) {
                            parent.style.transform = 'translateX(0) scale(1)';
                        }
                    });
                });
            }
            
            // Logo glow effect
            const logoIcon = document.querySelector('.logo-icon');
            if (logoIcon) {
                setInterval(() => {
                    logoIcon.classList.toggle('logo-glow');
                }, 3000);
            }
            
            // Add subtle parallax effect to card (hanya di desktop)
            if (window.innerWidth > 768) {
                const card = document.querySelector('.auth-card');
                if (card) {
                    window.addEventListener('mousemove', function(e) {
                        const xAxis = (window.innerWidth / 2 - e.pageX) / 40;
                        const yAxis = (window.innerHeight / 2 - e.pageY) / 40;
                        card.style.transform = `translateY(-6px) scale(1.01) rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
                    });
                    
                    card.addEventListener('mouseleave', function() {
                        this.style.transform = 'translateY(-6px) scale(1.01) rotateY(0deg) rotateX(0deg)';
                    });
                }
            }
            
            // Optimasi untuk mobile touch
            if ('ontouchstart' in window) {
                // Tambahkan padding untuk keyboard mobile
                const inputs = document.querySelectorAll('input, textarea');
                inputs.forEach(input => {
                    input.addEventListener('focus', function() {
                        setTimeout(() => {
                            this.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }, 300);
                    });
                });
            }
        });
        
        // Handle resize untuk responsif
        window.addEventListener('resize', function() {
            const particlesContainer = document.getElementById('particles');
            if (particlesContainer && window.innerWidth <= 768) {
                particlesContainer.innerHTML = '';
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>