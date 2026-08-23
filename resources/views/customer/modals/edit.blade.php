<x-modal name="edit-customer" max-width="md">

    <div class="relative w-full p-4">

        <x-form-loading show="loading"></x-form-loading>

        {{-- Header --}}
        <div class="flex items-center justify-between pb-4 border-b">

            <div>
                <h3 class="text-lg font-medium text-gray-900">
                    Edit Customer
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Update customer information
                </p>
            </div>

            <button
                type="button"
                x-on:click="$dispatch('close')"
                class="text-gray-400 hover:text-gray-600 text-xl"
            >
                &times;
            </button>

        </div>


        {{-- Form --}}
        <form
            method="POST"
            :action="`${baseUrl}/${data.id}`"
        >

            @csrf
            @method('PUT')

            <div class="mt-5 space-y-4">

                {{-- Name --}}
                <div>

                    <label
                        for="edit_name"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="edit_name"
                        x-model="data.name"
                        required
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Phone --}}
                <div>

                    <label
                        for="edit_phone"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Phone
                    </label>

                    <input
                        type="text"
                        name="phone"
                        id="edit_phone"
                        x-model="data.phone"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Email --}}
                <div>

                    <label
                        for="edit_email"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="edit_email"
                        x-model="data.email"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Address --}}
                <div>

                    <label
                        for="edit_address"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Address
                    </label>

                    <textarea
                        name="address"
                        id="edit_address"
                        rows="3"
                        x-model="data.address"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    ></textarea>

                </div>


                {{-- Note --}}
                <div>

                    <label
                        for="edit_note"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Note
                    </label>

                    <textarea
                        name="note"
                        id="edit_note"
                        rows="3"
                        x-model="data.note"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    ></textarea>

                </div>

            </div>


            {{-- Footer --}}
            <div class="mt-6 flex justify-end gap-3 border-t pt-4">

                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="px-4 py-2 rounded-lg
                           bg-gray-100 hover:bg-gray-200
                           text-gray-700"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-5 py-2 rounded-lg
                           bg-primary-600 hover:bg-primary-700
                           text-white font-medium"
                >
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</x-modal>