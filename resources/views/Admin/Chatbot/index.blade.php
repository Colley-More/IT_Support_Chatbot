<x-layouts.admin>

<div class="max-w-5xl mx-auto">

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <!-- Header -->
        <div class="bg-blue-900 text-white px-6 py-4">

        <p class="text-sm text-blue-200">
                Ask any IT support question.
            </p>

        </div>

        <!-- Messages -->
        <div
            id="messages"
            class="h-[500px] overflow-y-auto p-6 bg-gray-50 space-y-4">

            @if($conversation && $conversation->messages->count())

                @foreach($conversation->messages as $message)

                    <div class="{{ $message->sender === 'user' ? 'text-right' : 'text-left' }}">

                        <div
                            class="inline-block max-w-xl px-4 py-3 rounded-xl
                            {{ $message->sender === 'user'
                                ? 'bg-blue-900 text-white'
                                : 'bg-white border border-gray-300 text-gray-800 shadow-sm' }}">

                            {{ $message->message }}

                        </div>

                    </div>

                @endforeach

            @else

                <div class="text-center text-gray-500 mt-16">

                    <i class="fas fa-robot text-5xl text-blue-900 mb-4"></i>

                    <h3 class="text-xl font-semibold">

                        Welcome to AIMSOFT AI Assistant

                    </h3>

                    <p class="mt-2">

                        Start a conversation by typing your question below.

                    </p>

                </div>

            @endif

        </div>

        <!-- Chat Input -->
        <div class="border-t bg-white p-4">

            <form method="POST"
      action="{{ route('admin.chatbot.send') }}">
            

              @csrf

                <div class="flex gap-4">

                    <input
                        type="text"
                        name="message"
                        class="flex-1 rounded-lg border-gray-300 focus:border-blue-900 focus:ring focus:ring-blue-200"
                        placeholder="Ask me anything..."
                        required
                        autocomplete="off">

                    <button
                        type="submit"
                        class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-2 rounded-lg transition">

                        <i class="fas fa-paper-plane mr-2"></i>

                        Send

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</x-layouts.admin>
