<x-modal name="view-customer" max-width="sm">

    <div class="relative w-full max-w-md p-4">

        <x-form-loading show="loading"></x-form-loading>

        {{-- Header --}}
        <div class="flex items-center justify-between pb-4 border-b">

            <div>
                <h3 class="text-lg font-medium text-gray-900">
                    Customer Details
                </h3>
            </div>

            <button
                type="button"
                x-on:click="$dispatch('close')"
                class="text-gray-400 hover:text-gray-600 text-xl"
            >
                &times;
            </button>

        </div>


        {{-- Details --}}
        <div class="mt-5 space-y-4">

            {{-- Name --}}
            <div>

                <p class="text-sm text-gray-500">
                    Name
                </p>

                <p
                    class="font-medium text-gray-900"
                    x-text="data.name ?? '—'"
                ></p>

            </div>


            {{-- Phone --}}
            <div>

                <p class="text-sm text-gray-500">
                    Phone
                </p>

                <p
                    class="text-gray-900"
                    x-text="data.phone ?? '—'"
                ></p>

            </div>


            {{-- Email --}}
            <div>

                <p class="text-sm text-gray-500">
                    Email
                </p>

                <p
                    class="text-gray-900"
                    x-text="data.email ?? '—'"
                ></p>

            </div>


            {{-- Address --}}
            <div>

                <p class="text-sm text-gray-500">
                    Address
                </p>

                <p
                    class="text-gray-900"
                    x-text="data.address ?? '—'"
                ></p>

            </div>


            {{-- Note --}}
            <div>

                <p class="text-sm text-gray-500">
                    Note
                </p>

                <p
                    class="text-gray-900"
                    x-text="data.note ?? '—'"
                ></p>

            </div>


            {{-- Created Date --}}
            <div>

                <p class="text-sm text-gray-500">
                    Created
                </p>

                <p
                    class="text-gray-900"
                    x-text="data.created_at ?? '—'"
                ></p>

            </div>

        </div>


        {{-- Footer --}}
        <div class="mt-6 flex justify-end border-t pt-4">

            <x-secondary-button
                x-on:click="$dispatch('close')"
            >
                Close
            </x-secondary-button>

        </div>

    </div>

</x-modal>