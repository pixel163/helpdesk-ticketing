<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center py-1">
            <div class="flex items-center space-x-3">
                <div class="w-1.5 h-7 bg-blue-600 rounded-full"></div>
                <h2 class="font-bold text-xl text-gray-800 leading-tight">
                    Ticket Detail - <span class="text-blue-600">#{{ $ticket->ticket_no }}</span>
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-6 p-3 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 text-sm rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden mb-6">
                <div class="bg-gray-50 px-5 py-3 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="font-bold text-gray-600 uppercase text-[10px] tracking-widest">Main Information</h3>
                    <span class="text-[10px] font-bold text-gray-400 italic">Created at: {{ $ticket->created_at->format('d M Y, H:i') }}</span>
                </div>
                <div class="p-6">
                    <div class="flex flex-wrap items-start justify-between gap-6">
                        <div class="flex-1 min-w-[300px]">
                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Title</p>
                            <h1 class="text-xl font-black text-gray-800">{{ $ticket->title }}</h1>
                        </div>
                        <div class="flex gap-10">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Category</p>
                                <p class="text-sm font-bold text-gray-700">{{ $ticket->category?->name_categories ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Current Status</p>
                                <span class="inline-block px-3 py-0.5 rounded-full text-[10px] font-black uppercase border {{ $ticket->status === 'Open' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-blue-50 text-blue-600 border-blue-100' }}">
                                    {{ $ticket->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 pt-5 border-t border-gray-100">
                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-2">Issue Description</p>
                        <p class="text-sm text-gray-600 bg-gray-50/50 p-4 rounded-lg border border-dashed border-gray-200">
                            {{ $ticket->description }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden mb-6">
                <div class="bg-blue-600 px-5 py-3 border-b border-blue-700">
                    <h3 class="font-bold text-white uppercase text-[10px] tracking-widest">Update Ticket Action</h3>
                </div>
                <div class="p-6">
                    <form action="{{ route('it.tickets.update', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="flex flex-wrap gap-6 items-start">
                            <div class="w-full lg:w-1/3 space-y-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1.5 ml-1">Change Status</label>
                                    <select name="status" id="status" class="w-full border-gray-200 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 py-2 text-sm font-bold transition">
                                        @php
                                            $statusOptions = [$ticket->status];
                                            if ($ticket->status === 'Open') $statusOptions[] = 'On Progress';
                                            elseif ($ticket->status === 'On Progress') $statusOptions[] = 'Resolved';
                                            elseif ($ticket->status === 'Resolved') $statusOptions[] = 'Closed';
                                        @endphp
                                        @foreach ($statusOptions as $status)
                                            <option value="{{ $status }}" {{ $ticket->status === $status ? 'selected' : '' }}>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1.5 ml-1">Attachment</label>
                                    <input type="file" name="attachment" class="w-full text-[11px] text-gray-400 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-[10px] file:font-bold file:bg-gray-200 file:text-gray-700">
                                </div>
                            </div>

                            <div class="flex-1 min-w-[300px]">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1.5 ml-1">
                                    Progress Note
                                    <span id="note-required" class="text-red-500 hidden">*</span>
                                </label>
                                <textarea name="note" id="note" rows="4"
                                    class="w-full border-gray-200 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 text-sm"
                                    placeholder="Add details about the work done...">{{ old('note') }}</textarea>
                            </div>
                            {{-- <div class="flex-1 min-w-[300px]">
                                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1.5 ml-1">Progress Note</label>
                                <textarea name="note" rows="4" class="w-full border-gray-200 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 text-sm" placeholder="Add details about the work done...">{{ old('note') }}</textarea>
                            </div> --}}
                        </div>

                        <div class="flex justify-end mt-4 pt-4 border-t border-gray-50">
                            <button type="submit" class="px-8 py-2.5 bg-blue-600 text-white rounded-lg font-bold text-[11px] uppercase tracking-widest shadow-md hover:bg-blue-700 transition active:scale-95">
                                Update Ticket Status
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
                <div class="bg-gray-800 px-5 py-3 border-b border-gray-900">
                    <h3 class="font-bold text-white uppercase text-[10px] tracking-widest">Update History Log</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider w-1/4">Status Change</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider w-1/2">Note</th>
                                <th class="px-6 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider">User & Time</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse ($ticket->histories as $history)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center text-xs">
                                            <span class="font-bold text-gray-400">{{ $history->status_from ?? 'New' }}</span>
                                            <svg class="w-3 h-3 mx-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7"></path></svg>
                                            <span class="font-black text-blue-600">{{ $history->status_to }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-xs text-gray-600 italic">"{{ $history->note ?? 'No note added' }}"</p>
                                        @if ($history->attachment)
                                            <a href="{{ asset('storage/'.$history->attachment) }}" target="_blank" class="inline-flex items-center mt-1 text-[10px] font-bold text-blue-500 hover:underline">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.414a4 4 0 00-5.656-5.656l-6.415 6.415a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                                Attachment
                                            </a>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-[10px]">
                                            <p class="font-black text-gray-700 uppercase tracking-tighter">{{ $history->creator->name }}</p>
                                            <p class="text-gray-400">{{ $history->created_at->format('d M Y, H:i') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-10 text-center text-gray-400 text-xs italic">No activity history found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

<script>
    const statusSelect = document.getElementById('status');
    const noteRequiredMark = document.getElementById('note-required');

    function handleNoteRequirement() {
        if (statusSelect.value === 'Resolved') {
            noteRequiredMark.classList.remove('hidden');
        } else {
            noteRequiredMark.classList.add('hidden');
        }
    }

    statusSelect.addEventListener('change', handleNoteRequirement);
    handleNoteRequirement();
</script>

</x-app-layout>