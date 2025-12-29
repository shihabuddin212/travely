<!DOCTYPE html>
<html lang="bn" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="<?= $meta_description ?? 'বাংলাদেশের সেরা ট্রাভেল বুকিং প্ল্যাটফর্ম - বাস টিকেট, ট্যুর প্যাকেজ, হোটেল বুকিং' ?>">
    <meta name="keywords" content="bus ticket, tour package, hotel booking, bangladesh travel">
    <title><?= $page_title ?? 'Travely.com.bd' ?> - Your Travel Partner</title>
    
    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Tailwind CSS CDN (Replace with compiled version in production) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js for minimal interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/assets/images/favicon.png">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?= $page_title ?? 'Travely.com.bd' ?>">
    <meta property="og:description" content="<?= $meta_description ?? 'বাংলাদেশের সেরা ট্রাভেল বুকিং প্ল্যাটফর্ম' ?>">
    <meta property="og:image" content="/assets/images/og-image.jpg">
    <meta property="og:type" content="website">
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
    
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50" x-data="{ mobileMenuOpen: false }">
        <div class="container mx-auto px-4">
            <!-- Top Bar -->
            <div class="hidden md:flex items-center justify-between py-2 text-sm border-b">
                <div class="flex items-center space-x-4 text-gray-600">
                    <a href="tel:01944605000" class="hover:text-blue-600 transition">📞 01944-605000</a>
                    <a href="mailto:travelybd@gmail.com" class="hover:text-blue-600 transition">✉️ travelybd@gmail.com</a>
                </div>
                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="/my-bookings" class="text-gray-700 hover:text-blue-600">My Bookings</a>
                        <a href="/logout" class="text-gray-700 hover:text-blue-600">Logout</a>
                    <?php else: ?>
                        <a href="/login" class="text-gray-700 hover:text-blue-600">Login</a>
                        <a href="/register" class="text-blue-600 font-medium hover:text-blue-700">Register</a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Main Navigation -->
            <nav class="py-4">
                <div class="flex items-center justify-between">
                    <!-- Logo -->
                    <a href="/" class="flex items-center space-x-3 group">
                        <img src="/assets/images/Travely_Logo.png" alt="Travely Logo" class="h-14 w-auto transition-transform group-hover:scale-105">
                    </a>

                    <!-- Desktop Menu with Dropdown -->
                    <div class="hidden md:flex items-center space-x-6" x-data="{ servicesOpen: false }" @click.away="servicesOpen = false">
                        <a href="/#admission-bus-tickets" class="text-gray-700 hover:text-blue-600 font-medium transition">🚌 Admission Bus</a>
                        <a href="/tours" class="text-gray-700 hover:text-blue-600 font-medium transition">🏖️ Tours</a>
                        <a href="/#hotel-booking" class="text-gray-700 hover:text-blue-600 font-medium transition">🏨 Hotels</a>
                        
                        <!-- Services Dropdown -->
                        <div class="relative">
                            <button @click="servicesOpen = !servicesOpen" class="text-gray-700 hover:text-blue-600 font-medium transition flex items-center gap-1">
                                ✨ Services
                                <svg class="w-4 h-4 transition-transform" :class="servicesOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div x-show="servicesOpen" 
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="absolute left-0 mt-2 w-72 bg-white rounded-xl shadow-2xl py-3 z-50 border border-gray-100">
                                <a href="/#domestic-air-ticket" class="block px-5 py-3 hover:bg-blue-50 transition group">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">✈️</span>
                                        <div>
                                            <p class="font-semibold text-gray-900 group-hover:text-blue-600">Domestic Air Ticket</p>
                                            <p class="text-xs text-gray-500">Flight booking & e-tickets</p>
                                        </div>
                                    </div>
                                </a>
                                <a href="/#honeymoon-package" class="block px-5 py-3 hover:bg-blue-50 transition group">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">💑</span>
                                        <div>
                                            <p class="font-semibold text-gray-900 group-hover:text-blue-600">Honeymoon Package</p>
                                            <p class="text-xs text-gray-500">Romantic getaway deals</p>
                                        </div>
                                    </div>
                                </a>
                                <a href="/#bus-reserve" class="block px-5 py-3 hover:bg-blue-50 transition group">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">🚍</span>
                                        <div>
                                            <p class="font-semibold text-gray-900 group-hover:text-blue-600">Bus Reserve</p>
                                            <p class="text-xs text-gray-500">Seat selection & booking</p>
                                        </div>
                                    </div>
                                </a>
                                <a href="/#visa-service" class="block px-5 py-3 hover:bg-blue-50 transition group">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">🛂</span>
                                        <div>
                                            <p class="font-semibold text-gray-900 group-hover:text-blue-600">Tourist Visa Service</p>
                                            <p class="text-xs text-gray-500">Visa processing & docs</p>
                                        </div>
                                    </div>
                                </a>
                                <a href="/#umrah-hajj" class="block px-5 py-3 hover:bg-blue-50 transition group">
                                    <div class="flex items-center gap-3">
                                        <span class="text-2xl">🕋</span>
                                        <div>
                                            <p class="font-semibold text-gray-900 group-hover:text-blue-600">Umrah & Hajj</p>
                                            <p class="text-xs text-gray-500">Religious pilgrimage packages</p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        
                        <a href="/page/about" class="text-gray-700 hover:text-blue-600 font-medium transition">About</a>
                        <a href="/page/contact" class="text-gray-700 hover:text-blue-600 font-medium transition">Contact</a>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Mobile Menu -->
                <div x-show="mobileMenuOpen" x-cloak class="md:hidden mt-4 pb-4 space-y-2" x-data="{ mobileServicesOpen: false }">
                    <a href="/#admission-bus-tickets" class="block py-2 text-gray-700 hover:text-blue-600" @click="mobileMenuOpen = false">🚌 Admission Bus</a>
                    <a href="/tours" class="block py-2 text-gray-700 hover:text-blue-600">🏖️ Tours</a>
                    <a href="/#hotel-booking" class="block py-2 text-gray-700 hover:text-blue-600" @click="mobileMenuOpen = false">🏨 Hotels</a>
                    
                    <!-- Services Accordion -->
                    <div class="border-t border-b py-2">
                        <button @click="mobileServicesOpen = !mobileServicesOpen" class="w-full flex items-center justify-between py-2 text-gray-700 hover:text-blue-600 font-medium">
                            <span>✨ Services</span>
                            <svg class="w-4 h-4 transition-transform" :class="mobileServicesOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="mobileServicesOpen" x-cloak class="pl-4 space-y-2 mt-2">
                            <a href="/#domestic-air-ticket" class="block py-2 text-sm text-gray-600 hover:text-blue-600" @click="mobileMenuOpen = false">✈️ Domestic Air Ticket</a>
                            <a href="/#honeymoon-package" class="block py-2 text-sm text-gray-600 hover:text-blue-600" @click="mobileMenuOpen = false">💑 Honeymoon Package</a>
                            <a href="/#bus-reserve" class="block py-2 text-sm text-gray-600 hover:text-blue-600" @click="mobileMenuOpen = false">🚍 Bus Reserve</a>
                            <a href="/#visa-service" class="block py-2 text-sm text-gray-600 hover:text-blue-600" @click="mobileMenuOpen = false">🛂 Tourist Visa</a>
                            <a href="/#umrah-hajj" class="block py-2 text-sm text-gray-600 hover:text-blue-600" @click="mobileMenuOpen = false">🕋 Umrah & Hajj</a>
                        </div>
                    </div>
                    
                    <a href="/page/about" class="block py-2 text-gray-700 hover:text-blue-600">About</a>
                    <a href="/page/contact" class="block py-2 text-gray-700 hover:text-blue-600">Contact</a>
                    <div class="border-t pt-2 mt-2">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="/my-bookings" class="block py-2 text-gray-700">My Bookings</a>
                            <a href="/logout" class="block py-2 text-gray-700">Logout</a>
                        <?php else: ?>
                            <a href="/login" class="block py-2 text-gray-700">Login</a>
                            <a href="/register" class="block py-2 text-blue-600 font-medium">Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-b from-gray-900 to-black text-gray-300 mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- About Travely -->
                <div>
                    <h3 class="text-white text-xl font-bold mb-4">About Travely</h3>
                    <p class="text-sm leading-relaxed text-gray-400">
                        বাংলাদেশের বিশ্বস্ত অনলাইন ট্রাভেল এবং টিকিট বুকিং সেবা। দ্রুত, সহজ এবং নির্ভরযোগ্য অনুভূতি!
                    </p>
                    <div class="mt-4 flex space-x-3">
                        <a href="https://www.facebook.com/travelybangladesh" target="_blank" class="w-10 h-10 bg-blue-600 hover:bg-blue-700 rounded-full flex items-center justify-center transition">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="https://x.com/travely786" target="_blank" class="w-10 h-10 bg-sky-500 hover:bg-sky-600 rounded-full flex items-center justify-center transition">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                        <a href="https://www.youtube.com/@travelybangladesh" target="_blank" class="w-10 h-10 bg-red-600 hover:bg-red-700 rounded-full flex items-center justify-center transition">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white text-xl font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/page/about" class="hover:text-white transition hover:pl-2 duration-200 block">About Us</a></li>
                        <li><a href="/page/contact" class="hover:text-white transition hover:pl-2 duration-200 block">Contact</a></li>
                        <li><a href="/page/terms" class="hover:text-white transition hover:pl-2 duration-200 block">Terms & Conditions</a></li>
                        <li><a href="/page/privacy" class="hover:text-white transition hover:pl-2 duration-200 block">Privacy Policy</a></li>
                        <li><a href="/page/refund" class="hover:text-white transition hover:pl-2 duration-200 block">Refund Policy</a></li>
                    </ul>
                </div>

                <!-- Our Services -->
                <div>
                    <h3 class="text-white text-xl font-bold mb-4">Our Services</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/#hotel-booking" class="hover:text-white transition hover:pl-2 duration-200 block">Hotel Booking</a></li>
                        <li><a href="/#tour-packages" class="hover:text-white transition hover:pl-2 duration-200 block">Tour Packages</a></li>
                        <li><a href="/#admission-bus-tickets" class="hover:text-white transition hover:pl-2 duration-200 block">Bus Tickets</a></li>
                        <li><a href="/#domestic-air-ticket" class="hover:text-white transition hover:pl-2 duration-200 block">Flight Booking</a></li>
                        <li><a href="/#visa-service" class="hover:text-white transition hover:pl-2 duration-200 block">Visa Service</a></li>
                        <li><a href="/#umrah-hajj" class="hover:text-white transition hover:pl-2 duration-200 block">Umrah & Hajj</a></li>
                    </ul>
                </div>

                <!-- Contact Us -->
                <div>
                    <h3 class="text-white text-xl font-bold mb-4">Contact Us</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center gap-2">
                            <span class="text-blue-400">📞</span>
                            <div>
                                <a href="tel:01944605000" class="hover:text-white transition">01944605000</a><br>
                                <a href="tel:01584195508" class="hover:text-white transition text-xs text-gray-400">01584195508</a>
                            </div>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-blue-400">✉️</span>
                            <a href="mailto:travelybd@gmail.com" class="hover:text-white transition">travelybd@gmail.com</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-gray-800 pt-6 text-center text-sm text-gray-500">
                <p>© 2025 Travely.com.bd. All rights reserved. Trade Licensed & Government Approved.</p>
            </div>
        </div>
    </footer>

    <!-- Custom Scripts -->
    <script src="/assets/js/app.js"></script>
    
    <!-- Smooth Scroll for Admission Bus Tickets Link -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Handle smooth scroll for admission bus tickets and hotel booking links
            const smoothScrollLinks = ['/#admission-bus-tickets', '/#hotel-booking'];
            
            smoothScrollLinks.forEach(linkHref => {
                document.querySelectorAll(`a[href="${linkHref}"]`).forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const targetId = this.getAttribute('href').split('#')[1];
                        const targetElement = document.getElementById(targetId);
                        
                        if (targetElement) {
                            // If we're on the homepage
                            targetElement.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        } else {
                            // If we're on another page, navigate to homepage with hash
                            window.location.href = `/#${targetId}`;
                        }
                    });
                });
            });
            
            // Scroll to section if hash is present in URL on page load
            const hash = window.location.hash;
            const validHashes = [
                '#admission-bus-tickets', 
                '#hotel-booking', 
                '#domestic-air-ticket', 
                '#honeymoon-package', 
                '#bus-reserve', 
                '#visa-service', 
                '#umrah-hajj'
            ];
            
            if (validHashes.includes(hash)) {
                setTimeout(() => {
                    const target = document.getElementById(hash.substring(1));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }, 100);
            }
        });
    </script>
</body>
</html>
