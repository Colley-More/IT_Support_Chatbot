<x-layouts.admin>

<div class="mb-8 flex justify-between items-center">

    <div>

        <h1 class="text-3xl font-bold text-blue-900">

            Ticket #{{ $ticket->id }}

        </h1>

        <p class="text-gray-600">

            Manage support request.

        </p>

    </div>

    <a href="{{ route('admin.tickets.index') }}"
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

    <!-- LEFT SIDE -->

    <div class="lg:col-span-2">

        <div class="bg-white rounded-xl shadow-lg">

            <div class="bg-blue-900 text-white px-6 py-4 rounded-t-xl">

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

                            Submitted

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

    <!-- RIGHT SIDE -->

    <div>

        <div class="bg-white rounded-xl shadow-lg">

            <div class="bg-red-600 text-white px-6 py-4 rounded-t-xl">

                <h3 class="font-bold">

                    Ticket Management

                </h3>

            </div>

            <div class="p-6">

                <!-- Assign Agent -->

                <form method="POST"
                      action="{{ route('admin.tickets.assign',$ticket) }}">

                    @csrf

                    <label class="block font-semibold mb-2">

                        Assign Agent

                    </label>

                    <select
                        name="agent_id"
                        class="w-full border rounded-lg px-4 py-3 mb-4">

                        <option value="">

                            Select Support Agent

                        </option>

                        @foreach($agents as $agent)

                        <option
                            value="{{ $agent->id }}"
                            {{ $ticket->agent_id==$agent->id ? 'selected' : '' }}>

                            {{ $agent->name }}

                        </option>

                        @endforeach

                    </select>

                    <button
                        class="w-full bg-blue-900 hover:bg-blue-800 text-white py-3 rounded-lg">

                        Assign Agent

                    </button>

                </form>

                <hr class="my-8">

                <!-- Update Ticket -->

                <form method="POST"
                      action="{{ route('admin.tickets.update',$ticket) }}">

                    @csrf

                    @method('PUT')

                    <label class="block font-semibold mb-2">

                        Status

                    </label>

                    <select
                        name="status"
                        class="w-full border rounded-lg px-4 py-3 mb-5">

                        <option value="open"
                            {{ $ticket->status=='open' ? 'selected' : '' }}>

                            Open

                        </option>

                        <option value="in_progress"
                            {{ $ticket->status=='in_progress' ? 'selected' : '' }}>

                            In Progress

                        </option>

                        <option value="resolved"
                            {{ $ticket->status=='resolved' ? 'selected' : '' }}>

                            Resolved

                        </option>

                        <option value="closed"
                            {{ $ticket->status=='closed' ? 'selected' : '' }}>

                            Closed

                        </option>

                    </select>

                    <label class="block font-semibold mb-2">

                        Priority

                    </label>

                    <select
                        name="priority"
                        class="w-full border rounded-lg px-4 py-3 mb-6">

                        <option value="low"
                            {{ $ticket->priority=='low' ? 'selected' : '' }}>

                            Low

                        </option>

                        <option value="normal"
                            {{ $ticket->priority=='normal' ? 'selected' : '' }}>

                            Normal

                        </option>

                        <option value="high"
                            {{ $ticket->priority=='high' ? 'selected' : '' }}>

                            High

                        </option>

                        <option value="critical"
                            {{ $ticket->priority=='critical' ? 'selected' : '' }}>

                            Critical

                        </option>

                    </select>

                    <button
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg">

                        Update Ticket

                    </button>

                </form>

                <hr class="my-8">

                <!-- Delete -->

                <form
                    action="{{ route('admin.tickets.destroy',$ticket) }}"
                    method="POST">

                    @csrf

                    @method('DELETE')

                    <button
                        onclick="return confirm('Delete this ticket?')"
                        class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg">

                        Delete Ticket

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</x-layouts.admin>
