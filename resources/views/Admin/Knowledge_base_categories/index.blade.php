<x-layouts.admin>

<div class="space-y-8">

    <!-- Page Header -->
    <div class="flex justify-between items-center">

        <div>
            <h1 class="text-3xl font-bold text-blue-900">
                Knowledge Base Categories
            </h1>

            <p class="text-gray-600 mt-2">
                Organize articles into categories for easier searching and management.
            </p>
        </div>

        <a href="{{ route('admin.knowledge-base-categories.create') }}"
           class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg shadow">
            <i class="fas fa-plus-circle mr-2"></i>
            New Category
        </a>

    </div>

    <!-- Success Message -->

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Statistics -->

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white rounded-xl shadow-lg p-6">

            <h3 class="text-gray-500">
                Total Categories
            </h3>

            <p class="text-4xl font-bold text-blue-900 mt-3">
                {{ $categories->total() }}
            </p>

        </div>

    </div>

    <!-- Search -->

    <div class="bg-white rounded-xl shadow-lg p-6">

        <form method="GET">

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">

                <div class="md:col-span-4">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search category..."
                        class="w-full rounded-lg border-gray-300">

                </div>

                <div>

                    <button type="submit"
                            class="w-full bg-blue-900 hover:bg-blue-800 text-white rounded-lg py-2">

                        Search

                    </button>

                </div>

            </div>

        </form>

    </div>

    <!-- Categories Table -->

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <div class="bg-blue-900 text-white px-6 py-4">

            <h2 class="text-xl font-bold">
                Knowledge Base Categories
            </h2>

        </div>

        <table class="min-w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="p-4 text-left">#</th>
                    <th class="p-4 text-left">Name</th>
                    <th class="p-4 text-left">Slug</th>
                    <th class="p-4 text-left">Description</th>
                    <th class="p-4 text-left">Created</th>
                    <th class="p-4 text-center">Actions</th>

                </tr>

            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4 font-semibold">
                            {{ $category->name }}
                        </td>

                        <td class="p-4">
                            {{ $category->slug }}
                        </td>

                        <td class="p-4">
                            {{ \Illuminate\Support\Str::limit($category->description,40) }}
                        </td>

                        <td class="p-4">
                            {{ $category->created_at->format('d M Y') }}
                        </td>

                        <td class="p-4">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('admin.knowledge-base-categories.show',$category) }}"
                                   class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded">

                                    View

                                </a>

                                <a href="{{ route('admin.knowledge-base-categories.edit',$category) }}"
                                   class="bg-blue-900 hover:bg-blue-800 text-white px-3 py-2 rounded">

                                    Edit

                                </a>

                                <form action="{{ route('admin.knowledge-base-categories.destroy',$category) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Delete this category?')"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded">

                                        Delete

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-8 text-gray-500">

                            No categories found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->

    <div class="mt-6">

        {{ $categories->links() }}

    </div>

</div>

</x-layouts.admin>
