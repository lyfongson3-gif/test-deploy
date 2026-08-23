<div id="deleteRoleModal"
     class="hidden fixed inset-0 z-50 flex items-center
            justify-center bg-black/50 p-4">

    <div class="w-full max-w-md bg-white rounded-xl shadow-xl">

        {{-- Header --}}
        <div class="px-6 py-5">

            <div class="flex items-center gap-3">

                <div class="flex items-center justify-center
                            w-10 h-10 rounded-full bg-red-100">

                    <svg class="w-5 h-5 text-red-600"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke-width="2"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 9v3.75m9-.75a9 9 0
                                 11-18 0 9 9 0 0118 0zm-9
                                 3.75h.008v.008H12V12z" />

                    </svg>

                </div>

                <div>

                    <h2 class="text-lg font-semibold text-gray-900">
                        Delete Role
                    </h2>

                    <p class="text-sm text-gray-500">
                        Are you sure?
                    </p>

                </div>

            </div>

        </div>


        {{-- Body --}}
        <div class="px-6 pb-5">

            <p class="text-sm text-gray-600">

                You are about to delete

                <span id="deleteRoleName"
                      class="font-semibold text-gray-900">
                </span>.

            </p>

            <p id="deleteRoleWarning"
               class="mt-2 text-sm text-red-600">
            </p>

        </div>


        {{-- Footer --}}
        <div class="flex justify-end gap-3
                    px-6 py-4 bg-gray-50
                    border-t border-gray-100 rounded-b-xl">

            <button
                type="button"
                onclick="closeDeleteRoleModal()"
                class="px-4 py-2 text-sm font-medium
                       text-gray-700 bg-white
                       border border-gray-300 rounded-lg
                       hover:bg-gray-50">

                Cancel

            </button>


            <form id="deleteRoleForm"
                  method="POST">

                @csrf
                @method('DELETE')

                <button
                    id="deleteRoleButton"
                    type="submit"
                    class="px-4 py-2 text-sm font-medium
                           text-white bg-red-600 rounded-lg
                           hover:bg-red-700">

                    Delete Role

                </button>

            </form>

        </div>

    </div>

</div>