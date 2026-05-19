<x-layout :title=$title>
    <main>
        <section class="py-16 border-b border-gray-100">
            <p class="font-display font-black text-7xl leading-none tracking-tight mb-8">
                Read.<br>Think.<br>Explore.
            </p>
            <p class="text-lg text-gray-500 max-w-md leading-relaxed mb-10">
                A space for ideas, stories, and perspectives worth your time.
            </p>
            <a href="/blog" class="inline-block border-2 border-black px-8 py-3 text-xs font-semibold uppercase tracking-widest hover:bg-black hover:text-white transition-all duration-200">
                Browse Articles
            </a>
        </section>

        <section class="py-14 grid md:grid-cols-3 gap-0 divide-x divide-gray-200 md:text-center">
            <div class="px-8 md:py-0 py-4">
                <p class="font-display font-black text-4xl">Ideas</p>
                <p class="text-xs uppercase tracking-widest text-gray-400 mt-2">Worth sharing</p>
            </div>
            <div class="px-8 md:py-0 py-4">
                <p class="font-display font-black text-4xl">Stories</p>
                <p class="text-xs uppercase tracking-widest text-gray-400 mt-2">Worth reading</p>
            </div>
            <div class="px-8 md:py-0 py-4">
                <p class="font-display font-black text-4xl">Insights</p>
                <p class="text-xs uppercase tracking-widest text-gray-400 mt-2">Worth keeping</p>
            </div>
        </section>
    </main>
</x-layout>
