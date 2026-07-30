<x-layouts.agent>

    <div class="mb-8 flex justify-between items-center">

        <h1 class="text-3xl font-bold text-blue-900">

            Knowledge Base Article

        </h1>

        <a href="{{ route('agent.knowledge-base.index') }}"
           class="bg-gray-700 hover:bg-gray-800 text-white px-5 py-2 rounded-lg">

            ← Back

        </a>

    </div>

    <div class="bg-white rounded-xl shadow-lg p-8">

        <!-- Title -->

        <h2 class="text-4xl font-bold text-blue-900">

            {{ $article->title }}

        </h2>

        <!-- Category & Status -->

        <div class="flex gap-3 mt-4 mb-8">

            <span class="bg-blue-100 text-blue-900 px-4 py-1 rounded-full">

                {{ $article->category->name }}

            </span>

            <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full">

                {{ ucfirst($article->status) }}

            </span>

        </div>

        <!-- Summary -->

        <div class="mb-8">

            <h3 class="text-xl font-bold text-red-600 mb-3">

                Summary

            </h3>

            <p class="text-gray-700">

                {{ $article->summary }}

            </p>

        </div>

        <!-- Article Content -->

        <div class="mb-8">

            <h3 class="text-xl font-bold text-red-600 mb-3">

                Article Content

            </h3>

            <div class="bg-gray-50 rounded-lg p-6 leading-8 whitespace-pre-line">

                {{ $article->content }}

            </div>

        </div>

        <!-- Footer Information -->

        <div class="border-t pt-6 flex justify-between items-center">

            <div>

                <p class="text-gray-600">

                    Views:
                    <strong>{{ $article->views }}</strong>

                </p>

                <p class="text-gray-600">

                    Published:

                    {{ $article->created_at->format('d M Y') }}

                </p>

            </div>

            <a href="{{ route('agent.knowledge-base.index') }}"
               class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-3 rounded-lg">

                Return to Knowledge Base

            </a>

        </div>

    </div>

</x-layouts.agent>
