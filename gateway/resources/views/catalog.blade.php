<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Menu Catalog | Rasa Nusantara</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:wght@400;600;700&amp;family=Hanken+Grotesk:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
    <style>
        .mega-mendung-overlay {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 50 Q 25 25 50 50 T 100 50' fill='none' stroke='%23800000' stroke-width='0.5' opacity='0.05'/%3E%3C/svg%3E");
        }
        .menu-card:hover .dish-image {
            transform: scale(1.05);
        }
        .custom-scrollbar::-webkit-scrollbar {
            height: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #800000;
            border-radius: 10px;
        }
        .menu-item-hidden {
            display: none !important;
        }
        @keyframes fadeInZoom {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-item {
            animation: fadeInZoom 0.4s ease-out forwards;
        }
    </style>
    <!-- Tailwind Config -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-primary": "#ffffff",
                        "primary-fixed": "#ffdad4",
                        "surface-bright": "#fbf9f4",
                        "surface-dim": "#dbdad5",
                        "on-surface": "#1b1c19",
                        "on-tertiary-container": "#99a9ba",
                        "tertiary-container": "#2f3e4c",
                        "on-tertiary-fixed": "#0d1d2a",
                        "on-error": "#ffffff",
                        "outline": "#8e706c",
                        "on-error-container": "#93000a",
                        "on-primary-container": "#ff8371",
                        "tertiary-fixed-dim": "#b8c8da",
                        "inverse-on-surface": "#f2f1ec",
                        "surface-container-lowest": "#ffffff",
                        "on-tertiary-fixed-variant": "#394857",
                        "primary-container": "#800000",
                        "background": "#fbf9f4",
                        "secondary": "#5f5e5e",
                        "on-primary-fixed-variant": "#8f0f07",
                        "surface-container-high": "#eae8e3",
                        "surface-container-highest": "#e4e2dd",
                        "on-surface-variant": "#5a413d",
                        "surface-tint": "#b22b1d",
                        "on-secondary-fixed-variant": "#474747",
                        "secondary-fixed": "#e4e2e1",
                        "on-background": "#1b1c19",
                        "inverse-surface": "#30312e",
                        "surface-container": "#f0eee9",
                        "surface-container-low": "#f5f3ee",
                        "on-tertiary": "#ffffff",
                        "inverse-primary": "#ffb4a8",
                        "primary": "#570000",
                        "secondary-container": "#e4e2e1",
                        "tertiary": "#192836",
                        "on-secondary": "#ffffff",
                        "tertiary-fixed": "#d4e4f6",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "secondary-fixed-dim": "#c8c6c6",
                        "on-secondary-fixed": "#1b1c1c",
                        "on-secondary-container": "#656464",
                        "surface-variant": "#e4e2dd",
                        "surface": "#fbf9f4",
                        "primary-fixed-dim": "#ffb4a8",
                        "outline-variant": "#e2bfb9",
                        "on-primary-fixed": "#410000"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "stack-lg": "40px",
                        "container-max": "1440px",
                        "stack-md": "24px",
                        "stack-xs": "4px",
                        "stack-sm": "12px",
                        "margin-page": "48px",
                        "gutter": "24px",
                        "unit": "8px"
                    },
                    "fontFamily": {
                        "label-md": ["Hanken Grotesk"],
                        "display-lg": ["Libre Caslon Text"],
                        "body-lg": ["Hanken Grotesk"],
                        "body-md": ["Hanken Grotesk"],
                        "title-lg": ["Hanken Grotesk"],
                        "headline-lg": ["Libre Caslon Text"],
                        "headline-md": ["Libre Caslon Text"]
                    },
                    "fontSize": {
                        "label-md": ["12px", {"lineHeight": "1", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "body-lg": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "body-md": ["14px", {"lineHeight": "1.5", "fontWeight": "400"}],
                        "title-lg": ["20px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "headline-lg": ["32px", {"lineHeight": "1.2", "fontWeight": "600"}],
                        "headline-md": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}]
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background text-on-surface font-body-md selection:bg-primary-fixed selection:text-primary">
<!-- Top Navigation Bar -->
<nav class="fixed top-0 z-50 w-full bg-surface shadow-sm transition-all duration-300" id="main-nav">
    <div class="flex justify-between items-center px-margin-page py-4 w-full max-w-container-max mx-auto">
        <div class="flex items-center gap-8">
            <a class="font-headline-lg text-headline-lg font-bold text-primary" href="{{ route('index') }}">Rasa Nusantara</a>
            <div class="hidden md:flex gap-6 items-center">
                <a class="text-primary border-b-2 border-primary font-bold pb-1 transition-colors duration-200" href="{{ route('catalog') }}">Menu Catalog</a>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('login') }}" class="bg-primary-container text-on-primary px-6 py-2 rounded-lg font-label-md hover:bg-primary active:scale-95 transition-all">
                Staff Portal
            </a>
        </div>
    </div>
