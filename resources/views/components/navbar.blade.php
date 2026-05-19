<nav class="border-b border-black bg-white sticky top-0 z-50" x-data="{ open: false }">
    <div class="max-w-4xl mx-auto px-6 flex flex-col">
        <!-- Header -->
        <div class="flex items-center justify-between h-16 ">
            <a href="/" class="font-display font-black text-xl tracking-widest uppercase">We Read</a>
            <button @click="open = !open" class="md:hidden p-2 rounded hover:bg-gray-100">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M12 17.25h8.25"/>
                </svg>
            </button>
                    <div class="hidden md:flex justify-center items-center gap-x-10 py-4">
            <ul class="flex list-none gap-x-8">
                <x-navlink href='/' :current="request()->is('/')">Home</x-navlink>
                <x-navlink href='/about' :current="request()->is('about')">About</x-navlink>
                <x-navlink href='/blog' :current="request()->is('blog')">Blog</x-navlink>
                <x-navlink href='/contact' :current="request()->is('contact')">Contact</x-navlink>
            </ul>
            @if (Auth::check())
               <div class="flex items-center">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="font-medium leading-5 bg-black text-white flex items-center p-2">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            @else
                <a href="/login" class="font-medium leading-5 bg-black text-white p-3">Login</a>
            @endif
        </div>
        </div>

        
        <div :class="open ? 'flex' : 'hidden'" class="md:hidden flex-col gap-4 pb-4 ">
            <ul class="flex flex-col gap-4 list-none">
                <x-navlink href='/' :current="request()->is('/')">Home</x-navlink>
                <x-navlink href='/about' :current="request()->is('about')">About</x-navlink>
                <x-navlink href='/blog' :current="request()->is('blog')">Blog</x-navlink>
                <x-navlink href='/contact' :current="request()->is('contact')">Contact</x-navlink>
            </ul>
            @if (Auth::check())
                <div class="flex items-center gap-3">
                    <span class="font-medium">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button onclick="event.preventDefault(); this.closest('form').submit();" class="bg-black text-white px-3 py-1 text-sm">
                            Log Out
                        </button>
                    </form>
                </div>
            @else
                <a href="/login" class="font-medium bg-black text-white p-2 text-center">Login</a>
            @endif
        </div>

        

    </div>
</nav>
