
<x-modal name="edit-category" max-width="sm">
    <div class="relative w-full max-w-md max-h-full p-4">
        <x-form-loading show="loading"></x-form-loading>
    <div class="flex items-center justify-between pb-4 border-b border-default md:pb-5">
        <h3 class="text-lg font-medium text-heading">
            Edit category
        </h3>
        <button  x-on:click="$dispatch('close')" type="button" class="inline-flex items-center justify-center text-sm bg-transparent text-body hover:bg-neutral-tertiary hover:text-heading rounded-lg w-9 h-9 ms-auto">
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
            <span class="sr-only">Close modal</span>
        </button>
    </div>
    <form method="POST" x-ref="frm" @submit.prevent="update(data.id)">
        @csrf
        @method('PUT')

        <div class="mt-4">
            <x-input-label for="name" value="Name" />

            <x-text-input
                id="name"
                name="name"
                x-model="data.name"
                type="text"
                class="mt-1 block w-full"
                required
            />
        </div>

        <div class="mt-4">
            <x-input-label for="note" value="Note" />

            <textarea 
            id="note" name="note" rows="4"
            x-model="data.note"
            class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            ></textarea>    
        </div>

        <div class="mt-6 flex justify-end gap-3 border-t border-default md:pt-6">
            <x-secondary-button
                x-on:click="$dispatch('close')"
            >
                Cancel
            </x-secondary-button>

            <x-primary-button>
                Save
            </x-primary-button>
        </div>
    </form>
</div>
</x-modal>
