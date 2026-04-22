<nav class="border-b border-gray-300 bg-white">
    <div class="max-w-6xl mx-auto flex items-center justify-between px-6 py-4">
        <a href="{{ route('home') }}" class="text-3xl font-semibold tracking-tight">
            Dishy<span class="align-top">.</span>
        </a>

        @auth
            <div class="flex items-center space-x-8 text-sm tracking-wide uppercase">

                {{-- Kitchens --}}
                <a href="{{ route('kitchens.index') }}" class="hover:underline">
                    Kitchens
                </a>

                {{-- Menu --}}
                <a href="{{ route('products.index') }}" class="hover:underline">
                    Menu
                </a>

                {{-- Track --}}
                <a href="{{ route('track.index') }}" class="hover:underline">
                    Track
                </a>

                {{-- Cart --}}
                <a href="{{ route('cart.index') }}" class="hover:underline">
                    Cart ({{ count(session('cart', [])) }})
                </a>

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:underline">
                        Logout
                    </button>
                </form>

            </div>

        @else

            <a href="{{ route('login') }}" class="text-sm tracking-wide uppercase hover:underline">
                Login
            </a>

        @endauth
    </div>
</nav>
