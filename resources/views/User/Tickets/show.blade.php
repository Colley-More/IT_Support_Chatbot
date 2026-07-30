<x-layouts.user>

<div class="container mx-auto px-6 py-8">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold text-blue-900">

                Ticket Details

            </h1>

            <p class="text-gray-600">

                View your support request.

            </p>

        </div>

        <a href="{{ route('user.tickets.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg">

            Back

        </a>

    </div>

    <div class="bg-white rounded-xl shadow-lg">

        <div class="bg-blue-900 text-white rounded-t-xl px-6 py-4">

            <h2 class="text-xl font-bold">

                {{ $ticket->title }}

            </h2>

        </div>

        <div class="p-8 space-y-6">

            <!-- Category -->

            <div>

                <h3 class="font-semibold text-gray-700">

                    Category

                </h3>

                <p>

                    {{ $ticket->category->name }}

                </p>

            </div>

            <!-- Priority -->

            <div>

                <h3 class="font-semibold text-gray-700">

                    Priority

                </h3>

                <span class="inline-block px-3 py-1 rounded-full
                @switch($ticket->priority)

                    @case('critical')
                        bg-red-100 text-red-700
                        @break

                    @case('high')
                        bg-yellow-100 text-yellow-700
                        @break

                    @case('normal')
                        bg-blue-100 text-blue-700
                        @break

                    @default
                        bg-gray-100 text-gray-700

                @endswitch">

                    {{ ucfirst($ticket->priority) }}

                </span>

            </div>

            <!-- Status -->

            <div>

                <h3 class="font-semibold text-gray-700">

                    Status

                </h3>

                <span class="inline-block px-3 py-1 rounded-full
                @switch($ticket->status)

                    @case('open')
                        bg-red-100 text-red-700
                        @break

                    @case('in_progress')
                        bg-yellow-100 text-yellow-700
                        @break

                    @case('resolved')
                        bg-green-100 text-green-700
                        @break

                    @default
                        bg-gray-100 text-gray-700

                @endswitch">

                    {{ ucfirst(str_replace('_',' ',$ticket->status)) }}

                </span>

            </div>

            <!-- Assigned Agent -->

            <div>

                <h3 class="font-semibold text-gray-700">

                    Assigned Support Agent

                </h3>

                <p>

                    {{ $ticket->agent?->name ?? 'Not Assigned Yet' }}

                </p>

            </div>

            <!-- Description -->

            <div>

                <h3 class="font-semibold text-gray-700">

                    Issue Description

                </h3>

                <div class="bg-gray-50 rounded-lg p-4 border">

                    {{ $ticket->description }}

                </div>

            </div>

            <!-- Metadata -->

            @if($ticket->metadata)

                <div>

                    <h3 class="font-semibold text-gray-700">

                        Additional Information

                    </h3>

                    <pre class="bg-gray-50 rounded-lg p-4 overflow-auto">

{{ json_encode($ticket->metadata, JSON_PRETTY_PRINT) }}

                    </pre>

                </div>

            @endif

            <!-- Dates -->

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>

                    <h3 class="font-semibold text-gray-700">

                        Submitted

                    </h3>

                    <p>

                        {{ $ticket->created_at->format('d M Y H:i') }}

                    </p>

                </div>

                <div>

                    <h3 class="font-semibold text-gray-700">

                        Last Updated

                    </h3>

                    <p>

                        {{ $ticket->updated_at->format('d M Y H:i') }}

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

</x-layouts.user>
