<x-layouts.agent>

<div class="mb-8 flex justify-between items-center">

    <div>

        <h1 class="text-3xl font-bold text-blue-900">

            Ticket #{{ $ticket->id }}

        </h1>

        <p class="text-gray-600">

            Assigned Support Ticket

        </p>

    </div>

    <a href="{{ route('agent.tickets.index') }}"
       class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-lg">

        Back

    </a>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-400 text-green-700 rounded-lg p-4 mb-6">

    {{ session('success') }}

</div>

@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <div class="lg:col-span-2">

        <div class="bg-white rounded-xl shadow-lg">

            <div class="bg-blue-900 text-white rounded-t-xl px-6 py-4">

                <h2 class="text-xl font-bold">

                    {{ $ticket->title }}

                </h2>

            </div>

            <div class="p-8">

                <div class="grid md:grid-cols-2 gap-6">

                    <div>

                        <h4 class="font-semibold">

                            Submitted By

                        </h4>

                        <p>

                            {{ $ticket->user->name }}

                        </p>

                    </div>

                    <div>

                        <h4 class="font-semibold">

                            Email

                        </h4>

                        <p>

                            {{ $ticket->user->email }}

                        </p>

                    </div>

                    <div>

                        <h4 class="font-semibold">

                            Category

                        </h4>

                        <p>

                            {{ $ticket->category->name }}

                        </p>

                    </div>

                    <div>

                        <h4 class="font-semibold">

                            Created

                        </h4>

                        <p>

                            {{ $ticket->created_at->format('d M Y H:i') }}

                        </p>

                    </div>

                </div>

                <hr class="my-8">

                <h4 class="font-semibold mb-3">

                    Issue Description

                </h4>

                <div class="bg-gray-50 border rounded-lg p-5">

                    {{ $ticket->description }}

                </div>

            </div>

        </div>

    </div>

    <div>

        <div class="bg-white rounded-xl shadow-lg">

            <div class="bg-green-600 text-white rounded-t-xl px-6 py-4">

                <h3 class="font-bold">

                    Update Ticket

                </h3>

            </div>

            <div class="p-6">

                <form method="POST"
                      action="{{ route('agent.tickets.update',$ticket) }}">

                    @csrf

                    @method('PUT')

                    <label class="block font-semibold mb-2">

                        Status

                    </label>

                    <select
                        name="status"
                        class="w-full border rounded-lg px-4 py-3 mb-6">

                        <option value="in_progress"
                            {{ $ticket->status=='in_progress' ? 'selected' : '' }}>

                            In Progress

                        </option>

                        <option value="resolved"
                            {{ $ticket->status=='resolved' ? 'selected' : '' }}>

                            Resolved

                        </option>

                    </select>

                    <button
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg">

                        Update Status

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</x-layouts.agent>
