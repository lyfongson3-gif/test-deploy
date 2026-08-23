<x-modal name="edit-supplier" max-width="sm">

    <div class="relative w-full max-w-md max-h-full p-4">

        <x-form-loading show="loading"></x-form-loading>

        {{-- Header --}}
        <div class="flex items-center justify-between pb-4 border-b border-gray-200">

            <div>
                <h3 class="text-lg font-medium text-gray-900">
                    Edit Supplier
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Update supplier information
                </p>
            </div>

            <button
                x-on:click="$dispatch('close')"
                type="button"
                class="inline-flex items-center justify-center
                       text-sm bg-transparent text-gray-500
                       hover:bg-gray-100 hover:text-gray-900
                       rounded-lg w-9 h-9"
            >
                <svg
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"
                    />
                </svg>

                <span class="sr-only">Close modal</span>
            </button>

        </div>

        {{-- Form --}}
        <form
            method="POST"
            x-ref="frm"
            @submit.prevent="update(data.id)"
        >

            @csrf
            @method('PUT')

            {{-- Name --}}
            <div class="mt-4">
                <x-input-label
                    for="edit-name"
                    value="Supplier Name"
                />

                <x-text-input
                    id="edit-name"
                    name="name"
                    type="text"
                    x-model="data.name"
                    class="mt-1 block w-full"
                    required
                />
            </div>

            {{-- Phone --}}
            <div class="mt-4">
                <x-input-label
                    for="edit-phone"
                    value="Phone"
                />

                <x-text-input
                    id="edit-phone"
                    name="phone"
                    type="text"
                    x-model="data.phone"
                    class="mt-1 block w-full"
                />
            </div>

            {{-- Email --}}
            <div class="mt-4">
                <x-input-label
                    for="edit-email"
                    value="Email"
                />

                <x-text-input
                    id="edit-email"
                    name="email"
                    type="email"
                    x-model="data.email"
                    class="mt-1 block w-full"
                />
            </div>

            {{-- Address --}}
            <div class="mt-4">
                <x-input-label
                    for="edit-address"
                    value="Address"
                />

                <textarea
                    id="edit-address"
                    name="address"
                    rows="2"
                    x-model="data.address"
                    class="mt-1 block w-full border-gray-300
                           focus:border-indigo-500 focus:ring-indigo-500
                           rounded-md shadow-sm"
                ></textarea>
            </div>

            {{-- Note --}}
            <div class="mt-4">
                <x-input-label
                    for="edit-note"
                    value="Note"
                />

                <textarea
                    id="edit-note"
                    name="note"
                    rows="2"
                    x-model="data.note"
                    class="mt-1 block w-full border-gray-300
                           focus:border-indigo-500 focus:ring-indigo-500
                           rounded-md shadow-sm"
                ></textarea>
            </div>

            {{-- Footer --}}
            <div class="mt-6 flex justify-end gap-3 border-t border-gray-200 pt-4">

                <x-secondary-button
                    type="button"
                    x-on:click="$dispatch('close')"
                >
                    Cancel
                </x-secondary-button>

                <x-primary-button type="submit">
                    Update
                </x-primary-button>

            </div>

        </form>

    </div>

</x-modal>