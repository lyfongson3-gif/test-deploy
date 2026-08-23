{{-- Edit Role Modal --}}

<div
    id="editRoleModal"
    class="hidden fixed inset-0 z-50 items-center justify-center
           bg-black/50 p-4"
>

    {{-- Modal --}}
    <div
        class="bg-white rounded-xl shadow-xl w-full max-w-md mx-4"
    >

        {{-- Header --}}
        <div class="flex items-center justify-between p-5 border-b">

            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Edit Role
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Update role information and permissions
                </p>
            </div>

            <button
                type="button"
                onclick="closeEditRoleModal()"
                class="text-gray-400 hover:text-gray-600 text-2xl"
            >
                &times;
            </button>

        </div>


        {{-- Form --}}
        <form
            id="editRoleForm"
            method="POST"
        >

            @csrf
            @method('PUT')

            {{-- Scrollable Content --}}
            <div
                class="p-5 space-y-5 overflow-y-auto"
                style="max-height: 400px;"
            >

                {{-- Name --}}
                <div>

                    <label
                        for="edit_role_name"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Role Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="edit_role_name"
                        required
                        class="w-full rounded-lg border-gray-300
                               focus:border-indigo-500
                               focus:ring-indigo-500"
                    >

                </div>


                {{-- Description --}}
                <div>

                    <label
                        for="edit_role_description"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Description
                    </label>

                    <textarea
                        name="description"
                        id="edit_role_description"
                        rows="3"
                        class="w-full rounded-lg border-gray-300
                               focus:border-indigo-500
                               focus:ring-indigo-500"
                    ></textarea>

                </div>


                {{-- Status --}}
                <div>

                    <label
                        for="edit_role_active"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Status
                    </label>

                    <select
                        name="active"
                        id="edit_role_active"
                        required
                        class="w-full rounded-lg border-gray-300
                               focus:border-indigo-500
                               focus:ring-indigo-500"
                    >
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>

                </div>


                {{-- Permissions --}}
                <div>

                    <div class="flex items-center justify-between mb-3">

                        <label class="text-sm font-medium text-gray-700">
                            Permissions
                        </label>

                        <button
                            type="button"
                            id="selectAllEditPermissionsBtn"
                            onclick="toggleAllEditPermissions()"
                            class="text-sm font-medium text-indigo-600
                                   hover:text-indigo-800"
                        >
                            Select All
                        </button>

                    </div>


                    {{-- Permission List --}}
                    <div
                        class="border border-gray-200 rounded-lg
                               max-h-40 overflow-y-auto"
                    >

                        @forelse ($permissions as $permission)

                            <label
                                class="flex items-start gap-3 px-4 py-3
                                       hover:bg-gray-50 cursor-pointer
                                       border-b last:border-b-0"
                            >

                                <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission->id }}"
                                    class="edit-permission-checkbox
                                           mt-1 rounded border-gray-300
                                           text-indigo-600
                                           focus:ring-indigo-500"
                                >

                                <div class="min-w-0">

                                    <div
                                        class="text-sm font-medium
                                               text-gray-900"
                                    >
                                        {{ $permission->name }}
                                    </div>

                                    @if ($permission->description)

                                        <div
                                            class="text-xs text-gray-500
                                                   mt-0.5"
                                        >
                                            {{ $permission->description }}
                                        </div>

                                    @endif

                                </div>

                            </label>

                        @empty

                            <div
                                class="p-4 text-sm text-gray-500 text-center"
                            >
                                No permissions available.
                            </div>

                        @endforelse

                    </div>

                </div>

            </div>


            {{-- Footer --}}
            <div
                class="flex justify-end gap-3 p-4 border-t bg-white"
            >

                <button
                    type="button"
                    onclick="closeEditRoleModal()"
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

    function openEditRoleModal(
        id,
        name,
        description,
        active,
        permissionIds = []
    ) {

        const modal =
            document.getElementById('editRoleModal');

        const form =
            document.getElementById('editRoleForm');


        if (!modal || !form) {
            console.error('Edit role modal or form not found.');
            return;
        }


        // Form action
        form.action = `/role/${id}`;


        // Role information
        document.getElementById('edit_role_name').value =
            name ?? '';

        document.getElementById('edit_role_description').value =
            description ?? '';

        document.getElementById('edit_role_active').value =
            active ? '1' : '0';


        // Convert permission IDs to numbers
        permissionIds = Array.isArray(permissionIds)
            ? permissionIds.map(Number)
            : [];


        // Set selected permissions
        const checkboxes =
            document.querySelectorAll(
                '#editRoleModal .edit-permission-checkbox'
            );


        checkboxes.forEach(checkbox => {

            checkbox.checked =
                permissionIds.includes(
                    Number(checkbox.value)
                );

        });


        // Update Select All button
        updateSelectAllButton();


        // Show modal
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.classList.add('overflow-hidden');
    }


    function closeEditRoleModal() {

        const modal =
            document.getElementById('editRoleModal');

        if (modal) {

            modal.classList.add('hidden');
            modal.classList.remove('flex');

        }

        document.body.classList.remove('overflow-hidden');
    }


    function toggleAllEditPermissions() {

        const checkboxes =
            document.querySelectorAll(
                '#editRoleModal .edit-permission-checkbox'
            );


        if (checkboxes.length === 0) {
            return;
        }


        // Check whether ALL permissions are currently selected
        const allChecked =
            Array.from(checkboxes)
                .every(checkbox => checkbox.checked);


        // If all are checked → uncheck all
        // Otherwise → check all
        checkboxes.forEach(checkbox => {

            checkbox.checked = !allChecked;

        });


        updateSelectAllButton();
    }


    function updateSelectAllButton() {

        const checkboxes =
            document.querySelectorAll(
                '#editRoleModal .edit-permission-checkbox'
            );

        const button =
            document.getElementById(
                'selectAllEditPermissionsBtn'
            );


        if (!button || checkboxes.length === 0) {
            return;
        }


        const allChecked =
            Array.from(checkboxes)
                .every(checkbox => checkbox.checked);


        button.textContent =
            allChecked
                ? 'Deselect All'
                : 'Select All';
    }


    // Update button when individual checkboxes are clicked
    document.addEventListener('change', function (event) {

        if (
            event.target.classList.contains(
                'edit-permission-checkbox'
            )
        ) {

            updateSelectAllButton();

        }

    });

</script>