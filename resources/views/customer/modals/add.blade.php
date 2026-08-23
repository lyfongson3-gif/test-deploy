<x-modal name="add-customer" max-width="md">

    <div class="relative w-full p-4">

        {{-- Header --}}
        <div class="flex items-center justify-between pb-4 border-b">

            <div>
                <h3 class="text-lg font-medium text-gray-900">
                    Add Customer
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Add a new customer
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
            action="{{ route('customer.store') }}"
            method="POST"
        >

            @csrf

            <div class="mt-5 space-y-4">

                {{-- Name --}}
                <div>

                    <label
                        for="name"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Enter customer name"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Phone --}}
                <div>

                    <label
                        for="phone"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Phone
                    </label>

                    <input
                        type="text"
                        name="phone"
                        id="phone"
                        value="{{ old('phone') }}"
                        placeholder="Enter phone number"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Email --}}
                <div>

                    <label
                        for="email"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        placeholder="Enter email address"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >

                </div>


                {{-- Address --}}
                <div>

                    <label
                        for="address"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Address
                    </label>

                    <textarea
                        name="address"
                        id="address"
                        rows="3"
                        placeholder="Enter customer address"
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >{{ old('address') }}</textarea>

                </div>


                {{-- Note --}}
                <div>

                    <label
                        for="note"
                        class="block mb-2 text-sm font-medium text-gray-700"
                    >
                        Note
                        <span class="text-gray-400">(Optional)</span>
                    </label>

                    <textarea
                        name="note"
                        id="note"
                        rows="3"
                        placeholder="Enter a note..."
                        class="w-full rounded-lg border-gray-300
                               focus:border-primary-500
                               focus:ring-primary-500"
                    >{{ old('note') }}</textarea>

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
                    Add Customer
                </button>

            </div>

        </form>

    </div>

</x-modal>