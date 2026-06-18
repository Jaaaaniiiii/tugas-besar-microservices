<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $menu['name'] }} | Rasa Nusantara</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:wght@400;600;700&amp;family=Hanken+Grotesk:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
    <style>
        .mega-mendung-overlay {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 50 Q 25 25 50 50 T 100 50' fill='none' stroke='%23800000' stroke-width='0.5' opacity='0.05'/%3E%3C/svg%3E");
        }
        .checked-item {
            text-decoration: line-through;
            opacity: 0.4;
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
<body class="bg-background text-on-surface font-body-md">
<!-- Top Navigation Bar -->
<nav class="fixed top-0 z-50 w-full bg-surface shadow-sm">
    <div class="flex justify-between items-center px-margin-page py-4 w-full max-w-container-max mx-auto">
        <a class="font-headline-lg text-headline-lg font-bold text-primary" href="{{ route('index') }}">Rasa Nusantara</a>
        <div class="flex items-center gap-gutter">
            <a class="text-primary font-bold pb-1 transition-colors duration-200" href="{{ route('catalog') }}">Menu Catalog</a>
            <a href="{{ route('login') }}" class="bg-primary-container text-on-primary px-6 py-2 rounded-lg font-label-md hover:bg-primary active:scale-95 transition-all">
                Staff Portal
            </a>
        </div>
    </div>
</nav>

<!-- Main Detail Canvas -->
<main class="pt-24 pb-stack-lg min-h-screen">
    <div class="max-w-container-max mx-auto px-margin-page">
        <!-- Back Link -->
        <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 text-primary font-bold mb-6 hover:underline">
            <span class="material-symbols-outlined text-sm">west</span> Back to Catalog
        </a>

        <!-- Menu Details Card -->
        <div class="bg-white rounded-2xl overflow-hidden border border-outline-variant/35 shadow-lg grid grid-cols-1 lg:grid-cols-12 mb-8">
            <div class="lg:col-span-5 h-[350px] lg:h-full min-h-[300px]">
                <img class="w-full h-full object-cover" src="{{ $menu['photo_url'] ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80' }}" alt="{{ $menu['name'] }}">
            </div>
            <div class="lg:col-span-7 p-8 lg:p-12 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start gap-4 mb-4">
                        <span class="bg-primary-fixed text-on-primary-fixed-variant px-3 py-1 font-label-md rounded text-xs uppercase tracking-wider">{{ $menu['category']['name'] }}</span>
                        @if($menu['is_discount_active'])
                            <span class="bg-error text-on-primary px-3 py-1 font-label-md rounded text-xs uppercase tracking-wider">Promo Happy Hour ({{ $menu['discount_percentage'] }}% Off)</span>
                        @endif
                    </div>
                    <h1 class="font-display-lg text-display-lg text-primary mb-4">{{ $menu['name'] }}</h1>
                    <p class="text-on-surface-variant font-body-lg mb-8 leading-relaxed">{{ $menu['description'] ?: 'Cita rasa otentik buatan koki handal kami.' }}</p>
                </div>
                
                <div class="border-t border-outline-variant/10 pt-6">
                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-xs text-on-surface-variant uppercase tracking-wider mb-1">Price</p>
                            @if($menu['is_discount_active'])
                                <div class="flex items-baseline gap-2">
                                    <span class="text-error font-display-lg text-headline-lg font-bold">Rp {{ number_format($menu['dynamic_price'], 0, ',', '.') }}</span>
                                    <span class="text-secondary line-through text-base">Rp {{ number_format($menu['base_price'], 0, ',', '.') }}</span>
                                </div>
                                <span class="text-xs text-error font-label-md">*Berlaku jam {{ substr($menu['discount_start_time'], 0, 5) }} - {{ substr($menu['discount_end_time'], 0, 5) }}</span>
                            @else
                                <span class="text-primary font-display-lg text-headline-lg font-bold">Rp {{ number_format($menu['base_price'], 0, ',', '.') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Secret Recipe Area -->
        <section class="bg-white rounded-2xl border border-outline-variant/35 shadow-md overflow-hidden relative">
            <div class="mega-mendung-overlay absolute inset-0 opacity-[0.02] pointer-events-none"></div>
            @if($recipe)
                <div class="bg-primary-container/20 px-8 py-6 border-b border-outline-variant/20 flex items-center justify-between">
                    <div>
                        <h2 class="font-headline-md text-headline-md text-primary flex items-center gap-2">
                            <span class="material-symbols-outlined">menu_book</span> Resep Rahasia Internal Koki
                        </h2>
                        <p class="text-xs text-on-surface-variant mt-1">Hanya staf terotentikasi yang dapat melihat resep rahasia ini.</p>
                    </div>
                    <div class="flex gap-6 text-on-surface-variant font-label-md text-xs uppercase tracking-wider">
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">schedule</span> {{ $recipe['prep_time_minutes'] }} min prep</span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">groups</span> {{ $recipe['servings'] }} servings</span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-sm">local_fire_department</span> {{ $recipe['intensity'] }} Intensity</span>
                    </div>
                </div>
                
                <div class="p-8 grid grid-cols-12 gap-8">
                    <!-- Ingredients -->
                    <div class="col-span-12 md:col-span-5 border-r border-outline-variant/10 pr-0 md:pr-8">
                        <h4 class="font-title-lg text-title-lg text-primary mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined">kitchen</span> Bahan Baku
                        </h4>
                        <div class="space-y-3">
                            @foreach($recipe['ingredients'] as $ing)
                                <div class="flex items-center justify-between py-2 border-b border-outline-variant/10 group cursor-pointer" onclick="this.classList.toggle('checked-item')">
                                    <div class="flex items-center gap-3">
                                        <div class="w-4 h-4 border border-primary flex items-center justify-center rounded-sm">
                                            <span class="material-symbols-outlined text-[10px] text-primary hidden group-hover:block">done</span>
                                        </div>
                                        <span class="font-body-md text-on-surface">{{ $ing['name'] }}</span>
                                    </div>
                                    <span class="font-label-md text-on-surface-variant font-bold">{{ $ing['quantity'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Steps -->
                    <div class="col-span-12 md:col-span-7">
                        <h4 class="font-title-lg text-title-lg text-primary mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined">restaurant_menu</span> Instruksi Memasak
                        </h4>
                        <div class="space-y-6">
                            @foreach($recipe['steps'] as $step)
                                <div class="flex gap-4">
                                    <span class="font-headline-md text-headline-md text-outline-variant/50 font-bold shrink-0">
                                        {{ str_pad($step['step_number'], 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <div>
                                        <p class="text-body-md text-on-surface leading-relaxed">{{ $step['instruction'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="p-12 text-center">
                    <span class="material-symbols-outlined text-primary text-5xl mb-4">lock</span>
                    <h3 class="font-headline-md text-headline-md text-primary mb-2">Resep Rahasia Koki Terkunci</h3>
                    <p class="text-on-surface-variant max-w-md mx-auto mb-6">Untuk melihat bahan rahasia, cara memasak, dan petunjuk takaran, silakan login ke Portal Staf terlebih dahulu.</p>
                    <a href="{{ route('login') }}" class="bg-primary text-on-primary px-8 py-3 rounded-lg font-label-md text-label-md hover:bg-primary-container inline-block active:scale-95 transition-all">
                        Login Ke Staff Portal
                    </a>
                </div>
            @endif
        </section>
    </div>
</main>

<footer class="bg-surface-container-lowest border-t border-outline-variant mt-12">
    <div class="px-margin-page py-8 max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="font-body-md text-body-md text-secondary">© 2026 Rasa Nusantara. All rights reserved.</p>
        <p class="font-headline-md text-headline-md text-primary">Made in Indonesia</p>
    </div>
</footer>
</body>
</html>
