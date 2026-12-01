<nav class="border-b-4 border-gray-900 bg-gray-900 text-white shadow-lg">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6">
        <a href="{{ route('dashboard') }}" class="py-5 font-serif text-2xl italic">
            Astrelux
        </a>

        <div class="hidden items-stretch gap-6 text-sm font-semibold uppercase tracking-wide md:flex">
            <a
                href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'border-b-4 border-pink-400 text-pink-300' : 'text-white hover:text-pink-300' }} py-5"
            >
                Dashboard
            </a>

            <a
                href="{{ route('customers.index') }}"
                class="{{ request()->routeIs('customers.*') ? 'border-b-4 border-pink-400 text-pink-300' : 'text-white hover:text-pink-300' }} py-5"
            >
                Customers
            </a>

            <a
                href="{{ route('users.index') }}"
                class="{{ request()->routeIs('users.*') ? 'border-b-4 border-pink-400 text-pink-300' : 'text-white hover:text-pink-300' }} py-5"
            >
                Users
            </a>
        </div>

        <div class="flex items-center gap-4">
            <span class="hidden text-sm sm:block">
                {{ Auth::user()->full_name ?? Auth::user()->username }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="rounded-md bg-pink-500 px-4 py-2 text-sm font-semibold text-white hover:bg-pink-600"
                >
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>