</nav>

<!-- Main Content Area -->
<main class="pt-24 pb-stack-lg min-h-screen">
    <div class="max-w-container-max mx-auto px-margin-page">
        <!-- Hero Section -->
        <header class="mb-8 relative overflow-hidden rounded-xl h-64 flex items-center px-12">
            <div class="absolute inset-0 z-0">
                <div class="w-full h-full bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80')"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-black/60 to-transparent"></div>
            </div>
            <div class="relative z-10 text-on-primary">
                <h1 class="font-display-lg text-display-lg mb-2">Our Culinary Heritage</h1>
                <p class="font-body-lg text-body-lg max-w-md opacity-90">Experience the authentic taste of Indonesia through our curated selection of traditional recipes passed down through generations.</p>
            </div>
        </header>

        <!-- Filters -->
        <section class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex gap-4 overflow-x-auto pb-2 custom-scrollbar" id="filter-container">
                    <button class="filter-btn whitespace-nowrap px-6 py-2 rounded-full border-2 font-label-md transition-all bg-primary text-on-primary border-primary" data-category="all">All Dishes</button>
                    @foreach($categories as $category)
                        <button class="filter-btn whitespace-nowrap px-6 py-2 rounded-full border-2 font-label-md hover:border-primary hover:text-primary transition-all border-outline-variant text-on-surface-variant" data-category="{{ $category['name'] }}">{{ $category['name'] }}</button>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Menu Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-gutter" id="menu-grid">
            @forelse($menus as $menu)
                <div class="menu-card group bg-white rounded-xl overflow-hidden border border-slate-200/50 shadow-sm hover:shadow-xl transition-all duration-500 flex flex-col animate-item" data-category="{{ $menu['category']['name'] }}">
                    <div class="h-56 overflow-hidden relative">
                        <img alt="{{ $menu['name'] }}" class="dish-image w-full h-full object-cover transition-transform duration-500" src="{{ $menu['photo_url'] ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80' }}">
                        @if($menu['is_discount_active'])
                            <div class="absolute top-4 left-4 bg-error text-on-primary font-label-md text-label-md px-3 py-1 rounded shadow-md">
                                Save {{ $menu['discount_percentage'] }}%
                            </div>
                        @endif
                    </div>
                    <div class="p-6 flex-grow flex flex-col">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-title-lg text-title-lg text-primary">{{ $menu['name'] }}</h3>
                            <span class="font-label-md text-[10px] uppercase tracking-wider bg-surface-container px-2 py-1 rounded border border-outline-variant">{{ $menu['category']['name'] }}</span>
                        </div>
                        <p class="text-on-surface-variant text-sm line-clamp-2 mb-4">{{ $menu['description'] }}</p>
                        <div class="mt-auto flex items-center justify-between pt-4 border-t border-outline-variant/10">
                            <div>
                                @if($menu['is_discount_active'])
                                    <div class="text-error font-title-lg font-bold">Rp {{ number_format($menu['dynamic_price'], 0, ',', '.') }}</div>
                                    <div class="text-secondary line-through text-xs">Rp {{ number_format($menu['base_price'], 0, ',', '.') }}</div>
                                @else
                                    <div class="text-on-surface font-title-lg font-bold">Rp {{ number_format($menu['base_price'], 0, ',', '.') }}</div>
                                @endif
                            </div>
                            <a class="flex items-center gap-2 text-primary font-bold hover:underline" href="{{ route('detail', $menu['id']) }}">Details <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center text-on-surface-variant">
                    <span class="material-symbols-outlined text-4xl mb-2">restaurant_menu</span>
                    <p>No menus available at the moment.</p>
                </div>
            @endforelse
        </div>
    </div>
