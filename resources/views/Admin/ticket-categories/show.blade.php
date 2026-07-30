<x-layouts.admin>

<div class="max-w-3xl mx-auto py-8">

<div class="bg-white rounded-xl shadow-lg p-8">

<h1 class="text-3xl font-bold text-blue-900 mb-6">

{{ $ticketCategory->name }}

</h1>

<div class="mb-4">

<strong>Description</strong>

<p class="mt-2">

{{ $ticketCategory->description }}

</p>

</div>

<div class="mb-4">

<strong>Status</strong>

@if($ticketCategory->is_active)

<span class="text-green-600">

Active

</span>

@else

<span class="text-red-600">

Inactive

</span>

@endif

</div>

<div class="mt-8">

<a href="{{ route('admin.ticket-categories.edit',$ticketCategory) }}"
class="bg-yellow-500 text-white px-5 py-2 rounded">

Edit

</a>

<a href="{{ route('admin.ticket-categories.index') }}"
class="bg-gray-600 text-white px-5 py-2 rounded">

Back

</a>

</div>

</div>

</div>

</x-layouts.admin>
