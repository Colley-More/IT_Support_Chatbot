<x-layouts.admin>

<div class="space-y-8">

    <!-- Page Header -->
    <div class="flex justify-between items-center">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">
                Category Details
            </h1>

            <p class="text-gray-600 mt-2">
                View information about this Knowledge Base category.
            </p>

        </div>

        <a href="{{ route('admin.knowledge-base-categories.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-lg shadow">

            ← Back to Categories

        </a>

    </div>

    <!-- Category Information Card -->

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <div class="bg-blue-900 text-white px-6 py-4">

            <h2 class="text-xl font-bold">
                Category Information
            </h2>

        </div>

        <div class="p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <div>

                    <label class="block text-sm font-semibold text-gray-500 mb-2">
                        Category Name
                    </label>

                    <p class="text-lg font-bold text-blue-900">
                        {{ $category->name }}
                    </p>

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-500 mb-2">
                        Slug
                    </label>

                    <p class="text-gray-700">
                        {{ $category->slug }}
                    </p>

                </div>

            </div>

            <div class="mt-8">

                <label class="block text-sm font-semibold text-gray-500 mb-2">
                    Description
                </label>

                <div class="border rounded-lg bg-gray-50 p-4">

                    {{ $category->description ?: 'No description available.' }}

                </div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-8">

                <div>

                    <label class="block text-sm font-semibold text-gray-500 mb-2">
                        Created On
                    </label>

                    <p>
                        {{ $category->created_at->format('d M Y H:i') }}
                    </p>

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-500 mb-2">
                        Last Updated
                    </label>

                    <p>
                        {{ $category->updated_at->format('d M Y H:i') }}
                    </p>

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-500 mb-2">
                        Articles
                    </label>

                    <p class="font-bold text-red-600">
                        {{ $category->articles()->count() }}
                    </p>

                </div>

            </div>

            <div class="border-t mt-8 pt-6 flex justify-end gap-3">

                <a href="{{ route('admin.knowledge-base-categories.edit',$category) }}"
                   class="bg-blue-900 hover:bg-blue-800 text-white px-5 py-2 rounded-lg">

                    <i class="fas fa-edit mr-2"></i>
                    Edit

                </a>

                <form action="{{ route('admin.knowledge-base-categories.destroy',$category) }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            onclick="return confirm('Delete this category?')"
                            class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg">

                        <i class="fas fa-trash mr-2"></i>
                        Delete

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</x-layouts.admin>

