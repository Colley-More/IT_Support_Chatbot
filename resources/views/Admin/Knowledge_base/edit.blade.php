<x-layouts.admin>
    <div class="mb-8">

    <h1 class="text-3xl font-bold text-blue-900">

        Edit Knowledge Base Article

    </h1>

    <p class="text-gray-600">

        Update article information.

    </p>

</div>

    <div class="relative min-h-screen bg-gray-100">

        <!-- Chatbot Watermark -->
        <div class="absolute inset-0 flex justify-center items-center pointer-events-none">

            <img src="{{ asset('images/Chatbot_logo.png') }}"
                 class="w-[900px] opacity-10"
                 alt="Chatbot Logo">

        </div>

        <div class="relative z-10 py-8">

            <div class="max-w-5xl mx-auto px-6">

                <div class="bg-white rounded-xl shadow-lg p-8">

                    @if ($errors->any())

                        <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded-lg mb-6">

                            <strong>Please fix the following errors:</strong>

                            <ul class="list-disc ml-6 mt-2">

                                @foreach($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif

                    <form method="POST"
                          action="{{ route('admin.knowledge-base.update',$article) }}">

                        @csrf
                        @method('PUT')

                        <!-- Title -->

                        <div class="mb-6">

                            <label class="block font-semibold mb-2">
                                Article Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                value="{{ old('title',$article->title) }}"
                                class="w-full rounded-lg border-gray-300"
                                required>

                        </div>

                        <!-- Category -->

                        <div class="mb-6">

                            <label class="block font-semibold mb-2">
                                Category
                            </label>

                            <select
                                name="category_id"
                                class="w-full rounded-lg border-gray-300"
                                required>

                                @foreach($categories as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        @selected(old('category_id',$article->category_id)==$category->id)>

                                        {{ $category->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <!-- Summary -->

                        <div class="mb-6">

                            <label class="block font-semibold mb-2">
                                Summary
                            </label>

                            <textarea
                                name="summary"
                                rows="4"
                                class="w-full rounded-lg border-gray-300"
                                required>{{ old('summary',$article->summary) }}</textarea>

                        </div>

                        <!-- Content -->

                        <div class="mb-6">

                            <label class="block font-semibold mb-2">
                                Article Content
                            </label>

                            <textarea
                                name="content"
                                rows="12"
                                class="w-full rounded-lg border-gray-300"
                                required>{{ old('content',$article->content) }}</textarea>

                        </div>

                        <!-- Status -->

                        <div class="mb-8">

                            <label class="block font-semibold mb-2">
                                Status
                            </label>

                            <select
                                name="status"
                                class="w-full rounded-lg border-gray-300">

                                <option value="draft"
                                    {{ old('status',$article->status)=='draft' ? 'selected' : '' }}>
                                    Draft
                                </option>

                                <option value="published"
                                    {{ old('status',$article->status)=='published' ? 'selected' : '' }}>
                                    Published
                                </option>

                            </select>

                        </div>

                        <div class="flex gap-4">

                            <button
                                type="submit"
                                class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-3 rounded-lg">

                                Update Article

                            </button>

                            <a href="{{ route('admin.knowledge-base.index') }}"
                               class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg">

                                Cancel

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-layouts.admin>

