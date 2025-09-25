<nav class="bg-blue-400 text-white">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center h-16">
            <!-- logó -->
            <div class="text-xl font-bold">Layout Demo</div>

            <!-- desktop menü -->
            <div class="hidden md:flex space-x-6">
                <a href="/" class="hover:underline">Kezdőlap</a>
                <a href="/rolunk" class="hover:underline">Rólunk</a>
            </div>

            <!-- hamburger icon-->
            <div class="md:hidden">
                <button id="btn-menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- mobil menü -->
    <div id="menu" class="hidden md:hidden px-4 space-y-2">
        <a href="/" class="block hover:underline">Kezdőlap</a>
        <a href="/rolunk" class="block hover:underline">Rólunk</a>
    </div>
</nav>
