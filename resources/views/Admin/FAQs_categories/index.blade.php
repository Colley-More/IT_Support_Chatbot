<x-layouts.admin>

    <!-- Page Header -->

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">

                FAQ Category Management

            </h1>

            <p class="text-gray-500">

                Create and manage Frequently Asked Question categories.

            </p>

        </div>

    </div>

    <!-- Success Message -->

    @if(session('success'))

        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">

            {{ session('success') }}

        </div>

    @endif

    <!-- Create Category -->

    <div class="bg-white rounded-xl shadow-lg mb-8">

        <div class="bg-blue-900 text-white px-6 py-4 rounded-t-xl">

            <h2 class="text-xl font-bold">

                Create FAQ Category

            </h2>

        </div>

        <div class="p-6">

            <form method="POST"
                  action="{{ route('admin.faq-categories.store') }}">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <label class="block font-medium mb-2">

                            Category Name

                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="w-full rounded-lg border-gray-300"
                            required>

                    </div>

                    <div>

                        <label class="block font-medium mb-2">

                            Description

                        </label>

                        <textarea
                            name="description"
                            rows="3"
                            class="w-full rounded-lg border-gray-300"></textarea>

                    </div>

                </div>

                <div class="mt-6 flex justify-end">

                    <button
                        class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-3 rounded-lg">

                        <i class="fas fa-save mr-2"></i>

                        Save Category

                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- Search -->

    <div class="bg-white rounded-xl shadow mb-6 p-6">

        <form method="GET">

            <div class="flex gap-4">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search category..."
                    class="w-full rounded-lg border-gray-300">

                <button
                    class="bg-red-600 hover:bg-red-700 text-white px-6 rounded-lg">

                    Search

                </button>

            </div>

        </form>

    </div>

    <!-- Categories Table -->

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <table class="min-w-full">

            <thead class="bg-blue-900 text-white">

                <tr>

                    <th class="px-6 py-4 text-left">

                        ID

                    </th>

                    <th class="text-left">

                        Category

                    </th>

                    <th class="text-left">

                        Description

                    </th>

                    <th class="text-left">

                        FAQs

                    </th>

                    <th class="text-center">

                        Actions

                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($categories as $category)

                <tr class="border-b hover:bg-gray-50">

                    <td class="px-6 py-4">

                        {{ $category->id }}

                    </td>

                    <td>

                        {{ $category->name }}

                    </td>

                    <td>

                        {{ $category->description }}

                    </td>

                    <td>

                        {{ $category->faqs()->count() }}

                    </td>

                    <td>

                        <div class="flex justify-center gap-4">

                            <a href="{{ route('admin.faq-categories.edit',$category) }}"
                               class="text-yellow-600">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.faq-categories.destroy',$category) }}">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete this category?')"
                                    class="text-red-600">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5"
                        class="text-center py-10">

                        No FAQ Categories Found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $categories->links() }}

    </div>

</x-layouts.admin>
