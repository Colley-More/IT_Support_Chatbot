<x-layouts.user>

    <!-- Page Header -->

    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">

        <h1 class="text-3xl font-bold text-blue-900">

            Frequently Asked Question

        </h1>

        <p class="text-gray-600 mt-2">

            Read the complete solution for this frequently asked question.

        </p>

    </div>

    <!-- FAQ Card -->

    <div class="bg-white rounded-xl shadow-lg">

        <div class="bg-blue-900 text-white px-6 py-4 rounded-t-xl">

            <h2 class="text-xl font-bold">

                {{ $faq->question }}

            </h2>

        </div>

        <div class="p-8">

            <!-- Category -->

            <div class="mb-6">

                <h3 class="text-lg font-bold text-blue-900 mb-2">

                    Category

                </h3>

                <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full">

                    {{ $faq->category->name }}

                </span>

            </div>

            <!-- Answer -->

            <div class="mb-8">

                <h3 class="text-lg font-bold text-blue-900 mb-3">

                    Answer

                </h3>

                <div class="bg-gray-50 border rounded-lg p-6 leading-8 text-gray-700">

                    {!! nl2br(e($faq->answer)) !!}

                </div>

            </div>

            <!-- Views -->

            <div class="mb-8">

                <h3 class="text-lg font-bold text-blue-900 mb-2">

                    Total Views

                </h3>

                <p class="text-2xl font-bold text-red-600">

                    {{ $faq->views }}

                </p>

            </div>

            <!-- Buttons -->

            <div class="flex justify-end">

                <a href="{{ route('user.faqs.index') }}"
                   class="bg-blue-900 hover:bg-blue-800 text-white px-8 py-3 rounded-lg">

                    <i class="fas fa-arrow-left mr-2"></i>

                    Back to FAQs

                </a>

            </div>

        </div>

    </div>

</x-layouts.user>
