<x-layout title="Category Management">

    <main class=" pt-24 pb-section-gap px-gutter max-w-container-max mx-auto">

        <header class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <h1 class="font-display-lg text-display-lg text-on-surface mb-2">Category Management</h1>
                <p class="font-body-md text-on-surface-variant">Organize your content structure, monitor performance
                    metrics, and refine your editorial taxonomy for maximum audience engagement.</p>
            </div>
            <a class="bg-primary text-on-primary px-6 py-3 rounded-lg font-ui-button text-ui-button shadow-sm hover:opacity-90 active:scale-95 transition-all flex items-center gap-2 whitespace-nowrap"
                href="{{ route('dashboard.categories.create') }}">
                <span class="material-symbols-outlined">add</span>
                Create Category
            </a>
        </header>

        <div class="flex flex-col md:flex-row gap-4 items-center justify-between mb-8">
            <div class="relative w-full md:w-96">
                <span
                    class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input
                    class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl pl-12 pr-4 py-3 font-ui-label text-ui-label focus:border-primary outline-none transition-all"
                    placeholder="Filter categories by name..." type="text" />
            </div>
            <div class="flex items-center gap-2 bg-surface-container-low p-1 rounded-lg">
                <button class="p-2 bg-surface-container-lowest text-primary rounded shadow-sm">
                    <span class="material-symbols-outlined">grid_view</span>
                </button>
                <button class="p-2 text-on-surface-variant">
                    <span class="material-symbols-outlined">list</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

            @foreach ($categories as $category)
                <div
                    class="md:col-span-4 bg-surface-container-lowest border border-outline-variant rounded-xl p-8 hover:border-primary transition-colors flex flex-col justify-between">

                    <div>

                        <div class="flex justify-between items-start mb-4">

                            <h2 class="font-headline-md text-2xl font-bold text-on-surface">
                                {{ $category->name }}
                            </h2>
                                <div class="flex items-center gap-2">
                            <a href="{{ route('dashboard.categories.edit', $category->id) }}"
                                class="p-2 hover:bg-surface-variant rounded transition-colors text-on-surface-variant"
                                title="Edit">

                                <span class="material-symbols-outlined">edit</span>

                            </a>
                            <button
                                onclick="confirm('Are you sure you want to delete this category?') ? document.getElementById('deletecategory{{ $category->id }}').submit() : null;"
                                class="p-2 text-on-surface-variant hover:bg-surface-container rounded-lg transition-all"
                                title="Delete">

                                <span class="material-symbols-outlined">delete</span>
                            </button>

                            <form id="deletecategory{{ $category->id }}"
                                action="{{ route('dashboard.categories.destroy', $category->id) }}" method="POST"
                                style="display: none;">

                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                         </div>

                        <p class="font-body-md text-on-surface-variant text-base mb-6">
                            {{ $category->description ?? 'No description' }}
                        </p>

                    </div>

                    <div>

                        <div class="flex items-center justify-between mb-4">

                            <div class="flex flex-col">
                                <span class="font-metadata text-metadata text-on-surface-variant uppercase">Views</span>
                                <span class="font-bold text-xl">
                                    44
                                </span>
                            </div>

                            <div class="flex flex-col items-end">
                                <span class="font-metadata text-metadata text-on-surface-variant uppercase">Posts</span>
                                <span class="font-bold text-xl">
                                    20
                                </span>
                            </div>

                        </div>

                    </div>

                </div>
            @endforeach

            <!-- Add Category -->
            <a href="{{ route('dashboard.categories.create') }}"
                class="md:col-span-4 bg-surface-container-lowest border border-outline-variant rounded-xl p-8 border-dashed flex flex-col items-center justify-center text-center opacity-60 hover:opacity-100 hover:bg-surface transition-all cursor-pointer">

                <div class="w-12 h-12 rounded-full border border-outline-variant flex items-center justify-center mb-4">
                    <span class="material-symbols-outlined text-on-surface-variant">add</span>
                </div>

                <p class="font-ui-label text-ui-label">Add Category Idea</p>

                <p class="font-metadata text-metadata text-on-surface-variant mt-1">
                    Draft a new category skeleton
                </p>

            </a>

        </div>
    </main>
</x-layout>