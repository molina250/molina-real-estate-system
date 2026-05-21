<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Molina Estate | Exclusive Properties</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:200,300,400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-['figtree'] antialiased bg-black text-white overflow-x-hidden">

    <!-- Luxury Fixed Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-black/90 backdrop-blur-xl border-b border-amber-500/20 shadow-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <a href="/" class="text-2xl sm:text-3xl font-extralight uppercase tracking-[0.3em] text-white hover:text-amber-400 transition-all duration-500">
                    MOLINA ESTATE
                </a>
                <div class="hidden md:flex items-center space-x-12">
                    <a href="#home" class="text-lg font-light uppercase tracking-[0.2em] text-white/90 hover:text-amber-400 transition-all duration-500 border-b-2 border-transparent hover:border-amber-400 pb-2">Home</a>
                    <a href="#about" class="text-lg font-light uppercase tracking-[0.2em] text-white/90 hover:text-amber-400 transition-all duration-500 border-b-2 border-transparent hover:border-amber-400 pb-2">About Us</a>
                    <a href="#contact" class="text-lg font-light uppercase tracking-[0.2em] text-white/90 hover:text-amber-400 transition-all duration-500 border-b-2 border-transparent hover:border-amber-400 pb-2">Contact</a>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="/dashboard" class="text-sm font-bold uppercase tracking-[0.2em] text-amber-400 hover:text-white transition-all duration-500">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-light uppercase tracking-[0.2em] text-white/80 hover:text-amber-400 transition-all duration-500">Login</a>
                        <a href="{{ route('register') }}" class="px-5 py-3 bg-amber-500/20 hover:bg-amber-500 text-black font-bold uppercase tracking-[0.2em] text-xs sm:text-sm rounded-full border-2 border-amber-500/50 hover:border-amber-400 hover:scale-105 transition-all duration-500 shadow-lg hover:shadow-xl">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
            <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/55 to-black/85"></div>
        </div>
        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-extralight uppercase tracking-[0.34em] mb-8 bg-gradient-to-r from-white to-slate-200 bg-clip-text text-transparent leading-tight">
                Timeless <br> <span class="font-black text-amber-400 tracking-normal">Architecture</span>
            </h1>
            <p class="text-xl md:text-2xl text-slate-300 font-light tracking-[0.1em] mb-12 max-w-2xl mx-auto leading-relaxed">
                Curated Collection of Luxury Residences for Discerning Tastes
            </p>
            <a href="{{ route('properties.index') }}" class="inline-block px-12 py-6 bg-amber-500 hover:bg-amber-400 text-black font-bold uppercase tracking-[0.3em] text-lg rounded-full shadow-2xl hover:scale-105 transition-all duration-700">
                View Collection
            </a>
        </div>
    </section>

    <!-- About Us Section -->
    <section id="about" class="relative overflow-hidden bg-[#070707] py-28 sm:py-32">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-amber-400/60 to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-14 lg:grid-cols-[0.95fr_1.05fr] lg:items-center">
                <div>
                    <p class="mb-5 text-xs font-bold uppercase tracking-[0.45em] text-amber-400">About Molina Estate</p>
                    <h2 class="max-w-2xl text-4xl font-extralight uppercase leading-tight tracking-[0.18em] text-white sm:text-5xl lg:text-6xl">
                        Curated Estates, <span class="font-semibold text-amber-400">Quiet Prestige</span>
                    </h2>
                    <div class="mt-8 h-px w-24 bg-amber-400"></div>
                    <p class="mt-8 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg">
                        Molina Estate is built for clients who value privacy, architectural character, and a careful buying experience. Every residence is reviewed for location, finish, long-term value, and the quality of life it can offer beyond its price.
                    </p>
                    <p class="mt-5 max-w-2xl text-base leading-8 text-slate-400 sm:text-lg">
                        Our team connects refined property presentation with focused client guidance, so each inquiry feels personal, informed, and worthy of the estate being considered.
                    </p>

                    <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="border-l border-amber-400/70 pl-5">
                            <p class="text-3xl font-extralight text-white">25+</p>
                            <p class="mt-2 text-[10px] font-bold uppercase tracking-[0.28em] text-slate-500">Luxury Listings</p>
                        </div>
                        <div class="border-l border-amber-400/70 pl-5">
                            <p class="text-3xl font-extralight text-white">12</p>
                            <p class="mt-2 text-[10px] font-bold uppercase tracking-[0.28em] text-slate-500">Private Agents</p>
                        </div>
                        <div class="border-l border-amber-400/70 pl-5">
                            <p class="text-3xl font-extralight text-white">24/7</p>
                            <p class="mt-2 text-[10px] font-bold uppercase tracking-[0.28em] text-slate-500">Client Care</p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="relative min-h-[440px] overflow-hidden rounded-lg border border-amber-400/20 bg-cover bg-center shadow-2xl shadow-black/50 sm:col-span-2" style="background-image: url('https://images.unsplash.com/photo-1600607687920-4e3b72124a37?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-0 left-0 right-0 border-t border-white/10 bg-black/45 p-6 backdrop-blur-sm">
                            <p class="text-xs font-bold uppercase tracking-[0.35em] text-amber-300">Signature Standard</p>
                            <p class="mt-3 max-w-xl text-sm leading-6 text-slate-200">Elegant homes, verified details, and an experience shaped around discretion.</p>
                        </div>
                    </div>
                    <div class="rounded-lg border border-white/10 bg-white/[0.03] p-6">
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-amber-400">Selection</p>
                        <p class="mt-4 text-sm leading-7 text-slate-400">Properties are chosen for craftsmanship, setting, access, and enduring market appeal.</p>
                    </div>
                    <div class="rounded-lg border border-white/10 bg-white/[0.03] p-6">
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-amber-400">Service</p>
                        <p class="mt-4 text-sm leading-7 text-slate-400">Clients receive guided property matching, reservation support, and clear transaction updates.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="relative bg-black py-28 sm:py-32">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-14 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
                <div>
                    <p class="mb-5 text-xs font-bold uppercase tracking-[0.45em] text-amber-400">Private Consultation</p>
                    <h2 class="max-w-xl text-4xl font-extralight uppercase leading-tight tracking-[0.18em] text-white sm:text-5xl lg:text-6xl">
                        Begin Your <span class="font-semibold text-amber-400">Estate Journey</span>
                    </h2>
                    <p class="mt-8 max-w-xl text-base leading-8 text-slate-400 sm:text-lg">
                        Speak with Molina Estate for curated property options, reservation guidance, or a confidential review of the residence you want to list.
                    </p>
                    @guest
                        <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-amber-500 px-8 py-4 text-sm font-bold uppercase tracking-[0.22em] text-black shadow-2xl shadow-amber-950/30 transition duration-500 hover:bg-amber-400 hover:scale-105">
                                Register
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-white/30 px-8 py-4 text-sm font-bold uppercase tracking-[0.22em] text-white transition duration-500 hover:border-amber-400 hover:text-amber-300">
                                Login
                            </a>
                        </div>
                    @endguest
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    <a href="mailto:inquiries@molinaestate.com" class="group rounded-lg border border-amber-400/20 bg-[#0c0c0c] p-7 transition duration-500 hover:border-amber-400/70 hover:bg-amber-400/[0.06]">
                        <span class="block text-[10px] font-bold uppercase tracking-[0.35em] text-amber-400">Email</span>
                        <span class="mt-5 block break-words text-sm leading-7 text-slate-300 transition group-hover:text-white">inquiries@molinaestate.com</span>
                    </a>
                    <a href="tel:+15559876543" class="group rounded-lg border border-amber-400/20 bg-[#0c0c0c] p-7 transition duration-500 hover:border-amber-400/70 hover:bg-amber-400/[0.06]">
                        <span class="block text-[10px] font-bold uppercase tracking-[0.35em] text-amber-400">Phone</span>
                        <span class="mt-5 block text-sm leading-7 text-slate-300 transition group-hover:text-white">+1 (555) 987-6543</span>
                    </a>
                    <div class="rounded-lg border border-amber-400/20 bg-[#0c0c0c] p-7 transition duration-500 hover:border-amber-400/70 hover:bg-amber-400/[0.06]">
                        <span class="block text-[10px] font-bold uppercase tracking-[0.35em] text-amber-400">Office</span>
                        <span class="mt-5 block text-sm leading-7 text-slate-300">123 Elite Ave, Prestige District</span>
                    </div>

                    <div class="rounded-lg border border-white/10 bg-white/[0.03] p-7 md:col-span-3">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Response</p>
                                <p class="mt-3 text-sm text-slate-200">Within one business day</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Specialty</p>
                                <p class="mt-3 text-sm text-slate-200">Luxury buying and listing support</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500">Availability</p>
                                <p class="mt-3 text-sm text-slate-200">Private viewings by appointment</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/10 py-12 bg-slate-950/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500 uppercase tracking-[0.3em]">
            &copy; {{ date('Y') }} Molina Estate. All rights reserved. | Crafted for Excellence.
        </div>
    </footer>

</body>
</html>
