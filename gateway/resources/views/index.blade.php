<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Rasa Nusantara - Cita Rasa Otentik</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600;700&amp;family=Libre+Caslon+Text:wght@400;700&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
    <!-- Tailwind Configuration -->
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
    <style>
        body {
            background-color: #fbf9f4;
            color: #1b1c19;
            overflow-x: hidden;
        }

        .batik-overlay {
            position: absolute;
            inset: 0;
            opacity: 0.03;
            pointer-events: none;
            background-image: url("https://www.transparenttextures.com/patterns/batik-fabric.png");
            z-index: 0;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(226, 191, 185, 0.3);
        }

        .chef-card-shadow {
            box-shadow: 0px 4px 20px rgba(45, 45, 45, 0.05);
        }

        .vertical-accent {
            border-left: 2px solid #800000;
            padding-left: 16px;
        }
    </style>
</head>
<body class="font-body-md text-body-md">
<!-- Top Navigation Bar -->
<nav class="bg-surface shadow-sm fixed top-0 w-full z-50">
    <div class="flex justify-between items-center px-margin-page py-4 w-full max-w-container-max mx-auto">
        <a href="{{ route('index') }}" class="font-headline-lg text-headline-lg font-bold text-primary">
            Rasa Nusantara
        </a>
        <div class="flex items-center gap-gutter">
            <a href="{{ route('catalog') }}" class="text-on-surface-variant hover:text-primary transition-colors font-label-md">Menu Catalog</a>
            <a href="{{ route('login') }}" class="bg-primary-container text-on-primary px-6 py-2 font-label-md text-label-md rounded transition-transform active:scale-95">
                Staff Portal
            </a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="relative min-h-[80vh] flex items-center pt-20">
    <div class="batik-overlay"></div>
    <div class="max-w-container-max mx-auto px-margin-page grid grid-cols-1 lg:grid-cols-12 gap-gutter items-center relative z-10 w-full py-12">
        <div class="lg:col-span-6 space-y-stack-md">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/5 text-primary rounded-full">
                <span class="material-symbols-outlined text-[18px]">workspace_premium</span>
                <span class="font-label-md text-label-md uppercase tracking-wider">High-End Culinary Heritage</span>
            </div>
            <h1 class="font-display-lg text-display-lg text-primary max-w-xl">
                Cita Rasa Otentik Nusantara
            </h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-lg">
                Discover the soul of Indonesia through our curated recipes and legendary dishes. A sanctuary where professional culinary management meets the richness of ancestral heritage.
            </p>
            <div class="flex flex-wrap gap-4 pt-4">
                <a href="{{ route('catalog') }}" class="bg-primary text-on-primary px-8 py-4 rounded-lg font-title-lg text-title-lg hover:shadow-lg transition-all active:scale-95 inline-block">
                    View Menu Catalog
                </a>
            </div>
        </div>
        <div class="lg:col-span-6 relative group h-[450px] w-full">
            <div class="absolute inset-0 bg-primary-container rounded-3xl rotate-3 scale-95 opacity-10 group-hover:rotate-6 transition-transform"></div>
            <div class="absolute inset-0 overflow-hidden rounded-3xl chef-card-shadow transition-all duration-700 opacity-100 translate-y-0">
                <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1200&q=80" alt="Rijsttafel Spread">
            </div>
            <div class="absolute -bottom-6 -left-6 glass-card p-6 rounded-xl chef-card-shadow max-w-[240px] transition-all duration-700 opacity-100 translate-y-0">
                <p class="font-title-lg text-title-lg text-primary mb-1">Featured Dish</p>
                <p class="font-body-md text-body-md text-secondary">Rijsttafel Heritage Plate</p>
            </div>
        </div>
    </div>
</section>

