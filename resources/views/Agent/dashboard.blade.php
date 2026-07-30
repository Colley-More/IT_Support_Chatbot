<x-layouts.agent>

    <!-- Welcome -->

    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">

        <h1 class="text-3xl font-bold text-blue-900">

            Welcome, {{ $user->name }}

        </h1>

        <p class="text-black-600 mt-2">

            Access the Knowledge Base to assist users and resolve IT support issues efficiently.

        </p>

    </div>


    

    <!-- Quick Actions -->

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

        <a href="{{ route('agent.knowledge-base.index') }}"
           class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl p-6 text-center shadow">

            <h3 class="font-bold text-lg">

                Knowledge Base

            </h3>

            <p class="mt-2">

                Browse Articles

            </p>

        </a>

        

        <a href="{{ route('agent.faqs.index') }}"
           class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl p-6 text-center shadow transition">

            <h3 class="font-bold text-lg">

                FAQ Module

            </h3>

            <p class="mt-2">

                Browse FAQs

            </p>

        </a>

        <a href="{{ route('agent.chatbot.index') }}"
             class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-6 text-center">

    

    <h3 class="font-bold text-lg">

        AI Chatbot

      </h3>

    <p class="mt-2">

        Ask the AI Assistant

    </p>

     </a>

     
     <a href="{{ route('agent.tickets.index') }}"
   class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-6 text-center">

    <h3 class="text-xl font-bold">

        Assigned Tickets

    </h3>

    <p class="mt-2">

        View and resolve assigned tickets.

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

                    <th class="p-4 text-left">

                        Title

                    </th>

                    <th class="p-4 text-left">

                        Category

                    </th>

                    <th class="p-4 text-left">

                        Status

                    </th>

                    <th class="p-4 text-left">

                        Action

                    </th>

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

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                                {{ ucfirst($article->status) }}

                            </span>

                        </td>

                        <td class="p-4">

                            <a href="{{ route('agent.knowledge-base.show',$article) }}"
                               class="text-blue-900 font-semibold hover:underline">

                                Read

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="text-center py-8 text-gray-500">

                            No published articles found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</x-layouts.agent>
