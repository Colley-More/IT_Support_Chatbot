<x-layouts.admin>

<div class="max-w-3xl mx-auto py-8">

    <div class="bg-white rounded-xl shadow-lg p-8">

        <h1 class="text-3xl font-bold text-blue-900 mb-6">

            Create Ticket Category

        </h1>

        <form method="POST"
              action="{{ route('admin.ticket-categories.store') }}">

            @csrf

            <div class="mb-6">

                <label class="block font-semibold mb-2">

                    Category Name

                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="w-full border rounded-lg px-4 py-3"
                    required>

            </div>

            <div class="mb-6">

                <label class="block font-semibold mb-2">

                    Description

                </label>

                <textarea
                    name="description"
                    rows="5"
                    class="w-full border rounded-lg px-4 py-3">{{ old('description') }}</textarea>

            </div>

            <div class="mb-6">

                <label class="inline-flex items-center">

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        checked>

                    <span class="ml-2">

                        Active

                    </span>

                </label>

            </div>

            <div class="flex justify-end space-x-4">

                <a href="{{ route('admin.ticket-categories.index') }}"
                   class="bg-gray-500 text-white px-6 py-2 rounded">

                    Cancel

                </a>

                <button
                    type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded">

                    Save Category

                </button>

            </div>

        </form>

    </div>

</div>

</x-layouts.admin>
