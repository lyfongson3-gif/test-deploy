{{-- Edit User Modal --}}

<div
    id="editUserModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50"
>

    <div class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4">

        {{-- Header --}}
        <div class="flex items-center justify-between p-6 border-b">

            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Edit User
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Update user information
                </p>
            </div>

            <button
                type="button"
                onclick="closeEditUserModal()"
                class="text-gray-400 hover:text-gray-600 text-2xl"
            >
                &times;
            </button>

        </div>


        {{-- Form --}}
        <form
            id="editUserForm"
            method="POST"
        >

            @csrf
            @method('PUT')

            <div class="p-5 space-y-4">

                {{-- Name --}}
                <div>

                    <label
                        for="edit_user_name"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="edit_user_name"
                        required
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Email --}}
                <div>

                    <label
                        for="edit_user_email"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="edit_user_email"
                        required
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Password --}}
                <div>

                    <label
                        for="edit_user_password"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        New Password
                        <span class="text-gray-400">(Optional)</span>
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="edit_user_password"
                        placeholder="Leave blank to keep current password"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Confirm Password --}}
                <div>

                    <label
                        for="edit_user_password_confirmation"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Confirm New Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="edit_user_password_confirmation"
                        placeholder="Confirm new password"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>

                <div>
                    <label for="edit_role_id"
                        class="block mb-2 text-sm font-medium text-gray-900">
                        Role
                    </label>

                    <select
                        name="role_id"
                        id="edit_role_id"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg
                            focus:ring-indigo-500 focus:border-indigo-500">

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
                    onclick="closeEditUserModal()"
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
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>


<script>
    function openEditUserModal(id, name, email, roleId) {

        document.getElementById('editUserForm').action =
            `/user/${id}`;

        document.getElementById('edit_user_name').value = name;
        document.getElementById('edit_user_email').value = email;
        document.getElementById('edit_role_id').value = roleId ?? '';

        document.getElementById('editUserModal').classList.remove('hidden');
    }

    function closeEditUserModal() {
        document.getElementById('editUserModal').classList.add('hidden');
    }
</script>