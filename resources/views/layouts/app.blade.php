<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Primary Meta Tags -->
    <title>@yield('title', 'Handyman in Kent, WA | Home Repair & Remodeling | GB Handyman')</title>
        <meta name="description" content="@yield('meta_description', 'Local handyman in Kent, WA for home repair, drywall repair, bathroom remodeling, flooring and painting across King and Pierce County. Free estimates – book online.')">
    <meta name="author" content="{{ config('business.name') }}">
    <meta name="robots" content="@yield('robots', 'index, follow')">

    <!-- Canonical URL -->
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="alternate" hreflang="en-us" href="@yield('canonical', url()->current())">
    <link rel="alternate" hreflang="x-default" href="@yield('canonical', url()->current())">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta property="og:title" content="{{ trim($__env->yieldContent('og_title')) ?: trim($__env->yieldContent('title', 'Handyman in Kent, WA | GB Handyman')) }}">
    <meta property="og:description" content="{{ trim($__env->yieldContent('og_description')) ?: trim($__env->yieldContent('meta_description', 'Local handyman in Kent, WA. Free estimates – book online.')) }}">
    <meta property="og:image" content="@yield('og_image', asset('images/logo.png'))">
    <meta property="og:site_name" content="GB Handyman Solutions">
    <meta property="og:locale" content="en_US">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="@yield('twitter_url', url()->current())">
    <meta name="twitter:title" content="{{ trim($__env->yieldContent('twitter_title')) ?: trim($__env->yieldContent('title', 'Handyman in Kent, WA | GB Handyman')) }}">
    <meta name="twitter:description" content="{{ trim($__env->yieldContent('twitter_description')) ?: trim($__env->yieldContent('meta_description', 'Local handyman in Kent, WA. Free estimates – book online.')) }}">
    <meta name="twitter:image" content="@yield('twitter_image', asset('images/logo.png'))">

    <!-- Geo Tags (for local SEO) -->
    <meta name="geo.region" content="US-WA">
    <meta name="geo.placename" content="{{ config('business.city') }}, {{ config('business.region') }}">
    <meta name="geo.position" content="47.3809;-122.2348">
    <meta name="ICBM" content="47.3809, -122.2348">

    @if (config('seo.google_site_verification'))
        <meta name="google-site-verification" content="{{ config('seo.google_site_verification') }}">
    @endif
    @if (config('seo.bing_site_verification'))
        <meta name="msvalidate.01" content="{{ config('seo.bing_site_verification') }}">
    @endif

    <!-- Favicon & App Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/logo.png') }}">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Font Awesome 5 (Free) -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <!-- Tailwind + Inter font -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        .bg-soft-blue {
            background-color: #d9ecff;
        }

        .bg-soft-white {
            background-color: #fcfefc;
        }

        .bg-soft-green {
            background-color: #e6f3e6;
        }

        .bg-soft-yellow {
            background-color: #fff9db;
        }

        .border-soft-blue {
            border-color: #c5e0ff;
        }

        .border-soft-green {
            border-color: #d2ecce;
        }

        .border-soft-yellow {
            border-color: #ffefb0;
        }

        .soft-shadow {
            box-shadow: 0 15px 30px -12px rgba(27, 94, 117, 0.12);
        }

        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -10px rgba(70, 130, 170, 0.15);
        }

        .transition-soft {
            transition: all 0.25s ease;
        }

        .text-soft-teal {
            color: #1f5f7a;
        }

        /* Mobile menu styles */
        .mobile-menu-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 40;
            display: none;
        }

        .mobile-menu-overlay.active {
            display: block;
        }

        .mobile-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 80%;
            max-width: 400px;
            height: 100vh;
            background-color: white;
            z-index: 50;
            transition: right 0.3s ease-in-out;
            overflow-y: auto;
            padding: 2rem 1.5rem;
        }

        .mobile-menu.active {
            right: 0;
        }

        @media (max-width: 640px) {
            .container-padding {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
    </style>

<script src="https://analytics.ahrefs.com/analytics.js" data-key="UVdkbpgkTie4/A7w1YWM+A" async></script>
    @stack('styles')
    @include('partials.schema-business')
    @stack('schema')
    @livewireStyles()
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-amber-50 via-orange-50 to-yellow-50 bg-fixed">
    <!-- Navigation - Fixed Responsive -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-2 sm:py-3">
        <x-nav-bar />
    </div>

    <!-- Main Content - Fixed Responsive -->
    <main class="w-full overflow-x-hidden">
        @yield('content')

        @include('jobs.float')
    </main>

    <!-- Footer - Fixed Responsive -->
    <footer class="bg-gray-900 text-gray-300 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <div class="flex items-center gap-2 text-white">
                    <img src="/images/logo.png" alt="GB Handyman Logo"
                        class="relative h-10 md:h-12 w-auto object-contain transform group-hover:scale-105 transition-all duration-300"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <span class="font-bold text-2xl">GB Handyman</span>
                </div>
                <p class="mt-4 text-sm">Reliable, local, and fully insured. We treat your home like our own.</p>
                <div class="flex gap-4 mt-5 text-amber-300 text-xl">
                    @foreach (config('business.same_as') as $profile)
                        <a href="{{ $profile }}" rel="me noopener" target="_blank" class="hover:text-white" aria-label="{{ parse_url($profile, PHP_URL_HOST) }}"><i class="fas fa-external-link-alt"></i></a>
                    @endforeach
                </div>
            </div>
            <div>
                <h4 class="text-white font-semibold text-lg">Quick links</h4>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('all-services') }}" class="hover:text-amber-300">Services</a></li>
                    <li><a href="{{ route('service-area') }}" class="hover:text-amber-300">Service area</a></li>
                    <li><a href="{{ route('all-about') }}" class="hover:text-amber-300">About us</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-amber-300">Gallery</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-amber-300">Contact</a></li>
                    <li><a href="{{ route('booking.index') }}" class="hover:text-amber-300">Book online</a></li>
                    <li><a href="{{ route('legal.terms') }}" class="hover:text-amber-300">Terms of service</a></li>
                    <li><a href="{{ route('legal.privacy') }}" class="hover:text-amber-300">Privacy policy</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold text-lg">Contact</h4>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><i class="fas fa-phone-alt mr-2 text-amber-400"></i> <a href="tel:{{ config('business.phone_e164') }}">{{ config('business.phone') }}</a></li>
                    @if (config('business.email'))
                        <li><i class="fas fa-envelope mr-2 text-amber-400"></i><a href="mailto:{{ config('business.email') }}">{{ config('business.email') }}</a></li>
                    @endif
                    <li><i class="fas fa-map-pin mr-2 text-amber-400"></i> {{ config('business.city') }}, {{ config('business.region') }}</li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold text-lg">Hours</h4>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ([['Mon-Fri', 1], ['Sat', 6]] as [$label, $iso])
                        @php($st = config("booking.slots.$iso"))
                        @if ($st)
                            <li>{{ $label }}: {{ \Carbon\Carbon::createFromFormat('H:i', $st[0])->format('g a') }} – {{ \Carbon\Carbon::createFromFormat('H:i', end($st))->addMinutes((int) config('booking.window_minutes'))->format('g a') }}</li>
                        @endif
                    @endforeach
                    <li>Sun: closed</li>
                </ul>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-5 border-t border-gray-800 mt-12 pt-6 text-sm text-center text-gray-500">
            © {{ date('Y') }} {{ config('business.name') }}. All rights reserved.
        </div>
    </footer>

    @livewireScripts()
    @include('partials.webmcp')
    @stack('scripts')

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('mobileMenu', () => ({
                mobileMenuOpen: false,
                init() {
                    // Close menu on escape key
                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape') {
                            this.mobileMenuOpen = false;
                        }
                    });

                    // Close menu on resize if going to desktop
                    window.addEventListener('resize', () => {
                        if (window.innerWidth >= 1024) {
                            this.mobileMenuOpen = false;
                        }
                    });

                    // Prevent body scroll when mobile menu is open
                    this.$watch('mobileMenuOpen', (value) => {
                        if (value) {
                            document.body.style.overflow = 'hidden';
                        } else {
                            document.body.style.overflow = '';
                        }
                    });
                }
            }));
        });
    </script>

    <!-- Add this to your nav-bar component for mobile menu functionality -->
    <script>
        // Basic mobile menu toggle if not using Alpine
        document.addEventListener('DOMContentLoaded', function() {
            const menuButton = document.querySelector('[data-mobile-menu-button]');
            const mobileMenu = document.querySelector('[data-mobile-menu]');

            if (menuButton && mobileMenu) {
                menuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('active');
                });
            }
        });
    </script>

</body>

</html>
