<x-layouts.user>

<div class="max-w-5xl mx-auto">

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <!-- Header -->
        <div class="bg-blue-900 text-white px-6 py-5">

            <p class="text-blue-200 mt-1">

                Ask any IT support question and receive intelligent assistance.

            </p>

        </div>

        <!-- Validation Errors -->
        @if ($errors->any())

            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3">

                @foreach($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        @endif

        <!-- Success Message -->
        @if(session('success'))

            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3">

                {{ session('success') }}

            </div>

        @endif

        <!-- Chat Messages -->
        <div
            id="messages"
            class="h-[500px] overflow-y-auto bg-gray-50 p-6 space-y-4">

            @if($conversation && $conversation->messages->count())

                @foreach($conversation->messages as $message)

                    <div class="{{ $message->sender == 'user' ? 'text-right' : 'text-left' }}">

                        <div class="inline-block max-w-2xl px-5 py-3 rounded-xl shadow-sm

                        {{ $message->sender == 'user'
                            ? 'bg-blue-900 text-white'
                            : 'bg-white border border-gray-300 text-gray-800' }}">

                            {!! nl2br(e($message->message)) !!}

                        </div>

                    </div>

                @endforeach

            @else

                <div class="flex flex-col items-center justify-center h-full text-center">

                    <i class="fas fa-robot text-6xl text-blue-900 mb-6"></i>

                    <h2 class="text-3xl font-bold text-blue-900">

                        Welcome to AIMSOFT AI Assistant

                    </h2>

                    <p class="mt-4 text-gray-600 max-w-xl">

                        Ask any IT support question.

                        <br><br>

                        The assistant will:

                        <br><br>

                        ✅ Search Frequently Asked Questions

                        <br>

                        ✅ Search the Knowledge Base

                        <br>

                        ✅ Generate an AI response

                        <br>

                        ✅ Recommend creating a Support Ticket when necessary

                    </p>

                </div>

            @endif

        </div>

        <!-- AI Ticket Escalation -->

        @if(session('ticket_question'))

            <div class="border-t bg-yellow-50 p-6">

                <div class="border-l-4 border-yellow-500 bg-white rounded-lg p-5 shadow">

                    <h3 class="text-xl font-bold text-yellow-700">

                        AI Assistant Recommendation

                    </h3>

                    <p class="mt-3 text-gray-700">

                        {{ session('ticket_message') }}

                    </p>

                    <p class="mt-3 text-gray-600">

                        If your issue still isn't resolved, you can create a support ticket so that an IT Support Agent can assist you.

                    </p>

                    <div class="mt-5">

                        <a href="{{ route('user.tickets.create', ['question' => session('ticket_question')]) }}"
                           class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg shadow">

                            <i class="fas fa-ticket-alt mr-2"></i>

                            Create Support Ticket

                        </a>

                    </div>

                </div>

            </div>

        @endif

        <!-- Chat Input -->

        <div class="border-t bg-white p-5">

            <form
                method="POST"
                action="{{ route('user.chatbot.send') }}">

                @csrf

                <div class="flex gap-3">

                    <input
                        type="text"
                        name="message"
                        value="{{ old('message') }}"
                        placeholder="Type your IT question here..."
                        autocomplete="off"
                        class="flex-1 rounded-lg border-gray-300 focus:ring-blue-900 focus:border-blue-900"
                        required>

                    <button
                        type="submit"
                        class="bg-blue-900 hover:bg-blue-800 text-white px-6 rounded-lg transition">

                        <i class="fas fa-paper-plane mr-2"></i>

                        Send

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

window.onload = function () {

    const messages = document.getElementById('messages');

    if (messages) {

        messages.scrollTop = messages.scrollHeight;

    }

};

</script>

</x-layouts.user>

