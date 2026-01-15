<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CLOUDY - Premium Coffee Experience</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,700|inter:300,400,500,600,700" rel="stylesheet" />

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-display { font-family: 'Playfair Display', serif; }
        .font-body { font-family: 'Inter', sans-serif; }

        @keyframes slide-in-right {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .animate-slide-in-right {
            animation: slide-in-right 0.3s ease-out;
        }
    </style>
</head>
<body class="antialiased bg-[#FFF8F0] font-body">

    <!-- Navigation -->
    <nav class="fixed w-full bg-[#FFF8F0]/95 backdrop-blur-sm z-50 border-b border-[#E8DCC8]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ url('/') }}">
                        <h1 class="text-3xl font-display font-bold text-[#8B6F47]">CLOUDY</h1>
                        <p class="text-xs text-[#A0826D] -mt-1">Premium Coffee</p>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Home</a>
                    <a href="#menu" class="text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Menu</a>
                    <a href="#about" class="text-[#8B6F47] hover:text-[#6B5437] transition font-medium">About</a>
                    <a href="#contact" class="text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Contact</a>
                </div>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-[#8B6F47] text-white rounded-full hover:bg-[#6B5437] transition font-medium">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Login</a>
                        <a href="{{ route('register') }}" class="px-6 py-2.5 bg-[#8B6F47] text-white rounded-full hover:bg-[#6B5437] transition font-medium">Sign Up</a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden text-[#8B6F47]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden border-t border-[#E8DCC8] bg-[#FFF8F0] pb-4">
                <div class="px-4 pt-2 pb-3 space-y-2">
                    <a href="#home" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Home</a>
                    <a href="#menu" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Menu</a>
                    <a href="#about" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">About</a>
                    <a href="#contact" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Contact</a>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Login</a>
                        <a href="{{ route('register') }}" class="block py-2 text-[#8B6F47] hover:text-[#6B5437] transition font-medium">Sign Up</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Message Notification -->
    @if(session('success'))
        <div class="fixed top-24 right-5 z-[9999] animate-slide-in-right">
            <div class="bg-green-500 text-white px-6 py-4 rounded-xl shadow-lg flex items-center space-x-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="fixed top-24 right-5 z-[9999] animate-slide-in-right">
            <div class="bg-red-500 text-white px-6 py-4 rounded-xl shadow-lg flex items-center space-x-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Hero Section -->
    <section id="home" class="pt-20 min-h-screen flex items-center bg-gradient-to-br from-[#FFF8F0] to-[#F5EDE0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                    <h1 class="text-5xl md:text-7xl font-display font-bold text-[#6B5437] leading-tight">
                        Experience Premium Coffee Like Never Before
                    </h1>
                    <p class="text-lg text-[#A0826D] leading-relaxed">
                        Experience the perfect blend of premium coffee beans, artisan craftsmanship, and cozy ambiance at CLOUDY. Where every sip is a journey.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="#menu" class="px-8 py-4 bg-[#8B6F47] text-white rounded-full hover:bg-[#6B5437] transition-all duration-300 font-medium shadow-lg hover:shadow-xl">
                            Explore Menu
                        </a>
                        <a href="{{ route('menu') }}" class="px-8 py-4 border-2 border-[#8B6F47] text-[#8B6F47] rounded-full hover:bg-[#8B6F47] hover:text-white transition-all duration-300 font-medium">
                            Order Now
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6 pt-8">
                        <div>
                            <h3 class="text-4xl font-display font-bold text-[#8B6F47]">50+</h3>
                            <p class="text-[#A0826D]">Coffee Variants</p>
                        </div>
                        <div>
                            <h3 class="text-4xl font-display font-bold text-[#8B6F47]">10k+</h3>
                            <p class="text-[#A0826D]">Happy Customers</p>
                        </div>
                        <div>
                            <h3 class="text-4xl font-display font-bold text-[#8B6F47]">4.9★</h3>
                            <p class="text-[#A0826D]">Rating</p>
                        </div>
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="relative">
                    <div class="relative z-10">
                        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=800&h=600&fit=crop"
                             alt="Coffee"
                             class="rounded-3xl shadow-2xl">
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-72 h-72 bg-[#E8DCC8] rounded-3xl -z-0"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-display font-bold text-[#6B5437] mb-4">Why Choose CLOUDY?</h2>
                <p class="text-[#A0826D] max-w-2xl mx-auto">We're committed to delivering an exceptional coffee experience</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-[#FFF8F0] rounded-2xl p-8 hover:shadow-xl transition group">
                    <div class="w-16 h-16 bg-gradient-to-br from-[#8B6F47] to-[#6B5437] rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-[#6B5437] mb-4">Premium Quality</h3>
                    <p class="text-[#A0826D]">Hand-selected beans from the finest coffee regions around the world.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-[#FFF8F0] rounded-2xl p-8 hover:shadow-xl transition group">
                    <div class="w-16 h-16 bg-gradient-to-br from-[#8B6F47] to-[#6B5437] rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-[#6B5437] mb-4">Fast Service</h3>
                    <p class="text-[#A0826D]">Quick preparation without compromising on quality or taste.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-[#FFF8F0] rounded-2xl p-8 hover:shadow-xl transition group">
                    <div class="w-16 h-16 bg-gradient-to-br from-[#8B6F47] to-[#6B5437] rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-display font-bold text-[#6B5437] mb-4">Cozy Atmosphere</h3>
                    <p class="text-[#A0826D]">Comfortable space perfect for work, meetings, or relaxation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="py-20 bg-[#FFF8F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h3 class="text-4xl md:text-5xl font-display font-bold text-[#6B5437] mb-4">Our Signature Menu</h3>
                <p class="text-[#A0826D] max-w-2xl mx-auto">Carefully crafted beverages that define our excellence</p>
            </div>

            @if($products->isEmpty())
                <!-- Empty State -->
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-[#E8DCC8] rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-[#A0826D]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-[#6B5437] mb-2 font-display">Menu Coming Soon</h3>
                    <p class="text-[#A0826D]">We're preparing amazing coffee for you!</p>
                </div>
            @else
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($products as $product)
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition group">
                            <div class="relative h-64 overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-[#F5EDE0] to-[#E8DCC8] flex items-center justify-center">
                                        <svg class="w-24 h-24 text-[#A0826D]" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M2,21H20V19H2M20,8H18V5H20M20,3H4V13A4,4 0 0,0 8,17H14A4,4 0 0,0 18,13V10H20A2,2 0 0,0 22,8V5C22,3.89 21.1,3 20,3Z"/>
                                        </svg>
                                    </div>
                                @endif

                                @if($product->is_featured)
                                    <div class="absolute top-4 right-4 bg-[#8B6F47] text-white px-3 py-1 rounded-full text-sm font-medium">
                                        Featured
                                    </div>
                                @endif

                                @if($product->stock <= 0)
                                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                        <span class="bg-red-500 text-white px-4 py-2 rounded-full font-semibold">Out of Stock</span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                <h4 class="text-2xl font-display font-bold text-[#6B5437] mb-2">{{ $product->name }}</h4>
                                <p class="text-[#A0826D] mb-4 line-clamp-2">{{ $product->description ?? 'Delicious handcrafted beverage' }}</p>
                                <div class="flex justify-between items-center">
                                    <span class="text-2xl font-bold text-[#8B6F47]">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @if($product->is_available && $product->stock > 0)
                                        <form action="{{ route('cart.add') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="px-6 py-2 bg-[#8B6F47] text-white rounded-full hover:bg-[#6B5437] transition">
                                                Order
                                            </button>
                                        </form>
                                    @else
                                        <button disabled class="px-6 py-2 bg-gray-400 text-white rounded-full cursor-not-allowed">
                                            Unavailable
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="text-center mt-12">
                <a href="{{ route('menu') }}" class="inline-block px-8 py-4 border-2 border-[#8B6F47] text-[#8B6F47] rounded-full hover:bg-[#8B6F47] hover:text-white transition font-medium">
                    View Full Menu
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=800&h=600&fit=crop"
                         alt="Coffee Shop Interior"
                         class="rounded-3xl shadow-2xl">
                </div>
                <div class="space-y-6">
                    <h2 class="text-4xl md:text-5xl font-display font-bold text-[#6B5437]">A space designed for comfort and inspiration</h2>

                    <div class="flex items-center space-x-4">
                        <div class="text-center">
                            <h3 class="text-4xl font-display font-bold text-[#8B6F47]">5+</h3>
                            <p class="text-[#A0826D] text-sm">Years of Excellence</p>
                        </div>
                    </div>

                    <p class="text-[#A0826D] leading-relaxed">
                        Founded in 2020, CLOUDY began with a simple vision: to create a sanctuary where exceptional coffee meets warm hospitality. Our passion for quality drives us to source the finest beans and perfect every brewing method.
                    </p>

                    <p class="text-[#A0826D] leading-relaxed">
                        Today, we're proud to be a gathering place for coffee lovers, remote workers, and friends catching up. Every cup we serve is a testament to our commitment to excellence.
                    </p>

                    <div class="grid grid-cols-2 gap-6 pt-6">
                        <div class="text-center p-4 bg-[#FFF8F0] rounded-xl">
                            <h4 class="text-3xl font-display font-bold text-[#8B6F47]">100%</h4>
                            <p class="text-[#A0826D]">Arabica Beans</p>
                        </div>
                        <div class="text-center p-4 bg-[#FFF8F0] rounded-xl">
                            <h4 class="text-3xl font-display font-bold text-[#8B6F47]">15+</h4>
                            <p class="text-[#A0826D]">Expert Baristas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 bg-[#FFF8F0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-display font-bold text-[#6B5437] mb-4">What Our Customers Say</h2>
                <p class="text-[#A0826D] max-w-2xl mx-auto">Real experiences from our beloved community</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="flex text-[#E8B86D] mb-4">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="text-[#6B5437] mb-6">"Best coffee shop in town! The ambiance is perfect for working and the coffee is absolutely delicious. CLOUDY is my go-to place."</p>
                    <div>
                        <p class="font-bold text-[#6B5437]">Anisa Safitri</p>
                        <p class="text-sm text-[#A0826D]">Entrepreneur</p>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="flex text-[#E8B86D] mb-4">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="text-[#6B5437] mb-6">"The baristas really know their craft. Every cup is consistent and delicious. Highly recommend the cappuccino!"</p>
                    <div>
                        <p class="font-bold text-[#6B5437]">Budi Wijaya</p>
                        <p class="text-sm text-[#A0826D]">Software Developer</p>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <div class="flex text-[#E8B86D] mb-4">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                    <p class="text-[#6B5437] mb-6">"Love the cozy atmosphere! Perfect place for meetings or just relaxing with a good book. Plus, their pastries are amazing!"</p>
                    <div>
                        <p class="font-bold text-[#6B5437]">Cindy Tania</p>
                        <p class="text-sm text-[#A0826D]">Content Creator</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h2 class="text-4xl md:text-5xl font-display font-bold text-[#6B5437] mb-6">Visit Us Today</h2>
                    <p class="text-[#A0826D] mb-8">Experience the CLOUDY difference. We're open daily to serve you the best coffee in town.</p>

                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-[#FFF8F0] rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-[#8B6F47]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-[#6B5437] mb-1">Address</h4>
                                <p class="text-[#A0826D]">Jl. Malioboro No. 123<br>Yogyakarta 55271, Indonesia</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-[#FFF8F0] rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-[#8B6F47]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-[#6B5437] mb-1">Hours</h4>
                                <p class="text-[#A0826D]">Monday - Friday: 7:00 AM - 10:00 PM<br>Saturday - Sunday: 8:00 AM - 11:00 PM</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-[#FFF8F0] rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-[#8B6F47]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-[#6B5437] mb-1">Contact</h4>
                                <p class="text-[#A0826D]">Phone: +62 274 123 4567<br>Email: hello@cloudycoffee.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-[#FFF8F0] rounded-2xl p-8">
                    <h3 class="text-2xl font-display font-bold text-[#6B5437] mb-6">Send Us a Message</h3>
                    <form class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-[#6B5437] mb-2">Name</label>
                            <input type="text" class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent" placeholder="Your name">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#6B5437] mb-2">Email</label>
                            <input type="email" class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent" placeholder="your@email.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#6B5437] mb-2">Message</label>
                            <textarea rows="4" class="w-full px-4 py-3 border border-[#E8DCC8] rounded-xl focus:ring-2 focus:ring-[#8B6F47] focus:border-transparent" placeholder="Your message..."></textarea>
                        </div>
                        <button type="submit" class="w-full px-6 py-3 bg-[#8B6F47] text-white rounded-xl hover:bg-[#6B5437] transition font-medium">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#6B5437] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-display font-bold mb-4">CLOUDY</h3>
                    <p class="text-[#E8DCC8]">Premium coffee experience in every cup.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-[#E8DCC8]">
                        <li><a href="#home" class="hover:text-white transition">Home</a></li>
                        <li><a href="#menu" class="hover:text-white transition">Menu</a></li>
                        <li><a href="#about" class="hover:text-white transition">About</a></li>
                        <li><a href="#contact" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Menu</h4>
                    <ul class="space-y-2 text-[#E8DCC8]">
                        <li><a href="{{ route('menu') }}" class="hover:text-white transition">All Products</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Cart</a></li>
                        <li><a href="{{ route('orders.index') }}" class="hover:text-white transition">My Orders</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-[#8B6F47] rounded-full flex items-center justify-center hover:bg-[#A0826D] transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-[#8B6F47] rounded-full flex items-center justify-center hover:bg-[#A0826D] transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-[#8B6F47] rounded-full flex items-center justify-center hover:bg-[#A0826D] transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-[#8B6F47] mt-8 pt-8 text-center text-[#E8DCC8]">
                <p>&copy; 2026 CLOUDY Coffee. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    // Close mobile menu if open
                    document.getElementById('mobile-menu').classList.add('hidden');
                }
            });
        });

        // Auto hide flash messages after 3 seconds
        setTimeout(function() {
            const flashMessages = document.querySelectorAll('.animate-slide-in-right');
            flashMessages.forEach(function(message) {
                message.style.transition = 'opacity 0.3s ease-out';
                message.style.opacity = '0';
                setTimeout(function() {
                    message.remove();
                }, 300);
            });
        }, 3000);
    </script>

</body>
</html>
