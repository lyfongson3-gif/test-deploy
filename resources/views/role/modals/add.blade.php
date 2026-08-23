<div id="addRoleModal"
     class="hidden fixed inset-0 z-50 flex items-center
            justify-center bg-black/50 p-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-xl">

        {{-- Header --}}
        <div class="flex items-center justify-between
                    px-6 py-4 border-b border-gray-100">

            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Add Role
                </h2>

                <p class="text-sm text-gray-500">
                    Create a new user role
                </p>
            </div>

            <button type="button"
                    onclick="closeAddRoleModal()"
                    class="text-gray-400 hover:text-gray-600">

                ✕

            </button>

        </div>


        {{-- Form --}}
        <form method="POST"
              action="{{ route('role.store') }}">

            @csrf

            <div class="p-6 space-y-5">

                {{-- Name --}}
                <div>

                    <label for="name"
                           class="block text-sm font-medium
                                  text-gray-700 mb-1">

                        Role Name

                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="e.g. Manager"
                        class="w-full rounded-lg border-gray-300
                               focus:border-indigo-500
                               focus:ring-indigo-500">

                </div>


                {{-- Description --}}
                <div>

                    <label for="description"
                           class="block text-sm font-medium
                                  text-gray-700 mb-1">

                        Description

                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Describe what this role is used for..."
                        class="w-full rounded-lg border-gray-300
                               focus:border-indigo-500
                               focus:ring-indigo-500">{{ old('description') }}</textarea>

                </div>


                {{-- Active --}}
                <div class="flex items-center">

                    <input
                        type="checkbox"
                        id="active"
                        name="active"
                        value="1"
                        checked
                        class="rounded border-gray-300
                               text-indigo-600
                               focus:ring-indigo-500">

                    <label for="active"
                           class="ms-2 text-sm text-gray-700">

                        Active

                    </label>

                </div>

            </div>


            {{-- Footer --}}
            <div class="flex justify-end gap-3
                        px-6 py-4 bg-gray-50
                        border-t border-gray-100 rounded-b-xl">

                <button
                    type="button"
                    onclick="closeAddRoleModal()"
                    class="px-4 py-2 text-sm font-medium
                           text-gray-700 bg-white
                           border border-gray-300 rounded-lg
                           hover:bg-gray-50">

                    Cancel

                </button>

                <button
                    type="submit"
                    class="px-4 py-2 text-sm font-medium
                           text-white bg-indigo-600 rounded-lg
                           hover:bg-indigo-700">

                    Save Role

                </button>

            </div>

        </form>

    </div>

</div>