<x-layouts.admin>

    <!-- Page Header -->

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">

                Edit FAQ

            </h1>

            <p class="text-gray-500">

                Update the selected Frequently Asked Question.

            </p>

        </div>

        <a href="{{ route('admin.faqs.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-lg">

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

    <!-- Edit FAQ Card -->

    <div class="bg-white rounded-xl shadow-lg">

        <div class="bg-blue-900 text-white px-6 py-4 rounded-t-xl">

            <h2 class="text-xl font-bold">

                Edit FAQ

            </h2>

        </div>

        <div class="p-6">

            <form method="POST"
                  action="{{ route('admin.faqs.update',$faq) }}">

                @csrf
                @method('PUT')

                <!-- Question & Category -->

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                    <div>

                        <label class="block font-medium mb-2">

                            Question

                        </label>

                        <input
                            type="text"
                            name="question"
                            value="{{ old('question',$faq->question) }}"
                            class="w-full rounded-lg border-gray-300"
                            required>

                    </div>

                    <div>

                        <label class="block font-medium mb-2">

                            Category

                        </label>

                        <select
                            name="category_id"
                            class="w-full rounded-lg border-gray-300"
                            required>

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}"
                                    {{ $faq->category_id == $category->id ? 'selected' : '' }}>

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

                <!-- Answer -->

                <div class="mb-6">

                    <label class="block font-medium mb-2">

                        Answer

                    </label>

                    <textarea
                        name="answer"
                        rows="8"
                        class="w-full rounded-lg border-gray-300"
                        required>{{ old('answer',$faq->answer) }}</textarea>

                </div>

                <!-- Status -->

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <label class="block font-medium mb-2">

                            Status

                        </label>

                        <select
                            name="status"
                            class="w-full rounded-lg border-gray-300">

                            <option value="draft"
                                {{ $faq->status=='draft' ? 'selected' : '' }}>

                                Draft

                            </option>

                            <option value="published"
                                {{ $faq->status=='published' ? 'selected' : '' }}>

                                Published

                            </option>

                        </select>

                    </div>

                    <div>

                        <label class="block font-medium mb-2">

                            Views

                        </label>

                        <input
                            type="text"
                            value="{{ $faq->views }}"
                            class="w-full rounded-lg border-gray-300 bg-gray-100"
                            readonly>

                    </div>

                </div>

                <!-- Buttons -->

                <div class="mt-8 flex justify-end gap-4">

                    <a href="{{ route('admin.faqs.index') }}"
                       class="border border-gray-400 px-6 py-3 rounded-lg hover:bg-gray-100">

                        Cancel

                    </a>

                    <button
                        type="submit"
                        class="bg-blue-900 hover:bg-blue-800 text-white px-8 py-3 rounded-lg">

                        <i class="fas fa-save mr-2"></i>

                        Update FAQ

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin>
