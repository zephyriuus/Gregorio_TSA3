<x-app-layout>
    <div class="mx-auto max-w-3xl">
        <div class="mb-6">
            <h1 class="font-serif text-3xl italic text-gray-900">
                Edit User
            </h1>

            <p class="mt-2 text-gray-700">
                Update the user account information.
            </p>
        </div>

        <div class="border-4 border-gray-900 bg-white p-6 shadow-xl sm:p-8">
            <form
                method="POST"
                action="{{ route('users.update', $user) }}"
                enctype="multipart/form-data"
                class="space-y-6"
            >
                @csrf
                @method('PUT')

                <div>
                    <label for="username" class="block font-semibold text-gray-900">
                        Username
                    </label>

                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username', $user->username) }}"
                        required
                        class="mt-2 block w-full rounded-md border-2 border-gray-300 px-4 py-3 text-gray-900 focus:border-pink-500 focus:ring-pink-500"
                    >

                    @error('username')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="full_name" class="block font-semibold text-gray-900">
                        Full Name
                    </label>

                    <input
                        id="full_name"
                        name="full_name"
                        type="text"
                        value="{{ old('full_name', $user->full_name) }}"
                        required
                        class="mt-2 block w-full rounded-md border-2 border-gray-300 px-4 py-3 text-gray-900 focus:border-pink-500 focus:ring-pink-500"
                    >

                    @error('full_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block font-semibold text-gray-900">
                        Email
                    </label>

                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        class="mt-2 block w-full rounded-md border-2 border-gray-300 px-4 py-3 text-gray-900 focus:border-pink-500 focus:ring-pink-500"
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="avatar" class="block font-semibold text-gray-900">
                        Profile Picture
                    </label>

                    <input
                        id="avatar"
                        name="avatar"
                        type="file"
                        accept="image/*"
                        class="mt-2 block w-full rounded-md border-2 border-gray-300 bg-white px-4 py-3 text-gray-900"
                    >

                    @error('avatar')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3">
                    <a
                        href="{{ route('users.index') }}"
                        class="rounded-md bg-gray-700 px-5 py-3 font-semibold text-white hover:bg-gray-900"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="rounded-md bg-pink-500 px-5 py-3 font-semibold text-white hover:bg-pink-600"
                    >
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>