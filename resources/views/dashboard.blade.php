<x-app-layout>

    <div class="mx-auto max-w-7xl">
        <div class="border-4 border-gray-900 bg-white p-8 shadow-xl sm:rounded-lg">
            <h1 class="font-serif text-3xl italic text-gray-900">
                Welcome back!
            </h1>

            <p class="mt-3 text-gray-700">
                Manage your customers, users, and point-of-sale records from here.
            </p>

            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <a
                    href="{{ route('customers.index') }}"
                    class="border-2 border-gray-900 bg-pink-100 p-6 transition hover:bg-pink-200"
                >
                    <h3 class="text-xl font-bold text-gray-900">
                        Customer Management
                    </h3>

                    <p class="mt-2 text-gray-700">
                        View, add, and update customer records.
                    </p>
                </a>

                <a
                    href="{{ route('users.index') }}"
                    class="border-2 border-gray-900 bg-pink-100 p-6 transition hover:bg-pink-200"
                >
                    <h3 class="text-xl font-bold text-gray-900">
                        User Management
                    </h3>

                    <p class="mt-2 text-gray-700">
                        View, add, and update system users.
                    </p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>