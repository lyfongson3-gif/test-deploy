<div
    id="addPermissionModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center
           bg-black/50">

    <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">

        <div class="flex items-center justify-between mb-5">

            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Add Permission
                </h2>

                <p class="text-sm text-gray-500">
                    Create a new system permission.
                </p>
            </div>

            <button
                type="button"
                onclick="closeAddPermissionModal()"
                class="text-gray-400 hover:text-gray-600 text-xl">
                &times;
            </button>

        </div>


        <form method="POST" action="{{ route('permission.store') }}">

            @csrf

            <div class="mb-4">

                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Permission Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="e.g. create-product"
                    required
                    class="w-full rounded-lg border-gray-300
                           focus:border-indigo-500 focus:ring-indigo-500">

                @error('name')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            <div class="mb-6">

                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="3"
                    placeholder="Describe what this permission allows..."
                    class="w-full rounded-lg border-gray-300
                           focus:border-indigo-500 focus:ring-indigo-500">{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            <div class="flex justify-end gap-3">

                <button
                    type="button"
                    onclick="closeAddPermissionModal()"
                    class="px-4 py-2 text-sm font-medium
                           text-gray-700 bg-gray-100 rounded-lg
                           hover:bg-gray-200">
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-4 py-2 text-sm font-medium
                           text-white bg-indigo-600 rounded-lg
                           hover:bg-indigo-700">
                    Save Permission
                </button>

            </div>

        </form>

    </div>

</div>


<script>
    function openAddPermissionModal() {
        document
            .getElementById('addPermissionModal')
            .classList.remove('hidden');
    }

    function closeAddPermissionModal() {
        document
            .getElementById('addPermissionModal')
            .classList.add('hidden');
    }
</script>