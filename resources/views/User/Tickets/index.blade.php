<x-layouts.user>

<div class="container mx-auto px-6 py-8">

    <!-- Header -->

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">

                My Support Tickets

            </h1>

            <p class="text-gray-600 mt-1">

                View and track your IT support requests.

            </p>

        </div>

        <a href="{{ route('user.tickets.create') }}"
           class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg shadow">

            + New Ticket

        </a>

    </div>

    <!-- Success Message -->

    @if(session('success'))

        <div class="bg-green-100 border border-green-400 text-green-700 rounded-lg p-4 mb-6">

            {{ session('success') }}

        </div>

    @endif

    

    <!-- Statistics -->

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500">

                Total Tickets

            </p>

            <h2 class="text-3xl font-bold text-blue-900">

                {{ $tickets->total() }}

            </h2>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500">

                Open

            </p>

            <h2 class="text-3xl font-bold text-yellow-600">

                {{ $tickets->where('status','open')->count() }}

            </h2>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500">

                In Progress

            </p>

            <h2 class="text-3xl font-bold text-blue-600">

                {{ $tickets->where('status','in_progress')->count() }}

            </h2>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <p class="text-gray-500">

                Resolved

            </p>

            <h2 class="text-3xl font-bold text-green-600">

                {{ $tickets->where('status','resolved')->count() }}

            </h2>

        </div>

    </div>

    <!-- Ticket Table -->

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <table class="min-w-full">

            <thead class="bg-blue-900 text-white">

                <tr>

                    <th class="px-6 py-4 text-left">

                        Title

                    </th>

                    <th class="px-6 py-4 text-left">

                        Category

                    </th>

                    <th class="px-6 py-4 text-left">

                        Priority

                    </th>

                    <th class="px-6 py-4 text-left">

                        Status

                    </th>

                    <th class="px-6 py-4 text-left">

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

                        <td class="px-6 py-4 font-medium">

                            {{ $ticket->title }}

                        </td>

                        <td class="px-6 py-4">

                            {{ $ticket->category->name ?? 'Uncategorized' }}

                        </td>

                        <td class="px-6 py-4">

                            @switch($ticket->priority)

                                @case('critical')

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

                                        Critical

                                    </span>

                                    @break

                                @case('high')

                                    <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm">

                                        High

                                    </span>

                                    @break

                                @case('normal')

                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                                        Normal

                                    </span>

                                    @break

                                @default

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                        Low

                                    </span>

                            @endswitch

                        </td>

                        <td class="px-6 py-4">

                            @switch($ticket->status)

                                @case('open')

                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">

                                        Open

                                    </span>

                                    @break

                                @case('in_progress')

                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                                        In Progress

                                    </span>

                                    @break

                                @case('resolved')

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

                                        Resolved

                                    </span>

                                    @break

                                @default

                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">

                                        Closed

                                    </span>

                            @endswitch

                        </td>

                        <td class="px-6 py-4">

                            {{ $ticket->created_at->format('d M Y') }}

                        </td>

                        <td class="px-6 py-4 text-center">

                            <a href="{{ route('user.tickets.show',$ticket) }}"
                               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">

                                View

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="text-center py-12">

                            <div class="space-y-4">

                                <p class="text-gray-500 text-lg">

                                    You haven't submitted any support tickets yet.

                                </p>

                                <a href="{{ route('user.tickets.create') }}"
                                   class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg">

                                    Create Your First Ticket

                                </a>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $tickets->links() }}

    </div>

</div>

</x-layouts.user>
