<x-layouts.admin>

<div class="container mx-auto px-6 py-8">

    <div class="flex justify-between items-center mb-6">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">
                Ticket Categories
            </h1>

            <p class="text-gray-600">
                Manage ticket categories used when users submit support requests.
            </p>

        </div>

        <a href="{{ route('admin.ticket-categories.create') }}"
           class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg shadow">

            + New Category

        </a>

    </div>

    @if(session('success'))

        <div class="bg-green-100 border border-green-400 text-green-700 p-4 rounded mb-6">

            {{ session('success') }}

        </div>

    @endif

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <table class="min-w-full">

            <thead class="bg-blue-900 text-white">

            <tr>

                <th class="px-6 py-3 text-left">Name</th>

                <th class="px-6 py-3 text-left">Description</th>

                <th class="px-6 py-3 text-center">Status</th>

                <th class="px-6 py-3 text-center">Actions</th>

            </tr>

            </thead>

            <tbody>

            @forelse($categories as $category)

                <tr class="border-b">

                    <td class="px-6 py-4 font-semibold">

                        {{ $category->name }}

                    </td>

                    <td class="px-6 py-4">

                        {{ $category->description }}

                    </td>

                    <td class="px-6 py-4 text-center">

                        @if($category->is_active)

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                                Active

                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">

                                Inactive

                            </span>

                        @endif

                    </td>

                    <td class="px-6 py-4 text-center space-x-2">

                        <a href="{{ route('admin.ticket-categories.show',$category) }}"
                           class="text-blue-600">

                            View

                        </a>

                        <a href="{{ route('admin.ticket-categories.edit',$category) }}"
                           class="text-yellow-600">

                            Edit

                        </a>

                        <form action="{{ route('admin.ticket-categories.destroy',$category) }}"
                              method="POST"
                              class="inline">

                            @csrf

                            @method('DELETE')

                            <button
                                onclick="return confirm('Delete this category?')"
                                class="text-red-600">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4" class="text-center py-8">

                        No categories found.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $categories->links() }}

    </div>

</div>

</x-layouts.admin>
