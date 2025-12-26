<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?> - Professional Card Grading</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Global Font Style -->
    <style>
        html {
            font-size: 85%;
            scroll-behavior: smooth;
        }
        
        body { 
            font-family: 'Inter', sans-serif; 
        }
        
        /* Fix for WordPress Admin Bar */
        body.admin-bar header { 
            margin-top: 32px; 
        }
        
        @media screen and (max-width: 782px) {
            body.admin-bar header { 
                margin-top: 46px; 
            }
        }
    </style>
    
    <?php wp_head(); ?>
</head>
<body class="bg-white">

<!-- Header Navigation -->
<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-100">
    <div class="container mx-auto px-6 max-w-7xl">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="<?php echo home_url(); ?>" class="text-2xl font-bold text-gray-900">
                    CardGrade
                </a>
            </div>
            
            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8">
                <a href="#how-it-works" class="text-gray-600 hover:text-gray-900 transition-colors">How It Works</a>
                <a href="#pricing" class="text-gray-600 hover:text-gray-900 transition-colors">Pricing</a>
                <a href="#tracker" class="text-gray-600 hover:text-gray-900 transition-colors">Track Order</a>
                <a href="#" class="text-gray-600 hover:text-gray-900 transition-colors">Sign In</a>
                <a href="#pricing" class="bg-[#d97763] text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-[#c86652] transition-colors">
                    Start Submission
                </a>
            </nav>
            
            <!-- Mobile Menu Button -->
            <button class="md:hidden p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>
</header>

