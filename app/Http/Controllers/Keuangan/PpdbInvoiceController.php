<?php

namespace App\Http\Controllers\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PpdbInvoiceController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Invoice::with('ppdbRegistration:id,full_name,registration_number,parent_name,parent_phone')
            ->withSum('payments as paid_sum', 'amount')
            ->whereNotNull('ppdb_registration_id');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->whereHas('ppdbRegistration', fn($qb) =>
                $qb->where('full_name', 'like', "%{$q}%")
                   ->orWhere('registration_number', 'like', "%{$q}%")
                   ->orWhere('parent_phone', 'like', "%{$q}%")
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $invoices = $query->orderBy('due_date')->paginate(20)->withQueryString();

        $invoices->through(function (Invoice $invoice) {
            $paid = (int) $invoice->paid_sum;
            return $invoice->toArray() + [
                'total_paid' => $paid,
                'remaining_amount' => $invoice->amount - $paid,
            ];
        });

        return Inertia::render('Keuangan/PpdbInvoice/Index', [
            'invoices' => $invoices,
            'filters'  => $request->only('search', 'status'),
        ]);
    }

    public function history(Request $request, Invoice $invoice): Response
    {
        abort_if($invoice->ppdb_registration_id === null, 404);
        $invoice->load([
            'ppdbRegistration:id,full_name,registration_number',
            'payments' => fn ($payments) => $payments->select('id', 'invoice_id', 'amount', 'paid_at', 'note')
                ->orderByDesc('paid_at')->orderByDesc('id'),
        ]);

        return Inertia::render('Keuangan/PpdbInvoice/History', [
            'invoice' => $invoice->only('id', 'amount', 'status'),
            'registration' => $invoice->ppdbRegistration,
            'payments' => $invoice->payments,
            'listUrl' => route('keuangan.ppdb-invoices.index', $request->only('search', 'status', 'page')),
        ]);
    }
}
