<x-layouts.agent>

    <!-- Page Header -->

    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">

        <h1 class="text-3xl font-bold text-blue-900">

            Frequently Asked Questions

        </h1>

        <p class="text-gray-600 mt-2">

            Browse frequently asked questions to assist users in resolving common IT support issues.

        </p>

    </div>

    <!-- Search -->

    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">

        <form method="GET">

            <div class="flex gap-4">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search FAQs..."
                    class="w-full rounded-lg border-gray-300">

                <button
                    class="bg-blue-900 hover:bg-blue-800 text-white px-6 rounded-lg">

                    Search

                </button>

            </div>

        </form>

    </div>

    <!-- FAQ Table -->

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <table class="min-w-full">

            <thead class="bg-blue-900 text-white">

                <tr>

                    <th class="p-4 text-left">

                        Question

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

                @forelse($faqs as $faq)

                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-4">

                            {{ $faq->question }}

                        </td>

                        <td class="p-4">

                            {{ $faq->category->name }}

                        </td>

                        <td class="p-4">

                            {{ $faq->views }}

                        </td>

                        <td class="p-4">

                            <a href="{{ route('agent.faqs.show',$faq) }}"
                               class="text-blue-900 font-semibold hover:underline">

                                Read

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="text-center py-8 text-gray-500">

                            No FAQs available.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->

    <div class="mt-6">

        {{ $faqs->links() }}

    </div>

</x-layouts.agent>
