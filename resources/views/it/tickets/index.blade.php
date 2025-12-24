<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                {{ __('Ticketing Management') }}
            </h2>
            <div class="flex items-center bg-blue-50 px-4 py-2 rounded-lg border border-blue-100">
                <span class="text-xs font-bold text-blue-500 uppercase tracking-wider mr-2">Total Tickets:</span>
                <span class="text-lg font-black text-blue-700">{{ $tickets->count() }}</span>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3">
                    {{ $errors->first() }}
                </div>
            @endif
            
            <div class="bg-white shadow-sm border border-gray-100 rounded-xl p-8 mb-12">
                <div class="mb-6">
                    <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest">Filter Data</h3>
                </div>

                <form action="{{ route('it.tickets.index') }}" method="GET" class="flex flex-wrap items-end gap-6">
                    
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-3 ml-1">Status</label>
                        <select name="status" class="w-full border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2.5 text-sm">
                            <option value="">All Status</option>
                            @foreach(['Open', 'On Progress', 'Resolved', 'Closed'] as $status)
                                <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-3 ml-1">Category</label>
                        <select name="category_id" class="w-full border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2.5 text-sm">
                            <option value="">All Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name_categories }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex-1 min-w-[180px]">
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-3 ml-1">From Date</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2.5 text-sm">
                    </div>

                    <div class="flex-1 min-w-[180px]">
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-3 ml-1">To Date</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2.5 text-sm">
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="px-7 py-2.5 bg-blue-600 text-white text-sm font-bold rounded-xl hover:bg-blue-700 shadow-md shadow-blue-100 transition duration-200">
                            Apply
                        </button>
                        <a href="{{ route('it.tickets.index') }}" class="px-7 py-2.5 bg-white border border-gray-200 text-gray-500 text-sm font-bold rounded-xl hover:bg-gray-50 transition duration-200">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
                <div class="p-6 border-b border-gray-50">
                    <h3 class="font-bold text-gray-700">Ticket List Details</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Ticket No</th>
                                <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Category</th>
                                <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Description</th>
                                <th class="px-8 py-5 text-center text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                                <th class="px-8 py-5 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Date</th>
                                <th class="px-8 py-5 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($tickets as $ticket)
                                <tr class="hover:bg-blue-50/20 transition duration-150">
                                    <td class="px-8 py-6">
                                        <span class="text-sm font-bold text-blue-600 block">{{ $ticket->ticket_no }}</span>
                                        <span class="text-[11px] font-medium text-gray-400 uppercase tracking-tighter">{{ $ticket->category->name_categories ?? '-' }}</span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <span class="text-sm font-semibold text-gray-700">
                                            {{ $ticket->category->name_categories ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <p class="text-sm font-medium text-gray-700">{{ Str::limit($ticket->description, 50) }}</p>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        @php
                                            $styles = [
                                                'Open' => 'bg-red-50 text-red-600 border-red-100',
                                                'On Progress' => 'bg-amber-50 text-amber-600 border-amber-100',
                                                'Resolved' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                                'Closed' => 'bg-gray-100 text-gray-500 border-gray-200',
                                            ];
                                            $badge = $styles[$ticket->status] ?? 'bg-gray-50 text-gray-400';
                                        @endphp
                                        <span class="px-4 py-1.5 text-[11px] font-extrabold rounded-full border shadow-sm {{ $badge }}">
                                            {{ strtoupper($ticket->status) }}
                                        </span>
                                    </td>
                                    {{-- <td class="px-8 py-6">
                                        <span class="text-sm text-gray-600 font-medium">{{ $ticket->created_at ?? '-' }}</span>
                                    </td> --}}
                                    <td class="px-8 py-6">
                                        <span class="text-sm font-semibold text-gray-700">
                                            {{ $ticket->created_at->format('d M Y') }}
                                        </span>
                                        <span class="block text-[11px] text-gray-400">
                                            {{ $ticket->created_at->format('H:i') }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <a href="{{ route('it.tickets.show', $ticket->id) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-bold text-sm transition">
                                            View Details
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-16 text-center">
                                        <div class="text-gray-300 mb-2">
                                            <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        <p class="text-gray-400 font-medium">No tickets match your filter criteria.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>