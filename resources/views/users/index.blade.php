<x-app-layout>
    <div class="mx-auto max-w-7xl">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="font-serif text-3xl italic text-gray-900">
                User Accounts
            </h1>

            <a
                href="{{ route('users.create') }}"
                class="rounded-md bg-pink-500 px-5 py-3 font-semibold text-white hover:bg-pink-600"
            >
                Add User
            </a>
        </div>

        <div class="space-y-5">
            @foreach ($users as $user)
                <div class="flex items-center justify-between border-4 border-gray-900 bg-white p-6 shadow-lg">
                    <div class="flex items-center gap-6">
                        @if ($user->avatar)
                            <img
                                src="{{ asset('storage/' . $user->avatar) }}"
                                alt="Avatar for {{ $user->full_name }}"
                                class="h-20 w-20 rounded-full object-cover"
                            >
                        @else
                            <div class="flex h-20 w-20 items-center justify-center rounded-full bg-pink-200 text-2xl font-bold text-pink-700">
                                {{ strtoupper(substr($user->full_name, 0, 1)) }}
                            </div>
                        @endif

                        <div>
                            <h2 class="text-xl font-semibold text-pink-600">
                                {{ $user->full_name }}
                            </h2>

                            <p class="text-gray-700">
                                Username: {{ $user->username }}
                            </p>

                            <p class="text-gray-700">
                                Email: {{ $user->email }}
                            </p>
                        </div>
                    </div>

                    <a
                        href="{{ route('users.edit', $user) }}"
                        class="rounded-md bg-gray-800 px-5 py-3 font-semibold text-white hover:bg-pink-600"
                    >
                        Edit
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>