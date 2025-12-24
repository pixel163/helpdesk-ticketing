<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ITTicketController extends Controller
{
    /**
     * List semua tiket untuk IT Support
     */
    public function index(Request $request)
    {
        $query = Ticket::query();

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter kategori
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter tanggal dari
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filter tanggal sampai
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $tickets = $query
            ->latest()
            ->paginate(10)
            ->withQueryString(); // PENTING

        $categories = TicketCategory::all();

        return view('it.tickets.index', compact('tickets', 'categories'));
    }

    /**
     * Lihat detail tiket
     */
    public function show($id)
    {
        $ticket = Ticket::with(['category', 'histories'])->findOrFail($id);
        return view('it.tickets.show', compact('ticket'));
    }

    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        $statusFrom = $ticket->status;
        $statusTo   = $request->status;

        if ($statusFrom === $statusTo) {
            return redirect()->back()->withErrors([
                'status' => 'Status harus diubah sebelum disimpan.'
            ]);
        }

        // Validasi dasar
        $rules = [
            'status' => 'required|string',
            'note' => 'nullable|string',
            'attachment' => 'nullable|file|max:10240',
        ];

        // Wajib note hanya saat On Progress -> Resolved
        if ($statusFrom === 'On Progress' && $statusTo === 'Resolved') {
            $rules['note'] = 'required|string|min:5';
        }

        $request->validate($rules);

        // Validasi alur status
        $validTransitions = match ($statusFrom) {
            'Open'        => ['On Progress'],
            'On Progress' => ['Resolved'],
            'Resolved'    => ['Closed'],
            default       => [],
        };

        if (!in_array($statusTo, $validTransitions)) {
            return redirect()->back()->withErrors([
                'status' => 'Invalid status transition.'
            ]);
        }

        // Update status tiket
        $ticket->update([
            'status' => $statusTo
        ]);

        // Simpan attachment jika ada
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')
                ->store('ticket_attachments', 'public');
        }

        // Simpan history (SELALU)
        TicketHistory::create([
            'ticket_id'  => $ticket->id,
            'status_from'=> $statusFrom,
            'status_to'  => $statusTo,
            'note'       => $request->note,
            'attachment' => $attachmentPath,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('it.tickets.index')
            ->with('success', 'Ticket updated successfully.');
    }
}
