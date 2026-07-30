<x-layouts.admin>

<div class="space-y-8">

    <!-- Header -->

    <div class="flex justify-between items-center">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">

                FAQ Category Details

            </h1>

            <p class="text-gray-600 mt-2">

                View information about this FAQ category.

            </p>

        </div>

        <a href="{{ route('admin.faq-categories.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-lg shadow">

            <i class="fas fa-arrow-left mr-2"></i>

            Back

        </a>

    </div>

    <!-- Details Card -->

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <div class="bg-blue-900 text-white px-6 py-4">

            <h2 class="text-xl font-bold">

                Category Information

            </h2>

        </div>

        <div class="p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <div>

                    <label class="block text-gray-500 mb-2">

                        Category Name

                    </label>

                    <p class="text-xl font-semibold">

                        {{ $faqCategory->name }}

                    </p>

                </div>

                <div>

                    <label class="block text-gray-500 mb-2">

                        Total FAQs

                    </label>

                    <p class="text-xl font-semibold">

                        {{ $faqCategory->faqs()->count() }}

                    </p>

                </div>

            </div>

            <div class="mt-8">

                <label class="block text-gray-500 mb-2">

                    Description

                </label>

                <div class="border rounded-lg p-4 bg-gray-50">

                    {{ $faqCategory->description ?: 'No description available.' }}

                </div>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">

                <div>

                    <label class="block text-gray-500 mb-2">

                        Created

                    </label>

                    <p>

                        {{ $faqCategory->created_at->format('d M Y H:i') }}

                    </p>

                </div>

                <div>

                    <label class="block text-gray-500 mb-2">

                        Last Updated

                    </label>

                    <p>

                        {{ $faqCategory->updated_at->format('d M Y H:i') }}

                    </p>

                </div>

            </div>

        </div>

    </div>

    <!-- Action Buttons -->

    <div class="flex justify-end gap-4">

        <a href="{{ route('admin.faq-categories.edit', $faqCategory) }}"
           class="bg-blue-900 hover:bg-blue-800 text-white px-5 py-3 rounded-lg">

            <i class="fas fa-edit mr-2"></i>

            Edit

        </a>

        <form action="{{ route('admin.faq-categories.destroy', $faqCategory) }}"
              method="POST">

            @csrf
            @method('DELETE')

            <button
                onclick="return confirm('Delete this category?')"
                class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg">

                <i class="fas fa-trash mr-2"></i>

                Delete

            </button>

        </form>

    </div>

</div>

</x-layouts.admin>
