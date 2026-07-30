<x-layouts.user>

<div class="container mx-auto px-6 py-8">

    <div class="mb-8">

        <h1 class="text-3xl font-bold text-blue-900">

            Create Support Ticket

        </h1>

        <p class="text-gray-600">

            Submit an IT issue that requires assistance from the support team.

        </p>

    </div>

    @if(session('success'))

        <div class="bg-green-100 border border-green-400 text-green-700 rounded-lg p-4 mb-6">

            {{ session('success') }}

        </div>

    @endif

    @if($errors->any())

        <div class="bg-red-100 border border-red-400 text-red-700 rounded-lg p-4 mb-6">

            <ul class="list-disc ml-6">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="bg-white rounded-xl shadow-lg p-8">

        @if(!empty($question))

            <div class="mb-6 bg-blue-50 border-l-4 border-blue-600 p-4 rounded">

                <h3 class="font-semibold text-blue-900">

                    AI Assistant Escalation

                </h3>

                <p class="text-gray-700 mt-2">

                    The AI assistant could not confidently answer your question.

                    A support ticket has been prepared below. Please review the
                    information before submitting it.

                </p>

            </div>

        @endif

        <form method="POST"
              action="{{ route('user.tickets.store') }}">

            @csrf

            <!-- Category -->

            <div class="mb-6">

                <label class="block font-semibold mb-2">

                    Category

                </label>

                <select
                    name="category_id"
                    class="w-full border rounded-lg px-4 py-3"
                    required>

                    <option value="">

                        Select Category

                    </option>

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- Title -->

            <div class="mb-6">

                <label class="block font-semibold mb-2">

                    Issue Title

                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $question ?? '') }}"
                    class="w-full border rounded-lg px-4 py-3"
                    placeholder="Brief summary of the issue"
                    required>

            </div>

            <!-- Description -->

            <div class="mb-6">

                <label class="block font-semibold mb-2">

                    Description

                </label>

                <textarea
                    name="description"
                    rows="8"
                    class="w-full border rounded-lg px-4 py-3"
                    placeholder="Describe the issue in detail..."
                    required>{{ old('description', !empty($question)
? "The AI assistant could not find a suitable solution.\n\nUser Question:\n\n{$question}\n\nPlease investigate and provide assistance."
: '') }}</textarea>

            </div>

            <!-- Priority -->

            <div class="mb-8">

                <label class="block font-semibold mb-2">

                    Priority

                </label>

                <select
                    name="priority"
                    class="w-full border rounded-lg px-4 py-3">

                    <option value="low"
                        {{ old('priority') == 'low' ? 'selected' : '' }}>

                        Low

                    </option>

                    <option value="normal"
                        {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>

                        Normal

                    </option>

                    <option value="high"
                        {{ old('priority') == 'high' ? 'selected' : '' }}>

                        High

                    </option>

                    <option value="critical"
                        {{ old('priority') == 'critical' ? 'selected' : '' }}>

                        Critical

                    </option>

                </select>

            </div>

            <div class="flex justify-end gap-4">

                <a href="{{ route('user.tickets.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                    Cancel

                </a>

                <button
                    type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg">

                    Submit Ticket

                </button>

            </div>

        </form>

    </div>

</div>

</x-layouts.user>
