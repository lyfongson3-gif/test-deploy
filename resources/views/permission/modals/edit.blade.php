{{-- Edit Permission Modal --}}
<div id="editPermissionModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">

    <div class="relative w-full max-w-md p-6 bg-white rounded-xl shadow-lg">

        <div class="flex items-center justify-between mb-5">
            <h2 class="text-lg font-semibold text-gray-900">
                Edit Permission
            </h2>

            <button type="button"
                onclick="closeEditPermissionModal()"
                class="text-gray-400 hover:text-gray-600">

                <svg class="w-5 h-5"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">

                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18 18 6M6 6l12 12" />
                </svg>

            </button>
        </div>

        <form id="editPermissionForm" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Permission Name
                </label>

                <input type="text"
                    id="editPermissionName"
                    name="name"
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg
                           focus:ring-indigo-500 focus:border-indigo-500">

            </div>

            <div class="mb-5">

                <label class="block mb-2 text-sm font-medium text-gray-700">
                    Description
                </label>

                <textarea
                    id="editPermissionDescription"
                    name="description"
                    rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg
                           focus:ring-indigo-500 focus:border-indigo-500"></textarea>

            </div>

            <div class="flex justify-end gap-3">

                <button type="button"
                    onclick="closeEditPermissionModal()"
                    class="px-4 py-2 text-sm font-medium text-gray-700
                           bg-gray-100 rounded-lg hover:bg-gray-200">
                    Cancel
                </button>

                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white
                           bg-indigo-600 rounded-lg hover:bg-indigo-700">
                    Save Changes
                </button>

            </div>

        </form>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.edit-permission-btn').forEach(button => {

            button.addEventListener('click', function () {

                const id = this.dataset.id;
                const name = this.dataset.name;
                const description = this.dataset.description;

                document.getElementById('editPermissionModal')
                    .classList.remove('hidden');

                document.getElementById('editPermissionName').value = name;

                document.getElementById('editPermissionDescription').value =
                    description;

                document.getElementById('editPermissionForm').action =
                    `/permission/${id}`;
            });

        });

    });

    function closeEditPermissionModal() {
        document.getElementById('editPermissionModal')
            .classList.add('hidden');
    }
</script>