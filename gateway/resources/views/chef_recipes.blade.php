<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Recipe Management | Rasa Nusantara</title>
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        .mega-mendung-overlay {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='60' viewBox='0 0 100 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M10 30 Q 25 10 40 30 T 70 30 T 100 30' fill='none' stroke='%23800000' stroke-width='0.5' opacity='0.03'/%3E%3C/svg%3E");
        }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2bfb9; border-radius: 10px; }
        .checked-item { text-decoration: line-through; opacity: 0.4; }
    </style>
</head>
<body class="bg-surface text-on-surface font-body-md min-h-screen">
<!-- Sidebar Navigation -->
<nav class="h-screen w-64 fixed left-0 top-0 bg-surface-container dark:bg-surface-container-high border-r border-outline-variant flex flex-col py-stack-md z-50">
    <div class="px-6 mb-stack-lg">
        <h1 class="font-headline-md text-headline-md text-primary font-bold">Rasa Nusantara</h1>
        <p class="font-label-md text-label-md text-on-surface-variant opacity-70 mt-1">Kitchen Portal</p>
    </div>
    <div class="flex-grow space-y-2">
        @if(isset($loggedUser) && $loggedUser['role'] === 'admin')
            <a class="flex items-center gap-3 text-on-surface-variant pl-4 py-3 hover:bg-surface-container-highest transition-all" href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined text-[20px]">dashboard</span>
                <span class="font-body-md text-body-md">Dashboard</span>
            </a>
        @endif
        <a class="flex items-center gap-3 py-3 text-on-primary-fixed-variant font-bold border-l-4 border-primary pl-5 bg-surface-container-highest/50" href="{{ route('chef.recipes') }}">
            <span class="material-symbols-outlined text-[20px]">menu_book</span>
            <span class="font-body-md text-body-md">Recipes</span>
        </a>
    </div>
    <div class="mt-auto px-6 pt-stack-md border-t border-outline-variant/30">
        <div class="flex items-center gap-3 p-3 bg-surface rounded-xl shadow-sm border border-outline-variant/10 mb-4">
            <div class="w-10 h-10 rounded-full overflow-hidden bg-primary-fixed">
                <span class="material-symbols-outlined text-4xl text-primary">account_circle</span>
            </div>
            <div>
                <p class="font-title-lg text-body-md font-bold">{{ $loggedUser['name'] ?? 'Chef Budi' }}</p>
                <p class="text-[10px] text-on-surface-variant uppercase tracking-wider">{{ $loggedUser['role'] ?? 'Chef' }}</p>
            </div>
        </div>
        <a class="flex items-center gap-3 py-3 text-on-surface-variant hover:text-error transition-colors" href="{{ route('logout') }}">
            <span class="material-symbols-outlined text-[20px]">logout</span>
            <span class="font-body-md text-body-md">Logout</span>
        </a>
    </div>
</nav>

<!-- Main Content Canvas -->
<main class="ml-64 p-margin-page max-w-container-max min-h-screen">
    <!-- Header Section -->
    <header class="flex justify-between items-end mb-stack-lg border-b border-outline-variant pb-6">
        <div>
            <h2 class="font-headline-lg text-headline-lg text-primary font-bold">Recipe Repository</h2>
            <p class="text-on-surface-variant">Kelola bahan rahasia dan instruksi memasak internal.</p>
        </div>
        <div class="flex gap-4">
            <button onclick="openRecipeModal(null)" class="bg-primary text-on-primary px-6 py-3 rounded-lg font-label-md text-label-md hover:shadow-lg transition-all active:scale-95 flex items-center gap-2">
                <span class="material-symbols-outlined">add</span> Tambah / Edit Resep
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

    <!-- Two Column Layout: List & Details -->
    <div class="grid grid-cols-12 gap-gutter items-start">
        <!-- Left Column: Recipe List (4 Cols) -->
        <section class="col-span-12 lg:col-span-4 space-y-stack-sm max-h-[calc(100vh-280px)] overflow-y-auto pr-2 custom-scrollbar">
            @forelse($recipes as $index => $rec)
                <div id="recipe-card-{{ $rec['id'] }}" class="recipe-item-card group cursor-pointer p-4 transition-all border border-outline-variant/30 {{ $index === 0 ? 'border-l-4 border-primary bg-white shadow-sm' : 'bg-surface-container-lowest' }}" onclick="selectRecipe({{ $rec['id'] }})">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="font-title-lg text-title-lg font-bold group-hover:text-primary transition-colors {{ $index === 0 ? 'text-primary' : '' }}">{{ $rec['menu']['name'] }}</h3>
                        <span class="font-label-md text-label-md bg-secondary-fixed text-on-secondary-fixed-variant px-2 py-0.5 rounded text-xs">{{ $rec['intensity'] }}</span>
                    </div>
                    <div class="flex gap-4 text-on-surface-variant font-label-md text-xs">
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">schedule</span> {{ $rec['prep_time_minutes'] }}m Prep</span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">restaurant</span> {{ $rec['servings'] }} Portions</span>
                    </div>
                </div>
            @empty
                <div class="p-8 bg-white text-center rounded border border-outline-variant/20">
                    Belum ada resep yang terdaftar.
                </div>
            @endforelse
        </section>

        <!-- Right Column: Detail View (8 Cols) -->
        <section id="recipeDetailContainer" class="col-span-12 lg:col-span-8 bg-white shadow-sm border border-outline-variant/20 relative overflow-hidden mega-mendung-overlay min-h-[450px]">
            <!-- Dynamic Content Injected Here by JS -->
            <div class="p-12 text-center text-on-surface-variant">
                <span class="material-symbols-outlined text-5xl mb-4 text-primary">menu_book</span>
                <p class="font-bold">Silakan pilih resep dari daftar di sebelah kiri untuk melihat detailnya.</p>
            </div>
        </section>
    </div>
