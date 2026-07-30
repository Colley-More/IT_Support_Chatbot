<x-layouts.admin>
<div class="mb-8">

    <h1 class="text-3xl font-bold text-blue-900">

        Knowledge Base Article

    </h1>

    <p class="text-gray-600">

        View article details.

    </p>

</div>
    

    <div class="relative min-h-screen bg-gray-100">

        <!-- Chatbot Watermark -->

        <div class="absolute inset-0 flex justify-center items-center pointer-events-none">

            <img src="{{ asset('images/Chatbot_logo.png') }}"
                 alt="Chatbot Logo"
                 class="w-[900px] opacity-10">

        </div>

        <div class="relative z-10 py-8">

            <div class="max-w-5xl mx-auto px-6">

                <div class="bg-white rounded-xl shadow-lg p-8">

                    <!-- Title -->

                    <h1 class="text-4xl font-bold text-blue-900 mb-3">

                        {{ $article->title }}

                    </h1>

                    <!-- Category & Status -->

                    <div class="flex flex-wrap gap-3 mb-6">

                        <span class="bg-blue-100 text-blue-800 px-4 py-1 rounded-full">

                            {{ $article->category->name }}

                        </span>

                        @if($article->status == 'published')

                            <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full">

                                Published

                            </span>

                        @else

                            <span class="bg-yellow-100 text-yellow-700 px-4 py-1 rounded-full">

                                Draft

                            </span>

                        @endif

                    </div>

                    <!-- Information -->

                    <div class="grid md:grid-cols-3 gap-6 mb-8">

                        <div>

                            <h3 class="font-semibold text-gray-700">

                                Author

                            </h3>

                            <p class="text-gray-600">

                                {{ $article->author->name ?? 'Administrator'}}

                            </p>

                        </div>

                        <div>

                            <h3 class="font-semibold text-gray-700">

                                Views

                            </h3>

                            <p class="text-gray-600">

                                {{ $article->views }}

                            </p>

                        </div>

                        <div>

                            <h3 class="font-semibold text-gray-700">

                                Created

                            </h3>

                            <p class="text-gray-600">

                                {{ $article->created_at->format('d M Y') }}

                            </p>

                        </div>

                    </div>

                    <!-- Summary -->

                    <div class="mb-8">

                        <h2 class="text-xl font-bold text-red-600 mb-3">

                            Summary

                        </h2>

                        <p class="text-gray-700 leading-relaxed">

                            {{ $article->summary }}

                        </p>

                    </div>

                    <!-- Content -->

                    <div>

                        <h2 class="text-xl font-bold text-red-600 mb-3">

                            Article Content

                        </h2>

                        <div class="bg-gray-50 rounded-lg p-6 leading-8 text-gray-800 whitespace-pre-line">

                            {{ $article->content }}

                        </div>

                    </div>

                    <!-- Footer -->

                    <div class="mt-10 border-t pt-6 flex justify-between items-center">

                        <div class="text-sm text-gray-500">

                            Last Updated:
                            {{ $article->updated_at->format('d M Y H:i') }}

                        </div>

                        <div class="space-x-2">

                            <a href="{{ route('admin.knowledge-base.edit', $article) }}"
                               class="bg-blue-900 hover:bg-blue-800 text-white px-5 py-2 rounded-lg">

                                Edit Article

                            </a>

                            <form action="{{ route('admin.knowledge-base.destroy', $article) }}"
                                  method="POST"
                                  class="inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete this article?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layouts.admin>
