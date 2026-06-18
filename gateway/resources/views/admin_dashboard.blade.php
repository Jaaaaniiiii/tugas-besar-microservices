<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Admin Dashboard | Rasa Nusantara</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;600;700&amp;family=Libre+Caslon+Text:wght@400;600;700&amp;display=swap" rel="stylesheet">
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .pattern-overlay {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 35c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm60-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM78 51c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM44 88c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM25 5c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zm14 88c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM70 5c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23800000' fill-opacity='0.02' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md overflow-x-hidden">
<!-- Dashboard Sidebar Navigation -->
<aside class="h-screen w-64 fixed left-0 top-0 bg-surface-container dark:bg-surface-container-high flex flex-col py-stack-md border-r border-outline-variant z-50">
    <div class="px-6 mb-stack-lg">
        <h1 class="font-headline-md text-headline-md text-primary font-bold">Rasa Nusantara</h1>
        <p class="text-on-surface-variant font-label-md text-label-md mt-1">Admin Portal</p>
    </div>
    <nav class="flex-grow space-y-2">
        <!-- Dashboard Tab (Active) -->
        <a class="flex items-center gap-3 text-on-primary-fixed-variant font-bold border-l-4 border-primary pl-3 py-3 bg-surface-container-highest/30" href="{{ route('admin.dashboard') }}">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="font-label-md text-label-md uppercase">Dashboard</span>
        </a>
        <!-- Recipe Management Tab -->
        <a class="flex items-center gap-3 text-on-surface-variant pl-4 py-3 hover:bg-surface-container-highest dark:hover:bg-inverse-surface transition-all" href="{{ route('chef.recipes') }}">
            <span class="material-symbols-outlined">menu_book</span>
            <span class="font-label-md text-label-md uppercase">Recipes</span>
        </a>
    </nav>
    <div class="mt-auto px-4">
        <div class="flex items-center gap-3 p-3 bg-surface rounded-xl shadow-sm border border-outline-variant/10 mb-4">
            <div class="w-10 h-10 rounded-full overflow-hidden bg-primary-fixed">
                <span class="material-symbols-outlined text-4xl text-primary">account_circle</span>
            </div>
            <div>
                <p class="font-title-lg text-body-md font-bold">{{ $loggedUser['name'] ?? 'Administrator' }}</p>
                <p class="text-[10px] text-on-surface-variant uppercase tracking-wider">{{ $loggedUser['role'] ?? 'Admin' }}</p>
            </div>
        </div>
        <a href="{{ route('logout') }}" class="flex items-center gap-3 text-on-surface-variant pl-4 py-3 w-full hover:text-primary transition-colors">
            <span class="material-symbols-outlined">logout</span>
            <span class="font-label-md text-label-md uppercase">Logout</span>
        </a>
    </div>
</aside>

<!-- Main Content Canvas -->
<main class="ml-64 min-h-screen relative">
    <!-- Textural Overlay -->
    <div class="absolute inset-0 pattern-overlay pointer-events-none opacity-40"></div>
    <div class="relative px-margin-page py-stack-lg max-w-container-max mx-auto">
        <!-- Top Bar / Greeting -->
        <header class="flex justify-between items-center mb-stack-lg">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-primary font-bold">Selamat Pagi, Admin</h2>
                <p class="text-on-surface-variant">Kelola menu restoran di sini.</p>
            </div>
            <div>
                <button onclick="openModal('addMenuModal')" class="bg-primary text-on-primary px-6 py-3 rounded-lg font-label-md text-label-md hover:shadow-lg transition-all active:scale-95 flex items-center gap-2">
                    <span class="material-symbols-outlined">add</span> Tambah Menu
                </button>
            </div>
        </header>

        <!-- Alerts -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded mb-6 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Metrics Bento Grid -->
        <section class="grid grid-cols-1 gap-gutter mb-stack-lg md:grid-cols-3">
            <div class="bg-white p-6 rounded-xl border border-outline-variant/20 shadow-sm relative overflow-hidden">
                <p class="text-on-surface-variant font-label-md text-label-md uppercase tracking-widest mb-2">Total Menu Items</p>
                <p class="text-primary font-bold text-4xl">{{ count($menus) }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl border border-outline-variant/20 shadow-sm relative overflow-hidden">
                <p class="text-on-surface-variant font-label-md text-label-md uppercase tracking-widest mb-2">Total Categories</p>
                <p class="text-primary font-bold text-4xl">{{ count($categories) }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl border border-outline-variant/20 shadow-sm relative overflow-hidden border-l-4 border-l-primary">
                <p class="text-on-surface-variant font-label-md text-label-md uppercase tracking-widest mb-2">Active Promos</p>
                @php
                    $activePromos = array_reduce($menus, function($carry, $item) {
                        return $carry + ($item['is_discount_active'] ? 1 : 0);
                    }, 0);
                @endphp
                <p class="text-primary font-bold text-4xl">{{ $activePromos }}</p>
            </div>
        </section>

        <!-- Table Section -->
        <section class="bg-white rounded-xl border border-outline-variant/20 shadow-sm overflow-hidden mb-stack-lg">
            <div class="px-8 py-6 border-b border-outline-variant/10 flex justify-between items-center">
                <div>
                    <h3 class="font-headline-md text-headline-md text-on-surface font-bold">Menu List</h3>
                    <p class="text-on-surface-variant font-body-md">Kelola harga dinamis dan info katalog menu</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-surface-container-low font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                        <tr>
                            <th class="px-8 py-4">Menu Name</th>
                            <th class="px-8 py-4">Category</th>
                            <th class="px-8 py-4">Price</th>
                            <th class="px-8 py-4">Promo Status</th>
                            <th class="px-8 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/10">
                        @forelse($menus as $menu)
                            <tr class="hover:bg-surface-container-lowest transition-colors group">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded bg-surface-container overflow-hidden shrink-0 shadow-sm">
                                            <img class="object-cover w-full h-full" src="{{ $menu['photo_url'] ?: 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=80&q=80' }}" alt="{{ $menu['name'] }}">
                                        </div>
                                        <div>
                                            <p class="font-bold text-on-surface">{{ $menu['name'] }}</p>
                                            <p class="text-xs text-on-surface-variant line-clamp-1 max-w-[250px]">{{ $menu['description'] ?: 'No description' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5 text-on-surface-variant">{{ $menu['category']['name'] }}</td>
                                <td class="px-8 py-5">
                                    @if($menu['is_discount_active'])
                                        <div class="text-error font-bold">Rp {{ number_format($menu['dynamic_price'], 0, ',', '.') }}</div>
                                        <div class="text-secondary line-through text-xs">Rp {{ number_format($menu['base_price'], 0, ',', '.') }}</div>
                                    @else
                                        <div class="text-on-surface">Rp {{ number_format($menu['base_price'], 0, ',', '.') }}</div>
                                    @endif
                                </td>
                                <td class="px-8 py-5">
                                    @if($menu['is_discount_active'])
                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-[10px] font-bold uppercase rounded tracking-wider">Active Promo ({{ $menu['discount_percentage'] }}%)</span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 text-gray-800 text-[10px] font-bold uppercase rounded tracking-wider">Normal Price</span>
                                    @endif
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button onclick="editMenu({{ json_encode($menu) }})" class="p-2 text-on-surface-variant hover:text-primary transition-all">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                        <form action="{{ route('admin.menus.delete', $menu['id']) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-on-surface-variant hover:text-error transition-all">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-10 text-center text-on-surface-variant">No menus found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>

<!-- Add Menu Modal -->
<div id="addMenuModal" class="fixed inset-0 z-50 bg-black/50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-outline-variant/10 flex justify-between items-center bg-surface-container-low">
            <h3 class="font-headline-md text-headline-md text-primary font-bold">Tambah Menu Baru</h3>
            <button onclick="closeModal('addMenuModal')" class="text-on-surface-variant hover:text-primary"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form action="{{ route('admin.menus.create') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="category_id">Category</label>
                    <select class="rounded border-outline-variant/40 p-2 text-sm" name="category_id" id="category_id" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat['id'] }}">{{ $cat['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="name">Menu Name</label>
                    <input class="rounded border-outline-variant/40 p-2 text-sm" type="text" name="name" id="name" required placeholder="Sate Ayam">
                </div>
            </div>
            
            <div class="flex flex-col space-y-1">
                <label class="text-xs font-bold text-on-surface-variant" for="description">Description</label>
                <textarea class="rounded border-outline-variant/40 p-2 text-sm" name="description" id="description" rows="2" placeholder="Deskripsi menu makanan..."></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="base_price">Base Price (IDR)</label>
                    <input class="rounded border-outline-variant/40 p-2 text-sm" type="number" name="base_price" id="base_price" required min="0" placeholder="50000">
                </div>
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="photo_url">Photo URL</label>
                    <input class="rounded border-outline-variant/40 p-2 text-sm" type="text" name="photo_url" id="photo_url" placeholder="https://unsplash.com/...">
                </div>
            </div>

            <div class="border-t border-outline-variant/10 pt-4">
                <h4 class="text-sm font-bold text-primary mb-2">Happy Hour Discount Settings</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="flex flex-col space-y-1">
                        <label class="text-xs font-bold text-on-surface-variant" for="discount_percentage">Discount (%)</label>
                        <input class="rounded border-outline-variant/40 p-2 text-sm" type="number" name="discount_percentage" id="discount_percentage" min="0" max="100" value="0">
                    </div>
                    <div class="flex flex-col space-y-1">
                        <label class="text-xs font-bold text-on-surface-variant" for="discount_start_time">Start Time</label>
                        <input class="rounded border-outline-variant/40 p-2 text-sm" type="text" name="discount_start_time" id="discount_start_time" placeholder="14:00:00">
                    </div>
                    <div class="flex flex-col space-y-1">
                        <label class="text-xs font-bold text-on-surface-variant" for="discount_end_time">End Time</label>
                        <input class="rounded border-outline-variant/40 p-2 text-sm" type="text" name="discount_end_time" id="discount_end_time" placeholder="17:00:00">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-outline-variant/10 flex justify-end gap-3">
                <button type="button" onclick="closeModal('addMenuModal')" class="px-4 py-2 border border-outline-variant text-on-surface rounded text-sm hover:bg-surface-container transition-all">Cancel</button>
                <button type="submit" class="px-6 py-2 bg-primary text-on-primary rounded text-sm hover:bg-primary-container transition-all">Save Menu</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Menu Modal -->
<div id="editMenuModal" class="fixed inset-0 z-50 bg-black/50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-outline-variant/10 flex justify-between items-center bg-surface-container-low">
            <h3 class="font-headline-md text-headline-md text-primary font-bold">Edit Menu</h3>
            <button onclick="closeModal('editMenuModal')" class="text-on-surface-variant hover:text-primary"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form id="editMenuForm" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="edit_category_id">Category</label>
                    <select class="rounded border-outline-variant/40 p-2 text-sm" name="category_id" id="edit_category_id" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat['id'] }}">{{ $cat['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="edit_name">Menu Name</label>
                    <input class="rounded border-outline-variant/40 p-2 text-sm" type="text" name="name" id="edit_name" required>
                </div>
            </div>
            
            <div class="flex flex-col space-y-1">
                <label class="text-xs font-bold text-on-surface-variant" for="edit_description">Description</label>
                <textarea class="rounded border-outline-variant/40 p-2 text-sm" name="description" id="edit_description" rows="2"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="edit_base_price">Base Price (IDR)</label>
                    <input class="rounded border-outline-variant/40 p-2 text-sm" type="number" name="base_price" id="edit_base_price" required min="0">
                </div>
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="edit_photo_url">Photo URL</label>
                    <input class="rounded border-outline-variant/40 p-2 text-sm" type="text" name="photo_url" id="edit_photo_url">
                </div>
            </div>

            <div class="flex items-center gap-2 py-2">
                <input type="checkbox" name="is_active" id="edit_is_active" value="1" class="rounded border-outline-variant/40">
                <label class="text-xs font-bold text-on-surface-variant" for="edit_is_active">Aktif & Tampilkan di Katalog</label>
            </div>

            <div class="border-t border-outline-variant/10 pt-4">
                <h4 class="text-sm font-bold text-primary mb-2">Happy Hour Discount Settings</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="flex flex-col space-y-1">
                        <label class="text-xs font-bold text-on-surface-variant" for="edit_discount_percentage">Discount (%)</label>
                        <input class="rounded border-outline-variant/40 p-2 text-sm" type="number" name="discount_percentage" id="edit_discount_percentage" min="0" max="100">
                    </div>
                    <div class="flex flex-col space-y-1">
                        <label class="text-xs font-bold text-on-surface-variant" for="edit_discount_start_time">Start Time</label>
                        <input class="rounded border-outline-variant/40 p-2 text-sm" type="text" name="discount_start_time" id="edit_discount_start_time" placeholder="14:00:00">
                    </div>
                    <div class="flex flex-col space-y-1">
                        <label class="text-xs font-bold text-on-surface-variant" for="edit_discount_end_time">End Time</label>
                        <input class="rounded border-outline-variant/40 p-2 text-sm" type="text" name="discount_end_time" id="edit_discount_end_time" placeholder="17:00:00">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-outline-variant/10 flex justify-end gap-3">
                <button type="button" onclick="closeModal('editMenuModal')" class="px-4 py-2 border border-outline-variant text-on-surface rounded text-sm hover:bg-surface-container transition-all">Cancel</button>
                <button type="submit" class="px-6 py-2 bg-primary text-on-primary rounded text-sm hover:bg-primary-container transition-all">Update Menu</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function editMenu(menu) {
        document.getElementById('edit_category_id').value = menu.category_id;
        document.getElementById('edit_name').value = menu.name;
        document.getElementById('edit_description').value = menu.description || '';
        document.getElementById('edit_base_price').value = menu.base_price;
        document.getElementById('edit_photo_url').value = menu.photo_url || '';
        document.getElementById('edit_is_active').checked = menu.is_active;
        document.getElementById('edit_discount_percentage').value = menu.discount_percentage;
        document.getElementById('edit_discount_start_time').value = menu.discount_start_time || '';
        document.getElementById('edit_discount_end_time').value = menu.discount_end_time || '';

        // Dynamically update form action URL
        const form = document.getElementById('editMenuForm');
        form.action = `/admin/menus/${menu.id}`;

        openModal('editMenuModal');
    }
</script>
</body>
</html>