</main>

<!-- Recipe Form Modal -->
<div id="recipeModal" class="fixed inset-0 z-50 bg-black/50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-3xl w-full max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 border-b border-outline-variant/10 flex justify-between items-center bg-surface-container-low">
            <h3 id="recipeModalTitle" class="font-headline-md text-headline-md text-primary font-bold">Simpan Resep</h3>
            <button onclick="closeModal('recipeModal')" class="text-on-surface-variant hover:text-primary"><span class="material-symbols-outlined">close</span></button>
        </div>
        <form action="{{ route('chef.recipes.save') }}" method="POST" class="p-6 space-y-4">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="menu_id">Pilih Menu</label>
                    <select class="rounded border-outline-variant/40 p-2 text-sm" name="menu_id" id="menu_id" required>
                        <option value="">Pilih Menu Makanan...</option>
                        @foreach($menus as $menu)
                            <option value="{{ $menu['id'] }}">{{ $menu['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="intensity">Tingkat Kesulitan</label>
                    <select class="rounded border-outline-variant/40 p-2 text-sm" name="intensity" id="intensity" required>
                        <option value="Low">Low</option>
                        <option value="Medium">Medium</option>
                        <option value="High">High</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="prep_time_minutes">Waktu Persiapan (Menit)</label>
                    <input class="rounded border-outline-variant/40 p-2 text-sm" type="number" name="prep_time_minutes" id="prep_time_minutes" required min="1">
                </div>
                <div class="flex flex-col space-y-1">
                    <label class="text-xs font-bold text-on-surface-variant" for="servings">Porsi (Servings)</label>
                    <input class="rounded border-outline-variant/40 p-2 text-sm" type="number" name="servings" id="servings" required min="1">
                </div>
            </div>

            <!-- Dynamic Ingredients -->
            <div class="border-t border-outline-variant/10 pt-4">
                <div class="flex justify-between items-center mb-3">
                    <h4 class="text-sm font-bold text-primary">Bahan Baku (Ingredients)</h4>
                    <button type="button" onclick="addIngredientRow('', '')" class="text-xs bg-primary-container text-on-primary-fixed-variant px-3 py-1 rounded hover:bg-outline-variant/30 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">add</span> Tambah Bahan
                    </button>
                </div>
                <div id="ingredientsContainer" class="space-y-2 max-h-40 overflow-y-auto pr-2 custom-scrollbar">
                    <!-- Dynamic Rows Injected Here -->
                </div>
            </div>

            <!-- Dynamic Steps -->
            <div class="border-t border-outline-variant/10 pt-4">
                <div class="flex justify-between items-center mb-3">
                    <h4 class="text-sm font-bold text-primary">Instruksi Memasak (Steps)</h4>
                    <button type="button" onclick="addStepRow('')" class="text-xs bg-primary-container text-on-primary-fixed-variant px-3 py-1 rounded hover:bg-outline-variant/30 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">add</span> Tambah Langkah
                    </button>
                </div>
                <div id="stepsContainer" class="space-y-2 max-h-40 overflow-y-auto pr-2 custom-scrollbar">
                    <!-- Dynamic Rows Injected Here -->
                </div>
            </div>

            <div class="pt-4 border-t border-outline-variant/10 flex justify-end gap-3">
                <button type="button" onclick="closeModal('recipeModal')" class="px-4 py-2 border border-outline-variant text-on-surface rounded text-sm hover:bg-surface-container transition-all">Batal</button>
                <button type="submit" class="px-6 py-2 bg-primary text-on-primary rounded text-sm hover:bg-primary-container transition-all">Simpan Resep</button>
            </div>
        </form>
    </div>
</div>

<script>
    const recipes = @json($recipes);
    let ingredientCount = 0;
    let stepCount = 0;

    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    // Master-Detail selection
    function selectRecipe(id) {
        const recipe = recipes.find(r => r.id === id);
        if (!recipe) return;

        // Update active class on left cards
        document.querySelectorAll('.recipe-item-card').forEach(card => {
            card.className = "recipe-item-card group cursor-pointer p-4 transition-all border border-outline-variant/30 bg-surface-container-lowest";
            card.querySelector('h3').classList.remove('text-primary');
        });

        const activeCard = document.getElementById(`recipe-card-${id}`);
        if (activeCard) {
            activeCard.className = "recipe-item-card group cursor-pointer p-4 transition-all border border-outline-variant/30 border-l-4 border-primary bg-white shadow-sm";
            activeCard.querySelector('h3').classList.add('text-primary');
        }

        // Render details on right side
        const container = document.getElementById('recipeDetailContainer');
        
        let ingredientsHTML = '';
        recipe.ingredients.forEach(ing => {
            ingredientsHTML += `
                <div class="flex items-center justify-between py-2 border-b border-outline-variant/10 group cursor-pointer" onclick="this.classList.toggle('checked-item')">
                    <div class="flex items-center gap-3">
                        <div class="w-4 h-4 border border-primary flex items-center justify-center rounded-sm">
                            <span class="material-symbols-outlined text-[10px] text-primary hidden group-hover:block">done</span>
                        </div>
                        <span class="font-body-md text-on-surface">${ing.name}</span>
                    </div>
                    <span class="font-label-md text-on-surface-variant font-bold">${ing.quantity}</span>
                </div>
            `;
        });

        let stepsHTML = '';
        recipe.steps.forEach(step => {
            stepsHTML += `
                <div class="flex gap-4">
                    <span class="font-headline-md text-headline-md text-outline-variant/50 font-bold shrink-0">${String(step.step_number).padStart(2, '0')}</span>
                    <div>
                        <p class="text-body-md text-on-surface leading-relaxed">${step.instruction}</p>
                    </div>
                </div>
            `;
        });

        container.innerHTML = `
            <!-- Detail Header Image Overlay -->
            <div class="h-48 relative">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10"></div>
                <img class="w-full h-full object-cover" src="${recipe.menu.photo_url || 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80'}" alt="${recipe.menu.name}">
                <div class="absolute bottom-4 left-6 z-20">
                    <h2 class="font-display-lg text-display-lg text-white mb-1">${recipe.menu.name}</h2>
                    <div class="flex gap-4 text-white/90 font-label-md text-xs uppercase tracking-wider">
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-primary-fixed text-sm">schedule</span> ${recipe.prep_time_minutes} min Prep</span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-primary-fixed text-sm">groups</span> ${recipe.servings} servings</span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-primary-fixed text-sm">local_fire_department</span> ${recipe.intensity} Intensity</span>
                    </div>
                </div>
                <div class="absolute top-4 right-4 z-20 flex gap-2">
                    <button onclick='openRecipeModal(${JSON.stringify(recipe).replace(/'/g, "&apos;")})' class="bg-white/20 backdrop-blur-md hover:bg-white/40 p-2 text-white transition-all rounded">
                        <span class="material-symbols-outlined">edit</span>
                    </button>
                    <form action="/chef/recipes/${recipe.id}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus resep ini?')">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="bg-white/20 backdrop-blur-md hover:bg-error p-2 text-white transition-all rounded">
                            <span class="material-symbols-outlined">delete</span>
                        </button>
                    </form>
                </div>
            </div>
            <!-- Recipe Content -->
            <div class="p-6 grid grid-cols-12 gap-6">
                <div class="col-span-12 md:col-span-5 border-r border-outline-variant/30 pr-0 md:pr-6">
                    <h4 class="font-title-lg text-title-lg text-primary mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined">kitchen</span> Bahan Baku
                    </h4>
                    <div class="space-y-2">
                        ${ingredientsHTML}
                    </div>
                </div>
                <div class="col-span-12 md:col-span-7">
                    <h4 class="font-title-lg text-title-lg text-primary mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined">restaurant_menu</span> Cara Memasak
                    </h4>
                    <div class="space-y-4">
                        ${stepsHTML}
                    </div>
                </div>
            </div>
        `;
    }

    // Modal Dynamic Fields Setup
    function openRecipeModal(recipe = null) {
        const ingredientsContainer = document.getElementById('ingredientsContainer');
        const stepsContainer = document.getElementById('stepsContainer');
        
        ingredientsContainer.innerHTML = '';
        stepsContainer.innerHTML = '';
        ingredientCount = 0;
        stepCount = 0;

        if (recipe) {
            document.getElementById('menu_id').value = recipe.menu_id;
            document.getElementById('intensity').value = recipe.intensity;
            document.getElementById('prep_time_minutes').value = recipe.prep_time_minutes;
            document.getElementById('servings').value = recipe.servings;
            
            recipe.ingredients.forEach(ing => {
                addIngredientRow(ing.name, ing.quantity);
            });
            recipe.steps.forEach(step => {
                addStepRow(step.instruction);
            });
            
            document.getElementById('recipeModalTitle').innerText = 'Edit Resep';
        } else {
            document.getElementById('menu_id').value = '';
            document.getElementById('intensity').value = 'Medium';
            document.getElementById('prep_time_minutes').value = '';
            document.getElementById('servings').value = '';
            
            // Add initial empty rows
            addIngredientRow('', '');
            addStepRow('');
            
            document.getElementById('recipeModalTitle').innerText = 'Tambah Resep Baru';
        }

        openModal('recipeModal');
    }

    function addIngredientRow(name = '', quantity = '') {
        const container = document.getElementById('ingredientsContainer');
        const rowId = `ing-row-${ingredientCount}`;
        const html = `
            <div id="${rowId}" class="flex gap-2 items-center">
                <input class="rounded border-outline-variant/40 p-2 text-xs flex-grow" type="text" name="ingredients[${ingredientCount}][name]" value="${name}" required placeholder="Contoh: Daging Sapi">
                <input class="rounded border-outline-variant/40 p-2 text-xs w-24" type="text" name="ingredients[${ingredientCount}][quantity]" value="${quantity}" required placeholder="Contoh: 500g">
                <button type="button" onclick="removeRow('${rowId}')" class="text-error hover:text-red-700 font-bold"><span class="material-symbols-outlined text-sm">remove_circle</span></button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        ingredientCount++;
    }

    function addStepRow(instruction = '') {
        const container = document.getElementById('stepsContainer');
        const rowId = `step-row-${stepCount}`;
        const stepNum = stepCount + 1;
        const html = `
            <div id="${rowId}" class="flex gap-2 items-start">
                <span class="font-bold text-xs pt-2 text-primary shrink-0">Langkah <span class="step-label">${stepNum}</span>:</span>
                <input type="hidden" name="steps[${stepCount}][step_number]" class="step-num-input" value="${stepNum}">
                <textarea class="rounded border-outline-variant/40 p-2 text-xs flex-grow" name="steps[${stepCount}][instruction]" rows="1" required placeholder="Instruksi memasak...">${instruction}</textarea>
                <button type="button" onclick="removeStepRow('${rowId}')" class="text-error hover:text-red-700 font-bold pt-1"><span class="material-symbols-outlined text-sm">remove_circle</span></button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        stepCount++;
    }

    function removeRow(id) {
        document.getElementById(id).remove();
    }

    function removeStepRow(id) {
        document.getElementById(id).remove();
        // Re-number steps
        const stepLabels = document.querySelectorAll('#stepsContainer .step-label');
        const stepInputs = document.querySelectorAll('#stepsContainer .step-num-input');
        stepLabels.forEach((label, index) => {
            label.innerText = index + 1;
        });
        stepInputs.forEach((input, index) => {
            input.value = index + 1;
        });
        stepCount = stepLabels.length;
    }

    // Auto-select first recipe on page load
    document.addEventListener('DOMContentLoaded', () => {
        if (recipes.length > 0) {
            selectRecipe(recipes[0].id);
        }
    });
</script>
</body>
</html>
