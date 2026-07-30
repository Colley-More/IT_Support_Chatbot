<x-layouts.agent>

<div class="mb-8">

    <div class="flex justify-between items-center">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">

                My Assigned Tickets

            </h1>

            <p class="text-gray-600">

                View and manage tickets assigned to you.

            </p>

        </div>

    </div>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-400 text-green-700 rounded-lg p-4 mb-6">

    {{ session('success') }}

</div>

@endif

<div class="bg-white rounded-xl shadow-lg overflow-hidden">

    <table class="min-w-full">

        <thead class="bg-blue-900 text-white">

            <tr>

                <th class="px-6 py-4 text-left">

                    #

                </th>

                <th class="px-6 py-4 text-left">

                    User

                </th>

                <th class="px-6 py-4 text-left">

                    Category

                </th>

                <th class="px-6 py-4 text-left">

                    Title

                </th>

                <th class="px-6 py-4 text-center">

                    Priority

                </th>

                <th class="px-6 py-4 text-center">

                    Status

                </th>

                <th class="px-6 py-4 text-center">

                    Created

                </th>

                <th class="px-6 py-4 text-center">

                    Action

                </th>

            </tr>

        </thead>

        <tbody>

        @forelse($tickets as $ticket)

        <tr class="border-b hover:bg-gray-50">

            <td class="px-6 py-4">

                #{{ $ticket->id }}

            </td>

            <td class="px-6 py-4">

                {{ $ticket->user->name }}

            </td>

            <td class="px-6 py-4">

                {{ $ticket->category->name }}

            </td>

            <td class="px-6 py-4 font-semibold">

                {{ $ticket->title }}

            </td>

            <td class="px-6 py-4 text-center">

                @switch($ticket->priority)

                    @case('critical')
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
                            Critical
                        </span>
                        @break

                    @case('high')
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                            High
                        </span>
                        @break

                    @case('normal')
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                            Normal
                        </span>
                        @break

                    @default
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full">
                            Low
                        </span>

                @endswitch

            </td>

            <td class="px-6 py-4 text-center">

                @switch($ticket->status)

                    @case('open')
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
                            Open
                        </span>
                        @break

                    @case('in_progress')
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                            In Progress
                        </span>
                        @break

                    @case('resolved')
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                            Resolved
                        </span>
                        @break

                    @default
                        <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full">
                            Closed
                        </span>

                @endswitch

            </td>

            <td class="px-6 py-4 text-center">

                {{ $ticket->created_at->format('d M Y') }}

            </td>

            <td class="px-6 py-4 text-center">

                <a href="{{ route('agent.tickets.show',$ticket) }}"
                   class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2 rounded-lg">

                    View

                </a>

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="8" class="text-center py-10 text-gray-500">

                No tickets assigned to you.

            </td>

        </tr>

        @endforelse

        </tbody>

    </table>

</div>

<div class="mt-6">

    {{ $tickets->links() }}

</div>

</x-layouts.agent>
