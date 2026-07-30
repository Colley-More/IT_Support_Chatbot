<x-layouts.admin>

<div class="space-y-8">

    <!-- Header -->

    <div class="flex justify-between items-center">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">

                Edit FAQ Category

            </h1>

            <p class="text-gray-600 mt-2">

                Update the details of this FAQ category.

            </p>

        </div>

        <a href="{{ route('admin.faq-categories.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-lg shadow">

            <i class="fas fa-arrow-left mr-2"></i>

            Back

        </a>

    </div>

    <!-- Validation Errors -->

    @if ($errors->any())

        <div class="bg-red-100 border border-red-300 text-red-700 rounded-lg p-4">

            <ul class="list-disc pl-5">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <!-- Edit Form -->

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <div class="bg-blue-900 text-white px-6 py-4">

            <h2 class="text-xl font-bold">

                Update FAQ Category

            </h2>

        </div>

        <div class="p-8">

            <form action="{{ route('admin.faq-categories.update', $faqCategory) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <label class="block mb-2 font-semibold">

                            Category Name

                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $faqCategory->name) }}"
                            class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500"
                            required>

                    </div>

                    <div>

                        <label class="block mb-2 font-semibold">

                            Description

                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            class="w-full rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $faqCategory->description) }}</textarea>

                    </div>

                </div>

                <div class="mt-8 flex justify-end gap-4">

                    <a href="{{ route('admin.faq-categories.index') }}"
                       class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg">

                        Cancel

                    </a>

                    <button
                        type="submit"
                        class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-3 rounded-lg">

                        <i class="fas fa-save mr-2"></i>

                        Update Category

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</x-layouts.admin>
