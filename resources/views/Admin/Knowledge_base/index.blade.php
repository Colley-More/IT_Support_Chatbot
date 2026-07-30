<x-layouts.admin>

    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-blue-900">
                Knowledge Base
            </h1>
            <p class="text-gray-600">
                Manage support articles for the AIMSOFT IT Support Chatbot.
            </p>
        </div>
        <a href="{{ route('admin.knowledge-base.create') }}"
           class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-3 rounded-lg font-semibold shadow flex items-center gap-2">
            <span>+</span> Create New Article
        </a>
    </div>

    <div class="relative min-h-screen bg-gray-100">

        <!-- Watermark -->
        <div class="absolute inset-0 flex justify-center items-center pointer-events-none">

            <img src="{{ asset('images/Chatbot_logo.png') }}"
                 class="w-[900px] opacity-10"
                 alt="Chatbot Logo">

        </div>

        <div class="relative z-10 py-8">

            <div class="max-w-7xl mx-auto px-6">

                @if(session('success'))

                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>

                @endif

                <!-- Search -->

                <div class="bg-white rounded-xl shadow p-6 mb-6">

                    <form method="GET"
                          action="{{ route('admin.knowledge-base.index') }}">

                        <div class="grid md:grid-cols-3 gap-4">

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search article..."
                                class="rounded-lg border-gray-300">

                            <select
                                name="category"
                                class="rounded-lg border-gray-300">

                                <option value="">All Categories</option>

                                @foreach($categories as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        @selected(request('category')==$category->id)>

                                        {{ $category->name }}

                                    </option>

                                @endforeach

                            </select>

                            <button
                                class="bg-blue-900 hover:bg-blue-800 text-white rounded-lg">

                                Search

                            </button>

                        </div>

                    </form>

                </div>

                <!-- Articles -->

                <div class="bg-white rounded-xl shadow overflow-hidden">

                    <table class="min-w-full">

                        <thead class="bg-blue-900 text-white">

                            <tr>

                                <th class="p-4 text-left">Title</th>

                                <th class="p-4 text-left">Category</th>

                                <th class="p-4 text-left">Status</th>

                                <th class="p-4 text-left">Views</th>

                                <th class="p-4 text-left">Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($articles as $article)

                                <tr class="border-b">

                                    <td class="p-4">

                                        {{ $article->title }}

                                    </td>

                                    <td class="p-4">

                                        {{ $article->category->name }}

                                    </td>

                                    <td class="p-4">

                                        @if($article->status=='published')

                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded">

                                                Published

                                            </span>

                                        @else

                                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded">

                                                Draft

                                            </span>

                                        @endif

                                    </td>

                                    <td class="p-4">

                                        {{ $article->views }}

                                    </td>

                                    <td class="p-4 space-x-2">

                                        <a href="{{ route('admin.knowledge-base.show',$article) }}"
                                           class="text-blue-700">

                                            View

                                        </a>

                                        <a href="{{ route('admin.knowledge-base.edit',$article) }}"
                                           class="text-yellow-600">

                                            Edit

                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.knowledge-base.destroy',$article) }}"
                                            class="inline">

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                onclick="return confirm('Delete this article?')"
                                                class="text-red-600">

                                                Delete

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5"
                                        class="text-center py-10 text-gray-500">

                                        No knowledge base articles found.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-6">

                    {{ $articles->links() }}

                </div>

            </div>

        </div>

    </div>

</x-layouts.admin>
