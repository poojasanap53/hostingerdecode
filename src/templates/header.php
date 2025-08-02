<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
$categories_nav = get_categories();

$body_classes = ''; // Initialize
if (isset($is_404_page) && $is_404_page) {
    $body_classes .= ' page-404';
}

?>


<!DOCTYPE html>
<html lang="en" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | ' : ''; echo htmlspecialchars(SITE_NAME); ?></title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css"> 
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'primary-dark': '#1a202c', 'secondary-dark': '#2d3748', 'text-main-dark': '#e2e8f0', 'text-muted-dark': '#a0aec0',
                        'primary-light': '#f8fafc', 'secondary-light': '#ffffff', 'text-main-light': '#1e293b', 'text-muted-light': '#64748b',
                        'accent-blue': '#3b82f6', 'accent-cyan': '#06b6d4',
                        'slate-100': '#f1f5f9', 'slate-200': '#e2e8f0', 'slate-300': '#cbd5e1', 'slate-400': '#94a3b8',
                        'slate-500': '#64748b', 'slate-700': '#334155', 'slate-800': '#1e293b',
                        'gradient-start-light': '#f8fafc', 'gradient-end-light': '#eef2f7', /* Slightly cooler end for light */
                        'gradient-start-dark': '#1a202c', 'gradient-end-dark': '#111827', /* Slightly deeper end for dark */
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    boxShadow: { // Add custom shadows for enhanced hover
                        'lifted': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1)',
                        'lifted-dark': '0 10px 15px -3px rgba(0, 0, 0, 0.2), 0 4px 6px -4px rgba(0, 0, 0, 0.25)', // Darker shadow for dark mode
                    }
                }
            }
        }
    </script>

    <script>

        // IIFE to apply theme immediately from localStorage or default to dark
        (function() {
            let themeToApply = 'dark'; // Default to dark theme

            // 1. Check localStorage first (user's explicit choice)
            if (localStorage.getItem('theme')) {
                if (localStorage.getItem('theme') === 'light') {
                    themeToApply = 'light';
                }
                // If localStorage.theme is 'dark', themeToApply remains 'dark'
            }
            // 2. If no localStorage, THEN check prefers-color-scheme (but we'll default to dark anyway if it's not explicitly 'light' via localStorage)
            // This part is less critical if we are defaulting to dark, but good to keep for completeness if you change default later.
            // else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches) {
            // themeToApply = 'light'; // If OS is light and no localStorage preference
            // }
            // In this setup, if localStorage is not set, it will remain 'dark' as per our default.

            if (themeToApply === 'light') {
                document.documentElement.classList.remove('dark');
            } else {
                document.documentElement.classList.add('dark');
            }
        })();

    </script>
</head>
<body>
    <nav class="nav-bg shadow-lg fixed top-0 z-10 w-full px-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <a href="<?php echo SITE_URL; ?>/" class="flex-shrink-0">
                        <img class="h-10 w-auto" src="<?php echo SITE_URL; ?>/assets/images/future.png" alt="<?php echo htmlspecialchars(SITE_NAME); ?> Logo">
                    </a>
                    <div class="hidden md:block">
                        <div class="mx-10 flex items-start text-center wrap justify-center content-center space-x-4 md:text-sm">
                            <?php foreach ($categories_nav as $cat_nav): ?>
                                <a href="<?php echo SITE_URL; ?>/category/<?php echo urlencode($cat_nav['slug']); ?>" class="navbar-link">
                                    <?php echo htmlspecialchars($cat_nav['name']); ?>
                                </a>
                            <?php endforeach; ?>
                           
                        </div>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-3">
                     <a href="<?php echo SITE_URL; ?>/about.php" class="navbar-link md:hidden lg:flex   ">About</a>
                            <a href="<?php echo SITE_URL; ?>/contact" class="navbar-link md:hidden lg:flex">Contact</a>
                    <button id="theme-toggle" type="button" class="theme-toggle-button">
                        <svg id="theme-toggle-dark-icon" class="hidden h-5 w-5 " fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        <svg id="theme-toggle-light-icon" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm-.707 10.607a1 1 0 010-1.414l.707-.707a1 1 0 111.414 1.414l-.707-.707a1 1 0 01-1.414 0zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                    </button>
                    <form action="<?php echo SITE_URL; ?>/search.php" method="GET" class="flex items-center">
                        <input type="search" name="q" placeholder="Search..." class="search-input px-1 md:w-20">
                        <button type="submit" class="search-submit-button ml-2 md:w-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mx-auto">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                        </button>
                    </form>
                </div>
                <div class="-mr-2 flex md:hidden items-center">
                    <button id="theme-toggle-mobile" type="button" class="theme-toggle-button mr-2">
                        <svg id="theme-toggle-dark-icon-mobile" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        <svg id="theme-toggle-light-icon-mobile" class="hidden h-5 w-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm-.707 10.607a1 1 0 010-1.414l.707-.707a1 1 0 111.414 1.414l-.707-.707a1 1 0 01-1.414 0zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                    </button>
                    <button type="button" id="mobile-menu-button" class="nav-bg inline-flex items-center justify-center p-2 rounded-md text-color-muted hover:text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white dark:hover:bg-slate-700" aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                        <svg class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="md:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 nav-bg">
                <?php foreach ($categories_nav as $cat_nav): ?>
                    <a href="<?php echo SITE_URL; ?>/category/<?php echo urlencode($cat_nav['slug']); ?>" class="navbar-link block"><?php echo htmlspecialchars($cat_nav['name']); ?></a>
                <?php endforeach; ?>
                <a href="<?php echo SITE_URL; ?>/about" class="navbar-link block ">About</a>
                <a href="<?php echo SITE_URL; ?>/contact" class="navbar-link block ">Contact</a>
                 <form action="<?php echo SITE_URL; ?>/search.php" method="GET" class="mt-3 flex">
                    <input type="search" name="q" placeholder="Search..." class="search-input w-full rounded-r-none">
                    <button type="submit" class="search-submit-button rounded-l-none rounded-r-md">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mx-auto"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    </button>
                </form>
            </div>
        </div>
    </nav>
    <main class="max-w-7xl mx-auto pt-10 pb-4 sm:px-6 sm:pb-2 lg:px-8 ">