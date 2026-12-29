<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Randy Putranto | Portfolio</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (CDN for simplicity as requested, but in a real Laravel app we'd use Vite) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        navy: {
                            800: '#111827',
                            900: '#0B0F19',
                            950: '#06090f',
                        },
                        neon: {
                            blue: '#3b82f6',
                            indigo: '#6366f1',
                            purple: '#8b5cf6',
                        }
                    },
                    animation: {
                        'gradient-x': 'gradient-x 8s ease infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'spin-slow': 'spin 18s linear infinite',
                        'pulse-slow': 'pulse 6s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'fade-up': 'fade-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                    },
                    keyframes: {
                        'gradient-x': {
                            '0%, 100%': {
                                'background-size': '200% 200%',
                                'background-position': 'left center'
                            },
                            '50%': {
                                'background-size': '200% 200%',
                                'background-position': 'right center'
                            },
                        },
                        'float': {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        'fade-up': {
                            '0%': { opacity: '0', transform: 'translateY(24px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Phosphor Icons for modern look -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        body {
            background-color: #0B0F19;
            color: #f3f4f6;
        }
        
        .glass-card {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(30, 41, 59, 0.8);
        }
        
        .glow-text {
            text-shadow: 0 0 20px rgba(99, 102, 241, 0.5);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0B0F19;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }
        
        .gradient-text {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% auto;
            background-image: linear-gradient(to right, #6366f1, #a855f7, #3b82f6, #6366f1);
            animation: gradient-x 8s ease infinite;
        }

        .bg-grid-pattern {
            background-image: radial-gradient(rgba(148, 163, 184, 0.12) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        .cursor-spotlight {
            background: radial-gradient(520px circle at var(--mouse-x, 50%) var(--mouse-y, 20%), rgba(99, 102, 241, 0.09), transparent 65%);
        }

        [data-reveal] {
            opacity: 0;
            transform: translateY(22px);
            transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
            transition-delay: var(--reveal-delay, 0ms);
        }

        [data-reveal].is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            [data-reveal] {
                opacity: 1;
                transform: none;
                transition: none;
            }
            .animate-float, .animate-bounce, .animate-ping, .animate-spin-slow, .animate-pulse-slow, .gradient-text {
                animation: none !important;
            }
        }
    </style>
</head>
<body class="antialiased selection:bg-neon-indigo selection:text-white"
      x-data="{ scrolled: false, scrollProgress: 0 }"
      @scroll.window="
        scrolled = (window.pageYOffset > 20);
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        scrollProgress = docHeight > 0 ? Math.min(100, (window.pageYOffset / docHeight) * 100) : 0;
      ">
    
    <!-- Scroll Progress Bar -->
    <div class="fixed top-0 left-0 h-[2px] bg-gradient-to-r from-neon-blue via-neon-indigo to-neon-purple z-[60] transition-all duration-150"
         :style="'width: ' + scrollProgress + '%'"></div>

    <!-- Background Elements -->
    <div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none">
        <div class="absolute inset-0 bg-grid-pattern opacity-60"></div>
        <div id="cursor-spotlight" class="absolute inset-0 cursor-spotlight transition-opacity duration-500"></div>
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-neon-indigo/10 blur-[120px] animate-pulse-slow"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-neon-purple/10 blur-[120px] animate-pulse-slow" style="animation-delay: 2s;"></div>
        <div class="absolute top-[40%] left-[60%] w-[30%] h-[30%] rounded-full bg-neon-blue/5 blur-[100px]"></div>
    </div>

    <!-- Navbar -->
    <nav :class="{ 'glass-card shadow-lg py-3': scrolled, 'py-6': !scrolled }" class="fixed w-full z-50 transition-all duration-300">
        <div class="max-w-6xl mx-auto px-6 flex justify-between items-center">
            <a href="{{ url('/') }}" class="font-mono text-xl font-bold tracking-tighter hover:text-neon-indigo transition-colors duration-300">
                <span class="text-neon-blue">&lt;</span>Randy.P<span class="text-neon-purple">/&gt;</span>
            </a>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8 items-center text-sm font-medium text-slate-300">
                <a href="{{ url('/') }}#home" class="hover:text-white hover:glow-text transition-all {{ request()->routeIs('home') ? 'text-white glow-text' : '' }}">Home</a>
                <a href="{{ route('projects.index') }}" class="hover:text-white hover:glow-text transition-all {{ request()->routeIs('projects.*') ? 'text-white glow-text' : '' }}">Projects</a>
                <a href="{{ url('/') }}#about" class="hover:text-white hover:glow-text transition-all">About</a>
                <a href="{{ url('/') }}#experience" class="hover:text-white hover:glow-text transition-all">Experience</a>
                <a href="{{ url('/') }}#skills" class="hover:text-white hover:glow-text transition-all">Skills</a>
                <a href="{{ url('/') }}#contact" class="px-4 py-2 rounded-xl bg-gradient-to-r from-neon-indigo/80 to-neon-purple/80 hover:from-neon-indigo hover:to-neon-purple text-white border border-neon-indigo/40 shadow-[0_0_15px_rgba(99,102,241,0.25)] transition-all">Let's Talk</a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center" x-data="{ mobileMenuOpen: false }">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-300 hover:text-white focus:outline-none">
                    <i class="ph ph-list text-2xl" x-show="!mobileMenuOpen"></i>
                    <i class="ph ph-x text-2xl" x-show="mobileMenuOpen" style="display: none;"></i>
                </button>
                
                <!-- Mobile Dropdown -->
                <div x-show="mobileMenuOpen" x-transition class="absolute top-full left-0 w-full mt-2 glass-card rounded-2xl p-4 flex flex-col space-y-4 shadow-xl border-slate-700/50" @click.away="mobileMenuOpen = false" style="display: none;">
                    <a href="{{ url('/') }}#home" @click="mobileMenuOpen = false" class="text-slate-300 hover:text-white font-medium p-2 hover:bg-slate-800/50 rounded-lg {{ request()->routeIs('home') ? 'bg-slate-800/50 text-white' : '' }}">Home</a>
                    <a href="{{ route('projects.index') }}" @click="mobileMenuOpen = false" class="text-slate-300 hover:text-white font-medium p-2 hover:bg-slate-800/50 rounded-lg {{ request()->routeIs('projects.*') ? 'bg-slate-800/50 text-white' : '' }}">Projects</a>
                    <a href="{{ url('/') }}#about" @click="mobileMenuOpen = false" class="text-slate-300 hover:text-white font-medium p-2 hover:bg-slate-800/50 rounded-lg">About & Education</a>
                    <a href="{{ url('/') }}#experience" @click="mobileMenuOpen = false" class="text-slate-300 hover:text-white font-medium p-2 hover:bg-slate-800/50 rounded-lg">Experience</a>
                    <a href="{{ url('/') }}#skills" @click="mobileMenuOpen = false" class="text-slate-300 hover:text-white font-medium p-2 hover:bg-slate-800/50 rounded-lg">Skills</a>
                    <a href="{{ url('/') }}#contact" @click="mobileMenuOpen = false" class="text-slate-300 hover:text-white font-medium p-2 hover:bg-slate-800/50 rounded-lg">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="glass-card mt-24 py-10 border-t border-slate-800/80">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex flex-col items-center md:items-start gap-2">
                <a href="#" class="font-mono text-xl font-bold tracking-tighter">
                    <span class="text-neon-blue">&lt;</span>Randy.P<span class="text-neon-purple">/&gt;</span>
                </a>
                <p class="text-slate-400 text-sm text-center md:text-left max-w-sm">
                    {{ $profile['tagline'] ?? 'Bridging System Analysis, Software Engineering, and Structured Administration.' }}
                </p>
            </div>
            
            <div class="flex flex-col items-center md:items-end gap-4">
                <div class="flex space-x-5">
                    <a href="mailto:{{ $profile['email'] ?? 'randy.putra.ant@gmail.com' }}" class="text-slate-400 hover:text-neon-blue transition-colors text-2xl" aria-label="Email">
                        <i class="ph ph-envelope-simple"></i>
                    </a>
                    <a href="{{ $profile['linkedin_url'] ?? 'https://www.linkedin.com/in/randy-putranto' }}" target="_blank" class="text-slate-400 hover:text-neon-indigo transition-colors text-2xl" aria-label="LinkedIn">
                        <i class="ph ph-linkedin-logo"></i>
                    </a>
                    <a href="https://wa.me/6281818888562" target="_blank" class="text-slate-400 hover:text-neon-purple transition-colors text-2xl" aria-label="WhatsApp">
                        <i class="ph ph-whatsapp-logo"></i>
                    </a>
                </div>
                <p class="text-slate-500 text-xs">
                    &copy; {{ date('Y') }} Randy Putranto. Made with <span class="text-red-500">♥</span> using Laravel & Tailwind.
                </p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button
        x-show="scrolled"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
        aria-label="Back to top"
        style="display: none;"
        class="fixed bottom-6 right-6 z-40 w-11 h-11 rounded-full glass-card border border-neon-indigo/40 text-slate-200 hover:text-white hover:border-neon-indigo hover:shadow-[0_0_20px_rgba(99,102,241,0.4)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center">
        <i class="ph-bold ph-arrow-up text-lg"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Subtle cursor spotlight on desktop
            const spotlight = document.getElementById('cursor-spotlight');
            if (spotlight && window.matchMedia('(pointer: fine)').matches) {
                window.addEventListener('mousemove', (e) => {
                    spotlight.style.setProperty('--mouse-x', `${e.clientX}px`);
                    spotlight.style.setProperty('--mouse-y', `${e.clientY}px`);
                }, { passive: true });
            }

            // Scroll reveal
            const revealEls = document.querySelectorAll('[data-reveal]');
            if (!('IntersectionObserver' in window)) {
                revealEls.forEach(el => el.classList.add('is-visible'));
            } else {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                revealEls.forEach(el => observer.observe(el));
            }

            // Animated stat counters
            const counterEls = document.querySelectorAll('[data-count-target]');
            if (counterEls.length && 'IntersectionObserver' in window) {
                const counterObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        const raw = el.getAttribute('data-count-target') || '';
                        const match = raw.match(/^(\d+(?:\.\d+)?)(.*)$/);
                        if (!match) return;
                        const target = parseFloat(match[1]);
                        const suffix = match[2] || '';
                        const decimals = (match[1].split('.')[1] || '').length;
                        const duration = 1100;
                        const start = performance.now();

                        const tick = (now) => {
                            const progress = Math.min(1, (now - start) / duration);
                            const eased = 1 - Math.pow(1 - progress, 3);
                            const current = target * eased;
                            el.textContent = (decimals > 0 ? current.toFixed(decimals) : Math.round(current)) + suffix;
                            if (progress < 1) {
                                requestAnimationFrame(tick);
                            } else {
                                el.textContent = raw;
                            }
                        };
                        requestAnimationFrame(tick);
                        counterObserver.unobserve(el);
                    });
                }, { threshold: 0.4 });
                counterEls.forEach(el => counterObserver.observe(el));
            }
        });
    </script>
</body>
</html>
