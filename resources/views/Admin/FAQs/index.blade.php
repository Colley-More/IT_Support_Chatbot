<x-layouts.admin>

    <!-- Page Header -->

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">

                FAQ Management

            </h1>

            <p class="text-gray-500">

                Create and manage Frequently Asked Questions.

            </p>

        </div>

    </div>

    <!-- Success Message -->

    @if(session('success'))

        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">

            {{ session('success') }}

        </div>

    @endif

    <!-- Create FAQ -->

    <div class="bg-white rounded-xl shadow-lg mb-8">

        <div class="bg-blue-900 text-white px-6 py-4 rounded-t-xl">

            <h2 class="text-xl font-bold">

                Create FAQ

            </h2>

        </div>

        <div class="p-6">

            <form method="POST"
                  action="{{ route('admin.faqs.store') }}">

                @csrf

                <!-- Question & Category -->

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

                    <div>

                        <label class="block font-medium mb-2">

                            Question

                        </label>

                        <input
                            type="text"
                            name="question"
                            value="{{ old('question') }}"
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

                            <option value="">

                                Select Category

                            </option>

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}">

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
                        rows="6"
                        class="w-full rounded-lg border-gray-300"
                        required>{{ old('answer') }}</textarea>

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

                            <option value="draft">

                                Draft

                            </option>

                            <option value="published">

                                Published

                            </option>

                        </select>

                    </div>

                </div>

                <!-- Buttons -->

                <div class="mt-8 flex justify-end gap-4">

                    <button
                        type="reset"
                        class="border border-gray-400 px-6 py-3 rounded-lg">

                        Reset

                    </button>

                    <button
                        class="bg-blue-900 hover:bg-blue-800 text-white px-8 py-3 rounded-lg">

                        <i class="fas fa-save mr-2"></i>

                        Save FAQ

                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- Search -->

    <div class="bg-white rounded-xl shadow p-6 mb-6">

        <form method="GET">

            <div class="flex gap-4">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search FAQ..."
                    class="w-full rounded-lg border-gray-300">

                <button
                    class="bg-red-600 hover:bg-red-700 text-white px-6 rounded-lg">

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

                    <th class="px-6 py-4 text-left">

                        ID

                    </th>

                    <th>

                        Question

                    </th>

                    <th>

                        Category

                    </th>

                    <th>

                        Status

                    </th>

                    <th>

                        Views

                    </th>

                    <th>

                        Actions

                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($faqs as $faq)

                <tr class="border-b hover:bg-gray-50">

                    <td class="px-6 py-4">

                        {{ $faq->id }}

                    </td>

                    <td>

                        {{ Str::limit($faq->question,60) }}

                    </td>

                    <td>

                        {{ $faq->category->name }}

                    </td>

                    <td>

                        @if($faq->status=='published')

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                                Published

                            </span>

                        @else

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">

                                Draft

                            </span>

                        @endif

                    </td>

                    <td>

                        {{ $faq->views }}

                    </td>

                    <td>

                        <div class="flex justify-center gap-4">

                            <a
                                href="{{ route('admin.faqs.edit',$faq) }}"
                                class="text-yellow-600">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.faqs.destroy',$faq) }}">

                                @csrf

                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete FAQ?')"
                                    class="text-red-600">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6"
                        class="text-center py-10">

                        No FAQs Available.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $faqs->links() }}

    </div>

</x-layouts.admin>
