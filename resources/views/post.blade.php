<x-layout :title=$title>
    <main>
        <article class="max-w-2xl">
            <h2 class="font-display font-black text-4xl leading-tight mb-6">{{ $post['title'] }}</h2>

            <div class="flex items-center gap-4 text-xs uppercase tracking-widest text-gray-400 mb-10 pb-10 border-b border-gray-100">
                <span>By</span>
                <a href="/authors/{{ $post->author->username }}" class="font-semibold text-black hover:underline underline-offset-4">{{ $post->author->name }}</a>
                <span>&middot;</span>
                <a href="/blog?category={{ $post->category->slug }}" class="font-semibold border border-black px-2.5 py-0.5 hover:bg-black hover:text-white transition-all duration-150">{{ $post->category->name }}</a>
            </div>

            <div class="text-base leading-8 text-gray-700 space-y-5">
                <p>{{ $post['body'] }}</p>
            </div>

            <div class="mt-16 pt-10 border-t border-gray-100">
                <a href="/blog" class="text-xs font-semibold uppercase tracking-widest border-b-2 border-black pb-0.5 hover:opacity-50 transition-opacity">
                    &larr; Back to Blog
                </a>
            </div>
        </article>
    </main>
</x-layout>
