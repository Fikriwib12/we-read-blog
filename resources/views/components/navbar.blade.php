<nav class="border-b border-black bg-white sticky top-0 z-50">
    <div class="max-w-4xl mx-auto px-6 flex items-center justify-between h-16">
        <a href="/" class="font-display font-black text-xl tracking-widest uppercase">We Read</a>
        <ul class="flex list-none gap-x-8">
            <x-navlink href='/' :current="request()->is('/')">Home</x-navlink>
            <x-navlink href='/about' :current="request()->is('about')">About</x-navlink>
            <x-navlink href='/blog' :current="request()->is('blog')">Blog</x-navlink>
            <x-navlink href='/contact' :current="request()->is('contact')">Contact</x-navlink>
        </ul>
    </div>
</nav>
