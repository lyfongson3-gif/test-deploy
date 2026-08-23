<x-app-layout>
    <div class="flex items-center justify-between mb-6">

    <!-- Search Input (LEFT) -->
    <form method="get" action="{{ route('category.index') }}" class="max-w-md w-full">
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-body" ...></svg>
            </div>

            <input type="search"
                id="search"
                name="search"
                class="block w-full p-3 ps-9 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-lg"
                placeholder="Search name..." />

            <button type="submit"
                class="absolute end-1.5 bottom-1.5 text-white bg-brand hover:bg-brand-strong font-medium rounded text-xs px-3 py-1.5">
                Search
            </button>
        </div>
    </form>

    <!-- Add Button (RIGHT) -->
    <button
        x-data=""
        x-on:click="$dispatch('open-modal', 'add-category')"
        type="button"
        class="h-11 px-4 text-black bg-primary-400 rounded-lg text-sm font-medium hover:bg-primary-700">
        Add
    </button>
</div>

    

<div
    x-data="curdOperation({
        baseUrl:'/category',
        defaults: {
            id: null,
            name: '',
            note: ''
        }
    })" 
    class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="text-sm text-body bg-neutral-secondary-medium border-b border-default-medium">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    #
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Category name
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    Note
                </th>
            </tr>
        </thead>
        <tbody>
            @forelse ( $categories as $category )
                <tr class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                    {{ $category->id }}
                </th>
                <td class="px-6 py-4">
                    {{ $category->name }}
                </td>
                <td class="px-6 py-4">
                    {{ $category->note }}
                </td>
                <td class="px-6 py-4 text-right">
                    <button
                    x-on:click="
                        $dispatch('open-modal', 'edit-category');
                        show({{ $category->id }});
                    "
                    class="font-medium text-primary-500 hover:underline">Edit</button>
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="100%" class="py-16 text-center">
                        <div class="flex flex-col items-center justify-center text-gray-400"> 
                            <!-- Icon -->
                            <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 13h6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5l2 2h5a2 2 0 012 2v16a2 2 0 01-2 2z" />
                            </svg>
                            <p class="text-sm">No record found</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-2">
        {{ $categories->links() }}
    </div>
    @include('category.add')
    @include('category.edit')
</div>
</x-app-layout>