</main>

<!-- Professional Footer -->
<footer class="bg-surface-container-lowest border-t border-outline-variant mt-12">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter px-margin-page py-stack-lg max-w-container-max mx-auto relative">
        <div class="mega-mendung-overlay absolute inset-0 opacity-[0.02] pointer-events-none"></div>
        <div class="space-y-4 relative z-10">
            <h3 class="font-headline-md text-headline-md text-primary">Rasa Nusantara</h3>
            <p class="text-on-surface-variant font-body-md max-w-xs">Preserving the culinary heritage of Indonesia through modern craftsmanship and authentic flavors.</p>
        </div>
        <div class="space-y-4 relative z-10">
            <h5 class="font-title-lg text-title-lg text-primary">Navigation</h5>
            <ul class="space-y-2">
                <li><a href="{{ route('index') }}" class="text-secondary hover:text-primary transition-colors">Home</a></li>
                <li><a href="{{ route('catalog') }}" class="text-secondary hover:text-primary transition-colors">Catalog</a></li>
                <li><a href="{{ route('login') }}" class="text-secondary hover:text-primary transition-colors">Staff Portal</a></li>
            </ul>
        </div>
        <div class="relative z-10">
            <div class="bg-surface p-6 rounded-xl border border-outline-variant relative overflow-hidden shadow-sm">
                <h5 class="font-title-lg text-title-lg mb-2 text-primary">Visit Our Kitchen</h5>
                <p class="text-on-surface-variant text-sm font-bold mb-1">Open: 10:00 AM - 10:00 PM</p>
                <p class="text-on-surface-variant text-xs mb-4">Monday - Sunday</p>
            </div>
        </div>
        <div class="col-span-1 md:col-span-3 pt-stack-md border-t border-outline-variant/10 mt-8">
            <p class="text-secondary-fixed-dim font-body-md text-center">© 2026 Rasa Nusantara Restaurant. All rights reserved.</p>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const filterBtns = document.querySelectorAll('.filter-btn');
        const menuItems = document.querySelectorAll('.menu-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const category = btn.getAttribute('data-category');

                // Update Button Styles
                filterBtns.forEach(b => {
                    b.classList.remove('bg-primary', 'text-on-primary', 'border-primary');
                    b.classList.add('border-outline-variant', 'text-on-surface-variant');
                });
                btn.classList.add('bg-primary', 'text-on-primary', 'border-primary');
                btn.classList.remove('border-outline-variant', 'text-on-surface-variant');

                // Filter Items with Animation
                menuItems.forEach(item => {
                    const itemCategory = item.getAttribute('data-category');
                    
                    if (category === 'all' || itemCategory === category) {
                        item.classList.remove('menu-item-hidden');
                        item.style.animation = 'none';
                        item.offsetHeight; // trigger reflow
                        item.style.animation = null;
                    } else {
                        item.classList.add('menu-item-hidden');
                    }
                });
            });
        });

        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('main-nav');
            if (window.scrollY > 20) {
                nav.classList.add('py-2', 'shadow-md');
                nav.classList.remove('py-4', 'shadow-sm');
            } else {
                nav.classList.add('py-4', 'shadow-sm');
                nav.classList.remove('py-2', 'shadow-md');
            }
        });
    });
</script>
</body>
</html>
