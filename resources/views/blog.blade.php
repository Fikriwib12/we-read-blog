<x-layout :title=$title>
    <main>
        <div class="divide-y divide-gray-100">
            <form action="" class="pb-8">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category')}}">
                @endif
                @if (request('author'))
                    <input type="hidden" name="author" value="{{ request('author')}}">
                @endif
                <div class="flex items-center border-2 border-black focus-within:border-gray-400 transition-colors duration-150 p-2">
                    <svg class="ml-4 w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                    </svg>
                    <input type="search" name="search" id="search"
                           value="{{ request('search') }}"
                           class="w-full py-3 px-4 bg-transparent text-sm focus:outline-none placeholder-gray-300"
                           placeholder="Search articles...">
                    <button type="submit" class="px-5 py-3 bg-black text-white text-xs font-semibold uppercase tracking-widest hover:bg-gray-800 transition-colors duration-150 shrink-0">
                        Search
                    </button>
                </div>
                @if(request('search') || request('category') || request('author'))
                <div class="mt-3 flex items-center gap-3 text-xs text-gray-400">
                    <span>Showing results
                        @if(request('search')) for "<span class="text-black font-semibold">{{ request('search') }}</span>"@endif
                        @if(request('category')) in category "<span class="text-black font-semibold">{{ request('category') }}</span>"@endif
                        @if(request('author')) by "<span class="text-black font-semibold">{{ request('author') }}</span>"@endif
                    </span>
                    <a href="/blog" class="border-b border-gray-300 hover:border-black hover:text-black transition-colors">Clear &times;</a>
                </div>
                @endif
            </form>

            @forelse ($posts as $post)
            <article class="py-10 group">
                <div class="flex items-start gap-6">
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-4">
                            <a href="/blog?category={{ $post->category->slug }}"
                               class="text-xs font-semibold uppercase tracking-widest border border-black px-2.5 py-0.5 hover:bg-black hover:text-white transition-all duration-150">
                                {{ $post->category->name }}
                            </a>
                        </div>
                        <h2 class="font-display font-bold text-2xl leading-snug mb-3">
                            <a href="/blog/{{ $post['slug'] }}" class="hover:underline underline-offset-4">
                                {{ $post['title'] }}
                            </a>
                        </h2>
                        <p class="text-gray-500 text-base leading-relaxed mb-5">
                            {{ Str::limit($post['body'], 160) }}
                        </p>
                        <div class="flex items-center justify-between">
                            <a href="/blog?author={{ $post->author->username }}"
                               class="text-xs font-semibold uppercase tracking-widest text-gray-400 hover:text-black transition-colors">
                                By {{ $post->author->name }}
                            </a>
                            <a href="/blog/{{ $post['slug'] }}"
                               class="text-xs font-semibold uppercase tracking-widest border-b-2 border-black hover:opacity-50 transition-opacity pb-0.5">
                                Read Article &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </article>
            @empty
            <div class="py-24 text-center">
                <p class="font-display font-black text-6xl text-gray-100 leading-none mb-6">404</p>
                <p class="font-display font-bold text-2xl text-black mb-3">No articles found</p>
                <p class="text-sm text-gray-400 mb-8">
                    @if(request('search'))
                        Nothing matched "<span class="text-black">{{ request('search') }}</span>". Try a different keyword.
                    @else
                        There are no articles here yet.
                    @endif
                </p>
                <a href="/blog" class="inline-block border-2 border-black px-6 py-2.5 text-xs font-semibold uppercase tracking-widest hover:bg-black hover:text-white transition-all duration-200">
                    &larr; Back to All Articles
                </a>
            </div>
            @endforelse
            <div class="mt-6">{{ $posts->links() }}</div>
        </div>
    </main>
</x-layout>
