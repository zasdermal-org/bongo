<?php

namespace Module\Inventory\Controllers;

use App\Http\Controllers\Controller;
use Module\Access\Models\User;
use Module\Inventory\Models\Sample;
use Module\Inventory\Models\SampleInvoice;
use Module\Inventory\Models\Stock;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Module\Report\Models\Transection;

use Carbon\Carbon;

class SampleController extends Controller
{
    public function form()
    {
        $data['breadcrumbs'] = [
            ['title' => 'Dashboard', 'url' => route('dashboard')],
            ['title' => 'Sample', 'url' => null],
            ['title' => 'Form', 'url' => null]
        ];

        $data['users'] = User::where('is_active', 'Active')->get();
        $data['stocks'] = Stock::where('quantity', '>', 0)->get();

        return view('Inventory::sample.form', $data);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'remarks' => 'nullable|string|max:255',
            'document' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'product_list' => 'required|string', // JSON string
        ]);

        $productList = json_decode($data['product_list'], true);

        DB::beginTransaction();

        try {
            $documentPath = null;
            if ($request->hasFile('document')) {
                $documentPath = $request->file('document')->store('sample_documents', 'public');
            }

            $invoice = SampleInvoice::create([
                'user_id' => auth()->id(),
                'request_by_user_id' => $data['user_id'],
                'invoice_number' => $this->generateUniqueInvoiceNumber(),
                'status' => 'Store Out',
                'remarks' => $data['remarks'],
                'document' => $documentPath
            ]);

            foreach ($productList as $product) {
                $record = Sample::create([
                    'product_name' => $product['product_name'],
                    'sku' => $product['sku'],
                    'quantity' => $product['quantity']
                ]);

                $stock_product = Stock::where('sku', $product['sku'])->first();

                if (!$stock_product) {
                    DB::rollBack();
                    return response()->json(['error' => 'Stock product not found.'], 404);
                }

                $previous_stock = $stock_product->quantity;
                $new_quantity = $previous_stock - $product['quantity'];

                if ($new_quantity < 0) {
                    DB::rollBack();
                    return response()->json(['error' => 'Insufficient stock for SKU: ' . $product['sku']], 400);
                }

                $stock_product->update([
                    'quantity' => $new_quantity
                ]);

                Transection::create([
                    'user_id' => auth()->id(),
                    'stock_id' => $stock_product->id,
                    'invoice_number' => $invoice->invoice_number,
                    'sku' => $product['sku'],
                    'pre_stock' => $previous_stock,
                    'tran_quant' => $product['quantity'],
                    'curr_stock' => $new_quantity,
                    'tran_type' => 'Sample',
                    'status' => 'Stock Out'
                ]);

                $invoice->samples()->attach($record->id);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Sample invoice created successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Something went wrong!');
        }
    }

    private function generateUniqueInvoiceNumber(): string
    {
        $invoice_number = $this->invoiceNumber();

        $existing_check = SampleInvoice::where('invoice_number', $invoice_number)->first();

        if ($existing_check) {
            return $this->generateUniqueInvoiceNumber();
        }

        return $invoice_number;
    }

    private function invoiceNumber(): string
    {
        $date = now();
        $year = substr($date->year, -2);
        $month = str_pad($date->month, 2, '0', STR_PAD_LEFT);
        $day = str_pad($date->day, 2, '0', STR_PAD_LEFT);

        return 'S' . $year . $month . $day . mt_rand(100, 999);
    }

    public function invoices(Request $request)
    {
        $data['breadcrumbs'] = [
            ['title' => 'Dashboard', 'url' => route('dashboard')],
            ['title' => 'Sample', 'url' => null],
            ['title' => 'Samples', 'url' => null]
        ];

        $today = Carbon::today();
        $query = SampleInvoice::query();

        // Parse date filters
        $fromDate = $request->filled('from_date') && Carbon::hasFormat($request->from_date, 'Y-m-d')
            ? Carbon::parse($request->from_date)->startOfDay()
            : null;

        $toDate = $request->filled('to_date') && Carbon::hasFormat($request->to_date, 'Y-m-d')
            ? Carbon::parse($request->to_date)->endOfDay()
            : null;

        if ($request->filled('status')) {
            $status = $request->status;
            $query->where('status', $status);
        }

        if ($fromDate && $toDate) {
                $query->whereBetween('created_at', [$fromDate, $toDate]);
        } else {
            $query->whereDate('created_at', $today);
        }

        $data['invoices'] = $query->orderBy('id', 'desc')->get();

        return view('Inventory::sample.invoices', $data);
    }

    public function invoice(int $id)
    {
        $data['breadcrumbs'] = [
            ['title' => 'Dashboard', 'url' => route('dashboard')],
            ['title' => 'Sample', 'url' => null],
            ['title' => 'Invoice', 'url' => null]
        ];

        $data['invoice'] = SampleInvoice::with('user')->findOrFail($id);

        return view('Inventory::sample.invoice', $data);
    }
}
