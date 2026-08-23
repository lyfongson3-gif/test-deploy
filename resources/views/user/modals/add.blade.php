{{-- Add User Modal --}}

<div
    id="addUserModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50"
>

    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">

        {{-- Header --}}
        <div class="flex items-center justify-between p-6 border-b">

            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Add User
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Create a new system user
                </p>
            </div>

            <button
                type="button"
                onclick="document.getElementById('addUserModal').classList.add('hidden')"
                class="text-gray-400 hover:text-gray-600 text-2xl"
            >
                &times;
            </button>

        </div>


        {{-- Form --}}
        <form
            action="{{ route('user.store') }}"
            method="POST"
        >

            @csrf

            <div class="p-5 space-y-4">

                {{-- Name --}}
                <div>

                    <label
                        for="user_name"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="user_name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Enter user name"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Email --}}
                <div>

                    <label
                        for="user_email"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="user_email"
                        value="{{ old('email') }}"
                        required
                        placeholder="example@email.com"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Password --}}
                <div>

                    <label
                        for="user_password"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="user_password"
                        required
                        placeholder="Enter password"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Confirm Password --}}
                <div>

                    <label
                        for="user_password_confirmation"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="user_password_confirmation"
                        required
                        placeholder="Confirm password"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>

                <div>
                    <label for="role_id"
                        class="block mb-2 text-sm font-medium text-gray-900">
                        Role
                    </label>

                    <select
                        name="role_id"
                        id="role_id"
                        required
                        class="w-full px-3 py-2 border border-gray-300
                            rounded-lg focus:ring-indigo-500 focus:border-indigo-500">

                        <option value="">
                            Select a role
                        </option>

                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}">
                                {{ $role->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>


            {{-- Footer --}}
            <div class="flex justify-end gap-3 p-4 border-t">

                <button
                    type="button"
                    onclick="document.getElementById('addUserModal').classList.add('hidden')"
                    class="px-4 py-2 rounded-lg bg-gray-100
                           hover:bg-gray-200 text-gray-700"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg bg-indigo-600
                           hover:bg-indigo-700 text-white font-medium"
                >
                    Add User
                </button>

            </div>

        </form>

    </div>

</div>