<!-- Chef's Recommendation Section -->
<section class="py-stack-lg bg-surface relative overflow-hidden">
    <div class="batik-overlay"></div>
    <div class="max-w-container-max mx-auto px-margin-page relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter items-center">
            <div class="relative h-96 rounded-2xl overflow-hidden shadow-lg">
                <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80" class="w-full h-full object-cover" alt="Heritage Interior">
            </div>
            <div class="space-y-stack-md">
                <h2 class="font-display-lg text-display-lg text-primary">A Legacy of Taste</h2>
                <div class="vertical-accent">
                    <p class="font-body-lg text-body-lg text-on-surface-variant">
                        Founded on the principles of authenticity and excellence, Rasa Nusantara is more than a restaurant—it is a living archive of Indonesia's vast culinary landscape. We bring centuries-old recipes from the royal courts of Java to the coastal villages of Sumatra into a modern, professional setting.
                    </p>
                </div>
                <p class="font-body-md text-body-md text-on-surface-variant">
                    Our journey began with a simple mission: to preserve the soul of Indonesian cooking while elevating it to the global stage. Every spice is hand-selected, every technique is traditionally rooted, and every plate tells a story of our archipelago's rich heritage.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-stack-lg bg-surface-container-low relative">
    <div class="batik-overlay"></div>
    <div class="max-w-container-max mx-auto px-margin-page relative z-10">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-stack-lg">
            <div class="vertical-accent">
                <h2 class="font-headline-lg text-headline-lg text-primary">Chef's Recommendation</h2>
                <p class="font-body-md text-body-md text-on-surface-variant max-w-md mt-2">
                    Hand-selected by our master chefs, these iconic dishes represent the pinnacle of Indonesian regional excellence.
                </p>
            </div>
            <a href="{{ route('catalog') }}" class="bg-primary text-on-primary px-6 py-3 rounded-lg font-label-md text-label-md hover:shadow-lg transition-all active:scale-95 flex items-center gap-2">
                View More Menu <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </a>
        </div>
        <!-- Recommendation Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            <!-- Rendang -->
            <div class="group bg-white rounded-xl overflow-hidden chef-card-shadow border border-outline-variant hover:border-primary transition-all duration-700">
                <div class="h-64 relative overflow-hidden">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1606491956689-2ea866880c84?auto=format&fit=crop&w=1200&q=80" alt="Beef Rendang">
                    <div class="absolute top-4 right-4 bg-primary text-on-primary font-label-md text-label-md px-3 py-1 rounded">
                        West Sumatra
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="font-title-lg text-title-lg text-on-surface mb-2">Rendang Daging Sapi</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-4">Sumatran slow-cooked beef in a complex spice blend and coconut milk until tender and dry.</p>
                    <div class="flex justify-between items-center border-t border-outline-variant pt-4">
                        <div class="flex items-center gap-1 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[16px]">local_fire_department</span>
                            <span class="font-label-md text-label-md">High Intensity</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sate Lilit -->
            <div class="group bg-white rounded-xl overflow-hidden chef-card-shadow border border-outline-variant hover:border-primary transition-all duration-700">
                <div class="h-64 relative overflow-hidden">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1200&q=80" alt="Sate Lilit">
                    <div class="absolute top-4 right-4 bg-primary text-on-primary font-label-md text-label-md px-3 py-1 rounded">
                        Bali
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="font-title-lg text-title-lg text-on-surface mb-2">Sate Lilit Ikan</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-4">Balinese minced fish satay mixed with grated coconut and aromatic base genep paste, grilled on lemongrass skewers.</p>
                    <div class="flex justify-between items-center border-t border-outline-variant pt-4">
                        <div class="flex items-center gap-1 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[16px]">restaurant</span>
                            <span class="font-label-md text-label-md">Signature</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Gudeg -->
            <div class="group bg-white rounded-xl overflow-hidden chef-card-shadow border border-outline-variant hover:border-primary transition-all duration-700">
                <div class="h-64 relative overflow-hidden">
                    <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="https://images.unsplash.com/photo-1625398407796-82650a8c135f?auto=format&fit=crop&w=1200&q=80" alt="Gudeg Jogja">
                    <div class="absolute top-4 right-4 bg-primary text-on-primary font-label-md text-label-md px-3 py-1 rounded">
                        DI Yogyakarta
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="font-title-lg text-title-lg text-on-surface mb-2">Gudeg Jogja</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant mb-4">Slow-cooked young jackfruit in palm sugar, teak leaves, coconut milk, and hard-boiled eggs.</p>
                    <div class="flex justify-between items-center border-t border-outline-variant pt-4">
                        <div class="flex items-center gap-1 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[16px]">favorite</span>
                            <span class="font-label-md text-label-md">Most Loved</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-surface-container-lowest border-t border-outline-variant">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter px-margin-page py-stack-lg max-w-container-max mx-auto">
        <div class="space-y-stack-sm">
            <div class="font-headline-md text-headline-md text-primary">Rasa Nusantara</div>
            <p class="font-body-md text-body-md text-secondary max-w-xs">
                Celebrating the art of Indonesian cuisine through professional culinary standards and cultural preservation.
            </p>
        </div>
        <div class="space-y-stack-sm">
            <h5 class="font-title-lg text-title-lg text-primary">Quick Links</h5>
            <ul class="space-y-2">
                <li><a href="{{ route('index') }}" class="text-secondary hover:text-primary transition-colors">Home</a></li>
                <li><a href="{{ route('catalog') }}" class="text-secondary hover:text-primary transition-colors">Menu Catalog</a></li>
                <li><a href="{{ route('login') }}" class="text-secondary hover:text-primary transition-colors">Staff Portal</a></li>
            </ul>
        </div>
        <div>
            <div class="bg-surface p-6 rounded-xl border border-outline-variant relative overflow-hidden shadow-sm">
                <h5 class="font-title-lg text-title-lg mb-2 text-primary">Visit Our Kitchen</h5>
                <p class="text-on-surface-variant text-sm font-bold mb-1">Open: 10:00 AM - 10:00 PM</p>
                <p class="text-on-surface-variant text-xs mb-4">Monday - Sunday</p>
            </div>
        </div>
    </div>
    <div class="border-t border-outline-variant/30 px-margin-page py-4 max-w-container-max mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="font-body-md text-body-md text-secondary">© 2026 Rasa Nusantara. All rights reserved.</p>
        <p class="font-headline-md text-headline-md text-primary">Made in Indonesia</p>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    entry.target.classList.remove('opacity-0', 'translate-y-10');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.chef-card-shadow').forEach(el => {
            el.classList.add('transition-all', 'duration-700', 'opacity-0', 'translate-y-10');
            observer.observe(el);
        });
    });
</script>
</body>
</html>
