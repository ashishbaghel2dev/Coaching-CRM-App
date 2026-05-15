<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;

class InvoiceHistoryController
{
    public function index()
    {
        $invoices = Invoice::with(['student', 'items'])
                    ->orderBy('id', 'desc')
                    ->get();

        return view('admin.invoices.history', compact('invoices'));
    }
}
