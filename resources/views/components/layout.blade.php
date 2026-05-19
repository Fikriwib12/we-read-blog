<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <title>We Read</title>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        .font-display { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="bg-white text-black min-h-screen flex flex-col">
    <x-navbar/>
    {{-- <x-header :title=$title/> --}}
    <div class="max-w-4xl mx-auto w-full px-6 py-12 flex-1">
        {{ $slot }}
    </div>
    <footer class="border-t border-black mt-8 py-8">
        <div class="max-w-4xl mx-auto px-6 flex justify-between items-center text-xs uppercase tracking-widest text-gray-500">
            <span class="font-display font-bold text-black text-sm">We Read</span>
            <span>&copy; {{ date('Y') }} All rights reserved.</span>
        </div>
    </footer>
</body>
</html>
