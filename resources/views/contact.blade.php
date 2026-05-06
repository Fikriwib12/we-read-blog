<x-layout :title=$title>
    <main>
        <div class="max-w-lg">
            <p class="text-base text-gray-500 leading-relaxed mb-12">
                Have something to say? A story to share? We'd love to hear from you.
            </p>

            <form class="space-y-8">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-widest mb-3">Name</label>
                    <input type="text"
                           class="w-full border-b-2 border-black py-2 bg-transparent focus:outline-none focus:border-gray-400 text-base placeholder-gray-300 transition-colors"
                           placeholder="Your name">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-widest mb-3">Email</label>
                    <input type="email"
                           class="w-full border-b-2 border-black py-2 bg-transparent focus:outline-none focus:border-gray-400 text-base placeholder-gray-300 transition-colors"
                           placeholder="your@email.com">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-widest mb-3">Message</label>
                    <textarea rows="5"
                              class="w-full border-b-2 border-black py-2 bg-transparent focus:outline-none focus:border-gray-400 text-base placeholder-gray-300 resize-none transition-colors"
                              placeholder="Your message..."></textarea>
                </div>
                <button type="submit"
                        class="border-2 border-black px-8 py-3 text-xs font-semibold uppercase tracking-widest hover:bg-black hover:text-white transition-all duration-200">
                    Send Message
                </button>
            </form>
        </div>
    </main>
</x-layout>
