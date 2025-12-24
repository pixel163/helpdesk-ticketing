<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                My Tickets
            </h2>

            <a href="{{ route('employee.tickets.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                + Create Ticket
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Ticket No</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Category</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Title</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Status</th>
                            <th class="px-6 py-3 text-left text-sm font-medium text-gray-600">Created At</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($tickets as $ticket)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-800">
                                    {{ $ticket->ticket_no }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-800">
                                    {{ $ticket->category->name_categories ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-800">
                                    {{ $ticket->title }}
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 rounded text-sm font-semibold
                                        @if ($ticket->status === 'Open') bg-red-100 text-red-700
                                        @elseif ($ticket->status === 'On Progress') bg-yellow-100 text-yellow-700
                                        @elseif ($ticket->status === 'Resolved') bg-green-100 text-green-700
                                        @else bg-gray-200 text-gray-700
                                        @endif">
                                        {{ $ticket->status }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $ticket->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                                    You have not created any tickets yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
