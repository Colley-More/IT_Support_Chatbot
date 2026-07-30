<x-layouts.agent>

    <div class="flex justify-between items-center mb-8">

        <h1 class="text-3xl font-bold text-blue-900">

            Knowledge Base

        </h1>

    </div>

    <!-- Search -->

    <div class="bg-white rounded-xl shadow p-6 mb-8">

        <form method="GET">

            <div class="grid md:grid-cols-3 gap-4">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search articles..."
                    class="rounded-lg border-gray-300">

                <select
                    name="category"
                    class="rounded-lg border-gray-300">

                    <option value="">

                        All Categories

                    </option>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            @selected(request('category')==$category->id)>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

                <button
                    class="bg-blue-900 text-white rounded-lg">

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

                    <th class="p-4 text-left">

                        Title

                    </th>

                    <th class="p-4 text-left">

                        Category

                    </th>

                    <th class="p-4 text-left">

                        Views

                    </th>

                    <th class="p-4 text-left">

                        Action

                    </th>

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

                            {{ $article->views }}

                        </td>

                        <td class="p-4">

                            <a href="{{ route('agent.knowledge-base.show',$article) }}"
                               class="text-blue-900 font-semibold">

                                Read Article

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="text-center py-8 text-gray-500">

                            No articles found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $articles->links() }}

    </div>

</x-layouts.agent>
