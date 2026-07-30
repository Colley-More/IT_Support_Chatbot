<x-layouts.admin>

    <!-- Page Header -->
    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">Create FAQ Category</h1>

            <p class="text-gray-500">Add a new category to organise your FAQs.</p>

        </div>

        <a href="{{ route('admin.faq-categories.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-lg shadow">

            <i class="fas fa-arrow-left mr-2"></i>

            Back

        </a>

    </div>

    <!-- Validation Errors -->

    @if ($errors->any())

        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">

            <ul class="list-disc ml-5">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <!-- Create Form -->

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <div class="bg-blue-900 text-white px-6 py-4">

            <h2 class="text-xl font-bold">New FAQ Category</h2>

        </div>

        <div class="p-8">

            <form method="POST" action="{{ route('admin.faq-categories.store') }}">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <label class="block mb-2 font-semibold">Category Name <span class="text-red-600">*</span></label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="e.g. Network Issues"
                            required>

                    </div>

                    <div>

                        <label class="block mb-2 font-semibold">Description</label>

                        <textarea
                            name="description"
                            rows="4"
                            class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                            placeholder="Brief description of this category...">{{ old('description') }}</textarea>

                    </div>

                </div>

                <div class="mt-8 flex justify-end gap-4">

                    <a href="{{ route('admin.faq-categories.index') }}"
                       class="border border-gray-400 px-6 py-3 rounded-lg hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                        class="bg-blue-900 hover:bg-blue-800 text-white px-8 py-3 rounded-lg">
                        <i class="fas fa-save mr-2"></i>
                        Save Category
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>
