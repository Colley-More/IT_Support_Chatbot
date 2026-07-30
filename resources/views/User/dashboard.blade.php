<x-layouts.user>

    <!-- Welcome Card -->

    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">

        <h1 class="text-3xl font-bold text-blue-900">
            Welcome, {{ $user->name }}
        </h1>

        <p class="text-gray-600 mt-2">
            Welcome to the AIMSOFT IT Support Chatbot. Browse the Knowledge Base for solutions or use the support services available.
        </p>

    </div>

  

   
    <!-- Quick Actions -->

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        <!-- Knowledge Base -->

        <a href="{{ route('user.knowledge-base.index') }}"
           class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-4 text-center">

            <h3 class="font-bold text-lg">
                Knowledge Base
            </h3>

            <p class="mt-2">
                Browse Articles
            </p>

        </a>

       

        <!-- FAQ -->

        <a href="{{ route('user.faqs.index') }}"
           class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-4 text-center">

            <h3 class="font-bold text-lg">
                FAQ Module
            </h3>

            <p class="mt-2">
                Browse FAQs
            </p>

        </a>

        <!-- AI Chatbot -->

        <a href="{{ route('user.chatbot.index') }}"
          class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-4 text-center">

          <h3 class="font-bold text-lg">


              AI Chatbot

         </h3>

         <p class="mt-2">

            Ask the AI Assistant

          </p>

        </a>

        <!-- Tickets -->
        <a href="{{ route('user.tickets.index') }}"
   class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-6 text-center">

    <h3 class="text-xl font-bold">

        My Tickets

    </h3>

    <p class="mt-2">

        Submit and track your support requests.

    </p>

</a>

    </div>

    <!-- Latest Articles -->

    <div class="bg-white rounded-xl shadow-lg mb-8">

        <div class="p-6 border-b">

            <h2 class="text-2xl font-bold text-blue-900">
                Latest Knowledge Base Articles
            </h2>

        </div>

        <table class="min-w-full">

            <thead class="bg-blue-900 text-white">

                <tr>

                    <th class="p-4 text-left">Title</th>

                    <th class="p-4 text-left">Category</th>

                    <th class="p-4 text-left">Views</th>

                    <th class="p-4 text-left">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($latestArticles as $article)

                    <tr class="border-b hover:bg-gray-50">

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

                            <a href="{{ route('user.knowledge-base.show', $article) }}"
                               class="text-blue-900 font-semibold hover:underline">

                                Read

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center py-8 text-gray-500">

                            No published articles available.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>




</x-layouts.user>
