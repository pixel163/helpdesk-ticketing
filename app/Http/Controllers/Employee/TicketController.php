<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    /**
     * Dashboard / List ticket milik employee sendiri
     */
    public function index()
    {
        $tickets = Ticket::with('category')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('employee.tickets.index', compact('tickets'));
    }

    /**
     * Form create ticket
     */
    public function create()
    {
        $categories = TicketCategory::all();

        return view('employee.tickets.create', compact('categories'));
    }

    /**
     * Simpan ticket baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:ticket_categories,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'attachment'  => 'nullable|file|max:10240', // maksimal 10 MB
        ]);

        // Simpan ticket baru
        $ticket = Ticket::create([
            'ticket_no'   => $this->generateTicketNumber(),
            'user_id'     => Auth::id(),
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => 'Open', // sesuai enum
        ]);

        // Simpan history awal
        $dataHistory = [
            'status_from' => null,
            'status_to'   => 'Open',
            'note'        => 'Ticket created by employee',
            'created_by'  => Auth::id(),
        ];

        if ($request->hasFile('attachment')) {
            $dataHistory['attachment'] = $request->file('attachment')->store('tickets'); 
        }

        $ticket->histories()->create($dataHistory);

        return redirect()
            ->route('employee.tickets.index')
            ->with('success', 'Ticket berhasil dibuat');
    }

    /**
     * Generate Ticket Number unik
     * Contoh: TCK-20251224-AB12
     */
    private function generateTicketNumber(): string
    {
        return 'TCK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
    }
}