<!-- Hero Section -->
<section class="relative min-h-[50vh] flex items-center justify-center overflow-hidden pt-16 bg-gray-50">
    <!-- Decorative Elements -->
    <div class="absolute top-1/4 left-10 w-64 h-64 bg-[#d97763]/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-1/4 right-10 w-80 h-80 bg-[#a3b18a]/10 rounded-full blur-3xl"></div>
    
    <!-- Hero Content -->
    <div class="container mx-auto px-6 relative z-10 max-w-6xl">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 bg-white/95 backdrop-blur-sm border border-gray-200 rounded-full px-4 py-2 mb-8 shadow-sm">
                <span class="w-2 h-2 bg-[#a3b18a] rounded-full"></span>
                <span class="text-sm text-gray-700 font-medium">Trusted by Irish collectors</span>
            </div>

            <!-- Main Heading -->
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-gray-900 leading-tight mb-6">
                Professional Card Grading, <span class="text-[#d97763]">Simplified.</span>
            </h1>

            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-gray-900 max-w-2xl mx-auto mb-10 leading-relaxed">
                Drop off in-store or mail us your cards. We handle the rest — authentication, grading, and premium encapsulation.
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-16">
                <a href="#pricing" class="inline-flex items-center gap-2 bg-[#d97763] text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-[#c86652] transition-all duration-200 hover:-translate-y-0.5 shadow-lg">
                    Start Submission
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
                <a href="#tracker" class="inline-flex items-center gap-2 bg-white/95 backdrop-blur-sm text-gray-900 px-8 py-4 rounded-lg font-semibold text-lg border-2 border-gray-300 hover:bg-white transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Track Order
                </a>
            </div>

            <!-- Trust Indicators -->
            <div class="flex flex-wrap items-center justify-center gap-8 text-gray-900">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#a3b18a]" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm font-medium">Fast Turnaround</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#a3b18a]" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm font-medium">Secure Handling</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#a3b18a]" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm font-medium">Expert Graders</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="py-20 bg-white">
    <div class="container mx-auto px-6 max-w-6xl">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <span class="inline-block text-[#d97763] font-semibold text-sm mb-3 tracking-wide uppercase">
                The Process
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                How It Works
            </h2>
            <p class="text-gray-600 max-w-lg mx-auto text-lg">
                From submission to encapsulation, we make professional grading simple and transparent.
            </p>
        </div>

        <!-- Steps Grid -->
        <div class="grid md:grid-cols-3 gap-8 lg:gap-12">
            <!-- Step 1 -->
            <div class="relative group">
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 h-full">
                    <span class="absolute -top-3 -right-2 text-6xl font-bold text-gray-50 select-none">01</span>
                    
                    <div class="w-14 h-14 bg-[#d97763]/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-[#d97763]/15 transition-colors">
                        <svg class="w-7 h-7 text-[#d97763]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">
                        Drop Off or Ship
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Visit our store or mail your cards securely. We'll receive and catalog every item with care.
                    </p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="relative group">
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 h-full">
                    <span class="absolute -top-3 -right-2 text-6xl font-bold text-gray-50 select-none">02</span>
                    
                    <div class="w-14 h-14 bg-[#d97763]/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-[#d97763]/15 transition-colors">
                        <svg class="w-7 h-7 text-[#d97763]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">
                        We Grade & Verify
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Our expert team authenticates and grades each card using industry-standard criteria.
                    </p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="relative group">
                <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 h-full">
                    <span class="absolute -top-3 -right-2 text-6xl font-bold text-gray-50 select-none">03</span>
                    
                    <div class="w-14 h-14 bg-[#d97763]/10 rounded-xl flex items-center justify-center mb-6 group-hover:bg-[#d97763]/15 transition-colors">
                        <svg class="w-7 h-7 text-[#d97763]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">
                        Get Encapsulated
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Your cards are sealed in tamper-proof cases with official grade labels, ready to collect or sell.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tracker Section -->
<section id="tracker" class="py-16 bg-gray-50">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="max-w-2xl mx-auto text-center">
            <!-- Section Header -->
            <div class="flex items-center justify-center gap-3 mb-6">
                <div class="w-12 h-12 bg-[#d97763]/10 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#d97763]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>

            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Checking on your cards?
            </h2>
            <p class="text-gray-600 mb-10 text-lg">
                Enter your submission ID below to see the current status of your order.
            </p>

            <!-- WordPress Shortcode Integration -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                <?php echo do_shortcode('[card_tracker]'); ?>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="py-20 bg-white">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="text-center mb-16">
            <span class="inline-block text-[#d97763] font-semibold text-sm mb-3 tracking-wide uppercase">
                Pricing
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Simple, Transparent Pricing
            </h2>
            <p class="text-gray-600 max-w-lg mx-auto text-lg">
                Choose the service level that's right for your collection.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <!-- Standard Tier -->
            <div class="bg-white border-2 border-gray-200 rounded-2xl p-8 text-center hover:border-[#d97763] hover:shadow-lg transition-all duration-300">
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Standard</h3>
                <div class="text-5xl font-bold text-[#d97763] mb-4">
                    €15<span class="text-base text-gray-600 font-normal">/card</span>
                </div>
                <p class="text-gray-600 mb-6">Perfect for most collectors</p>
                <ul class="text-left space-y-3 mb-8">
                    <li class="flex items-center gap-2 text-gray-700">
                        <span class="text-[#a3b18a] font-bold">✓</span>
                        10-15 business day turnaround
                    </li>
                    <li class="flex items-center gap-2 text-gray-700">
                        <span class="text-[#a3b18a] font-bold">✓</span>
                        Professional authentication
                    </li>
                    <li class="flex items-center gap-2 text-gray-700">
                        <span class="text-[#a3b18a] font-bold">✓</span>
                        Premium encapsulation
                    </li>
                    <li class="flex items-center gap-2 text-gray-700">
                        <span class="text-[#a3b18a] font-bold">✓</span>
                        Online tracking
                    </li>
                </ul>
                <a href="#contact" class="block w-full bg-[#d97763] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#c86652] transition-colors">
                    Get Started
                </a>
            </div>

            <!-- Express Tier -->
            <div class="bg-white border-2 border-gray-200 rounded-2xl p-8 text-center hover:border-[#d97763] hover:shadow-lg transition-all duration-300">
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Express</h3>
                <div class="text-5xl font-bold text-[#d97763] mb-4">
                    €25<span class="text-base text-gray-600 font-normal">/card</span>
                </div>
                <p class="text-gray-600 mb-6">Fast-track your grading</p>
                <ul class="text-left space-y-3 mb-8">
                    <li class="flex items-center gap-2 text-gray-700">
                        <span class="text-[#a3b18a] font-bold">✓</span>
                        5-7 business day turnaround
                    </li>
                    <li class="flex items-center gap-2 text-gray-700">
                        <span class="text-[#a3b18a] font-bold">✓</span>
                        Priority handling
                    </li>
                    <li class="flex items-center gap-2 text-gray-700">
                        <span class="text-[#a3b18a] font-bold">✓</span>
                        Premium encapsulation
                    </li>
                    <li class="flex items-center gap-2 text-gray-700">
                        <span class="text-[#a3b18a] font-bold">✓</span>
                        Real-time updates
                    </li>
                </ul>
                <a href="#contact" class="block w-full bg-[#d97763] text-white px-6 py-3 rounded-lg font-semibold hover:bg-[#c86652] transition-colors">
                    Get Started
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-gray-400 py-12">
    <div class="container mx-auto px-6 max-w-6xl">
        <div class="text-center">
            <div class="text-2xl font-bold text-white mb-4">Board & Brewed</div>
            <p class="mb-6">Professional card grading services in Ireland</p>
            
            <div class="flex flex-wrap justify-center gap-6 mb-6">
                <a href="#how-it-works" class="hover:text-[#d97763] transition-colors">How It Works</a>
                <a href="#tracker" class="hover:text-[#d97763] transition-colors">Track Order</a>
                <a href="#pricing" class="hover:text-[#d97763] transition-colors">Pricing</a>
                <a href="#contact" class="hover:text-[#d97763] transition-colors">Contact</a>
            </div>
            
            <div class="text-sm pt-6 border-t border-gray-800">
                &copy; <?php echo date('Y'); ?> Board & Brewed. All rights reserved.
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
