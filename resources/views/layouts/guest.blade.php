<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
    <style>
        /* Raw CSS Fallbacks for Jetstream / Tailwind classes */
        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            background-color: #f3f4f6;
            /* gray-100 */
            color: #1f2937;
            /* gray-800 */
        }

        .min-h-screen {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding-top: 1.5rem;
            /* pt-6 */
        }

        @media (min-width: 640px) {
            .min-h-screen {
                padding-top: 0;
            }
        }

        /* Authentication Card */
        .w-full {
            width: 100%;
        }

        .sm\:max-w-md {
            max-width: 448px;
            /* max-w-md */
            margin-top: 1.5rem;
            /* mt-6 */
            padding: 1rem 1.5rem;
            /* px-6 py-4 approximation */
            background-color: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            /* shadow-md */
            overflow: hidden;
            border-radius: 0.5rem;
            /* rounded-lg */
        }

        /* Logo Sizing */
        .size-16 {
            width: 4rem;
            height: 4rem;
        }

        /* Utilities */
        .flex {
            display: flex;
        }

        .items-center {
            align-items: center;
        }

        .justify-end {
            justify-content: flex-end;
        }

        .mt-1 {
            margin-top: 0.25rem;
        }

        .mt-4 {
            margin-top: 1rem;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .ms-2 {
            margin-left: 0.5rem;
        }

        .ms-4 {
            margin-left: 1rem;
        }

        .block {
            display: block;
        }

        .inline-flex {
            display: inline-flex;
        }

        .rounded-md {
            border-radius: 0.375rem;
        }

        .text-sm {
            font-size: 0.875rem;
        }

        .text-gray-600 {
            color: #4b5563;
        }

        .underline {
            text-decoration: underline;
        }

        /* Inputs and Buttons Basic Look */
        input {
            border: 1px solid #d1d5db;
            padding: 0.5rem;
            border-radius: 0.375rem;
        }

        button,
        .bg-gray-800 {
            background-color: #1f2937;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 0.375rem;
            cursor: pointer;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        button:hover {
            background-color: #374151;
        }
    </style>
</head>

<body>
    <div class="font-sans text-gray-900 antialiased">
        {{ $slot }}
    </div>

    @livewireScripts
</body>

</html>