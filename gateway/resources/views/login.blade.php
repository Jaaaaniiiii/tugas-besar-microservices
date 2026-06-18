<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Staff Login | Rasa Nusantara</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Caslon+Text:wght@400;600;700&amp;family=Hanken+Grotesk:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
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
        .mega-mendung-overlay {
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 35c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM16 45c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm28 26c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-25c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM13 74c3.314 0 6-2.686 6-6s-2.686-6-6-6-6 2.686-6 6 2.686 6 6 6zm45-54c3.314 0 6-2.686 6-6s-2.686-6-6-6-6 2.686-6 6 2.686 6 6 6zm34 45c3.314 0 6-2.686 6-6s-2.686-6-6-6-6 2.686-6 6 2.686 6 6 6zm-54 2c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zM72 90c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zM41 10c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7z' fill='%23800000' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        
        .login-card {
            box-shadow: 0px 4px 20px rgba(45, 45, 45, 0.05);
            border: 1px solid rgba(45, 45, 45, 0.1);
        }

        .input-underlined {
            border: 0;
            border-bottom: 1px solid #8e706c;
            background: transparent;
            border-radius: 0;
        }

        .input-underlined:focus {
            outline: none;
            border-bottom: 2px solid #570000;
            box-shadow: none;
            ring: 0;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-tertiary min-h-screen flex flex-col items-center justify-center relative overflow-hidden font-body-md text-on-surface">
<!-- Indonesian Heritage Pattern Overlay -->
<div class="absolute inset-0 mega-mendung-overlay pointer-events-none"></div>

<!-- Main Login Shell -->
<main class="relative z-10 w-full max-w-md px-6">
    <div class="login-card bg-surface p-12 rounded-lg flex flex-col items-center">
        <!-- Brand Anchor -->
        <div class="text-center mb-6">
            <h1 class="font-headline-lg text-headline-lg font-bold text-primary mb-2">
                Rasa Nusantara
            </h1>
            <p class="font-label-md text-label-md text-on-surface-variant tracking-widest uppercase">
                Staff Portal
            </p>
            <div class="w-12 h-[2px] bg-primary mx-auto mt-4"></div>
        </div>

        @if($errors->any())
            <div class="w-full bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('login.post') }}" class="w-full space-y-8" id="loginForm" method="POST">
            @csrf
            <!-- Username (Email) Field -->
            <div class="flex flex-col space-y-2">
                <label class="font-label-md text-label-md text-on-surface-variant flex items-center gap-2" for="email">
                    <span class="material-symbols-outlined text-[18px]">mail</span>
                    Email Address
                </label>
                <input class="input-underlined w-full py-2 font-body-md text-on-surface focus:outline-none transition-all" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required type="email">
            </div>
            <!-- Password Field -->
            <div class="flex flex-col space-y-2">
                <label class="font-label-md text-label-md text-on-surface-variant flex items-center gap-2" for="password">
                    <span class="material-symbols-outlined text-[18px]">lock</span>
                    Password
                </label>
                <div class="relative">
                    <input class="input-underlined w-full py-2 font-body-md text-on-surface focus:outline-none transition-all" id="password" name="password" placeholder="••••••••" required type="password">
                    <button class="absolute right-0 top-2 text-on-surface-variant hover:text-primary transition-colors" onclick="togglePassword()" type="button">
                        <span class="material-symbols-outlined text-[20px]" id="passwordIcon">visibility</span>
                    </button>
                </div>
            </div>
            <!-- Login Action -->
            <div class="pt-4">
                <button class="w-full bg-primary-container text-on-primary py-4 rounded-lg font-title-lg text-title-lg hover:bg-primary transition-all duration-300 active:scale-95 shadow-md flex items-center justify-center gap-3 group" type="submit">
                    Login
                    <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
                </button>
            </div>
        </form>
        
        <!-- Utility Links -->
        <div class="mt-10 flex flex-col items-center space-y-4 w-full">
            <a class="font-label-md text-label-md text-primary tracking-tight hover:underline flex items-center gap-2" href="{{ route('index') }}">
                <span class="material-symbols-outlined text-[16px]">west</span>
                Back to Site
            </a>
        </div>
    </div>
    <!-- Footer Copyright (Subtle) -->
    <div class="mt-8 text-center">
        <p class="text-on-tertiary-container font-label-md opacity-60">
            © 2026 Rasa Nusantara Restaurant. All rights reserved.
        </p>
    </div>
</main>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const passwordIcon = document.getElementById('passwordIcon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            passwordIcon.innerText = 'visibility_off';
        } else {
            passwordInput.type = 'password';
            passwordIcon.innerText = 'visibility';
        }
    }
</script>
</body>
</html>
