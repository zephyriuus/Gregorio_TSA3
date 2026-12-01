<x-app-layout>
    <div class="mx-auto max-w-7xl">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="font-serif text-3xl italic text-gray-900">
                Customers
            </h1>

            <a
                href="{{ route('customers.create') }}"
                class="rounded-md bg-pink-500 px-5 py-3 font-semibold text-white hover:bg-pink-600"
            >
                Add Customer
            </a>
        </div>

        <div class="space-y-5">
            @foreach ($customers as $customer)
                <div class="flex items-center justify-between border-4 border-gray-900 bg-white p-6 shadow-lg">
                    <div>
                        <h2 class="text-xl font-semibold text-pink-600">
                            {{ $customer->full_name }}
                        </h2>

                        <p class="text-gray-700">
                            {{ $customer->email }}
                        </p>
                    </div>

                    <a
                        href="{{ route('customers.edit', $customer) }}"
                        class="rounded-md bg-gray-800 px-5 py-3 font-semibold text-white hover:bg-pink-600"
                    >
                        Edit
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>