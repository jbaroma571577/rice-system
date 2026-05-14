<?php

namespace App\Http\Controllers;

use App\Models\RiceStock;
use Illuminate\Http\Request;

class RiceStockController extends Controller
{
    public function index()
    {
        $riceStocks = RiceStock::all();
        return view('rice.index', compact('riceStocks'));
    }

    public function create()
    {
        return view('rice.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'rice_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
        ]);

        RiceStock::create($request->all());
        return redirect()->route('rice_stock.index')->with('success', 'Rice stock created successfully.');
    }

    public function show(RiceStock $riceStock)
    {
        return view('rice.show', compact('riceStock'));
    }

    public function edit(RiceStock $riceStock)
    {
        return view('rice.edit', compact('riceStock'));
    }

    public function update(Request $request, RiceStock $riceStock)
    {
        $request->validate([
            'rice_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
        ]);

        $riceStock->update($request->all());
        return redirect()->route('rice_stock.index')->with('success', 'Rice stock updated successfully.');
    }

    public function destroy(RiceStock $riceStock)
    {
        $riceStock->delete();
        return redirect()->route('rice_stock.index')->with('success', 'Rice stock deleted successfully.');
    }

    public function exportPdf()
    {
        $riceStocks = RiceStock::all();
        
        // Create HTML table
        $html = '<h2>Rice Stock Report</h2>';
        $html .= '<table border="1" cellpadding="10">';
        $html .= '<thead><tr>';
        $html .= '<th>#</th>';
        $html .= '<th>Rice Name</th>';
        $html .= '<th>Quantity</th>';
        $html .= '<th>Price (₱)</th>';
        $html .= '<th>Supplier</th>';
        $html .= '</tr></thead>';
        $html .= '<tbody>';
        
        foreach ($riceStocks as $index => $rice) {
            $html .= '<tr>';
            $html .= '<td>' . ($index + 1) . '</td>';
            $html .= '<td>' . $rice->rice_name . '</td>';
            $html .= '<td>' . $rice->quantity . '</td>';
            $html .= '<td>₱' . number_format($rice->price, 2) . '</td>';
            $html .= '<td>' . ($rice->supplier ?? 'N/A') . '</td>';
            $html .= '</tr>';
        }
        
        $html .= '</tbody></table>';
        
        // Try using DomPDF if available, otherwise use basic approach
        if (class_exists('Barryvdh\DomPDF\Facade\Pdf')) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
            return $pdf->download('rice-stock-report.pdf');
        } else {
            // Fallback: Create a simple text/html file
            return response($html, 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="rice-stock-report.pdf"');
        }
    }

    public function exportCsv()
    {
        $riceStocks = RiceStock::all();
        
        $filename = 'rice-stock-report-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function () use ($riceStocks) {
            $file = fopen('php://output', 'w');
            
            // Add header row
            fputcsv($file, ['#', 'Rice Name', 'Quantity', 'Price (₱)', 'Supplier']);
            
            // Add data rows
            foreach ($riceStocks as $index => $rice) {
                fputcsv($file, [
                    $index + 1,
                    $rice->rice_name,
                    $rice->quantity,
                    $rice->price,
                    $rice->supplier ?? 'N/A',
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
