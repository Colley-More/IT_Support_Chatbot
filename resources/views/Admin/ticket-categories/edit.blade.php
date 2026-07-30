<x-layouts.admin>

<div class="mb-8">

    <h1 class="text-3xl font-bold text-blue-900">
        Edit Ticket Category
    </h1>

    <p class="text-gray-600">
        Update the details of this ticket category.
    </p>

</div>

<div class="relative min-h-screen bg-gray-100">

    <!-- Background Logo -->

    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">

        <img
            src="{{ asset('images/Chatbot_logo.png') }}"
            class="w-[900px] opacity-5"
            alt="Chatbot Logo">

    </div>

    <div class="relative z-10">

        <div class="container mx-auto px-4">

            <div class="max-w-3xl mx-auto">

                <div class="bg-white rounded-xl shadow-lg">

                    <!-- Header -->

                    <div class="bg-blue-900 text-white rounded-t-xl px-6 py-4">

                        <h2 class="text-xl font-bold">

                            Edit Ticket Category

                        </h2>

                    </div>

                    <!-- Body -->

                    <div class="p-8">

                        @if($errors->any())

                            <div class="bg-red-100 border border-red-400 text-red-700 rounded-lg p-4 mb-6">

                                <strong>Please fix the following errors:</strong>

                                <ul class="list-disc ml-6 mt-2">

                                    @foreach($errors->all() as $error)

                                        <li>{{ $error }}</li>

                                    @endforeach

                                </ul>

                            </div>

                        @endif

                        <form method="POST"
                              action="{{ route('admin.ticket-categories.update', $ticketCategory) }}">

                            @csrf

                            @method('PUT')

                            <!-- Category Name -->

                            <div class="mb-6">

                                <label class="block text-gray-700 font-semibold mb-2">

                                    Category Name

                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name', $ticketCategory->name) }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    required>

                            </div>

                            <!-- Description -->

                            <div class="mb-6">

                                <label class="block text-gray-700 font-semibold mb-2">

                                    Description

                                </label>

                                <textarea
                                    name="description"
                                    rows="5"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('description', $ticketCategory->description) }}</textarea>

                            </div>

                            <!-- Status -->

                            <div class="mb-8">

                                <label class="inline-flex items-center">

                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        class="rounded border-gray-300"

                                        {{ old('is_active', $ticketCategory->is_active) ? 'checked' : '' }}>

                                    <span class="ml-3 text-gray-700">

                                        Active Category

                                    </span>

                                </label>

                            </div>

                            <!-- Buttons -->

                            <div class="flex justify-end gap-4">

                                <a href="{{ route('admin.ticket-categories.index') }}"
                                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                                    Cancel

                                </a>

                                <button
                                    type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg">

                                    Update Category

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</x-layouts.admin>
