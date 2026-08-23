{{-- Delete Permission Modal --}}
<div id="deletePermissionModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">

    <div class="relative w-full max-w-md p-6 bg-white rounded-xl shadow-lg">

        <div class="mb-5">

            <h2 class="text-lg font-semibold text-gray-900">
                Delete Permission
            </h2>

            <p class="mt-2 text-sm text-gray-500">
                Are you sure you want to delete
                <span id="deletePermissionName"
                    class="font-semibold text-gray-900"></span>?
            </p>

            <p class="mt-2 text-sm text-red-500">
                This action cannot be undone.
            </p>

        </div>

        <form id="deletePermissionForm" method="POST">

            @csrf
            @method('DELETE')

            <div class="flex justify-end gap-3">

                <button type="button"
                    onclick="closeDeletePermissionModal()"
                    class="px-4 py-2 text-sm font-medium text-gray-700
                           bg-gray-100 rounded-lg hover:bg-gray-200">
                    Cancel
                </button>

                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white
                           bg-red-600 rounded-lg hover:bg-red-700">
                    Delete
                </button>

            </div>

        </form>

    </div>
</div>

<script>
    function openDeletePermissionModal(permission) {

        document.getElementById('deletePermissionModal')
            .classList.remove('hidden');

        document.getElementById('deletePermissionName').textContent =
            permission.name;

        document.getElementById('deletePermissionForm').action =
            `/permission/${permission.id}`;
    }

    function closeDeletePermissionModal() {

        document.getElementById('deletePermissionModal')
            .classList.add('hidden');
    }
</script>