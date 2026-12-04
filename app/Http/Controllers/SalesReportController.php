<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SalesReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $allInvoices = $this->filteredQuery($filters)
            ->with('items.product')
            ->latest('transaction_date')
            ->latest('id')
            ->get();

        $salesmenOptions = $this->getSalesmenOptions();
        $summary = $this->buildSummary($allInvoices);
        $salesmanRecap = $this->buildSalesmanRecap($allInvoices, $summary['total_omzet']);

        // Paginate manually for detail table while keeping full recap accurate
        $page = max(1, $request->integer('page', 1));
        $perPage = 15;
        $invoices = new \Illuminate\Pagination\LengthAwarePaginator(
            $allInvoices->forPage($page, $perPage)->values(),
            $allInvoices->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('sales_report.index', compact(
            'filters',
            'salesmenOptions',
            'summary',
            'salesmanRecap',
            'invoices'
        ));
    }

    public function exportExcel(Request $request)
    {
        $filters = $this->extractFilters($request);
        $invoices = $this->filteredQuery($filters)
            ->with('items.product')
            ->latest('transaction_date')
            ->latest('id')
            ->get();

        $summary = $this->buildSummary($invoices);
        $salesmanRecap = $this->buildSalesmanRecap($invoices, $summary['total_omzet']);

        $spreadsheet = new Spreadsheet();

        $configurePrintSheet = static function ($ws, int $headerRow): void {
            $ws->getPageSetup()
                ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
                ->setPaperSize(PageSetup::PAPERSIZE_A4)
                ->setFitToWidth(1)
                ->setFitToHeight(0);
            $ws->getPageMargins()
                ->setTop(0.45)
                ->setBottom(0.45)
                ->setLeft(0.35)
                ->setRight(0.35)
                ->setHeader(0.2)
                ->setFooter(0.2);
            $ws->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($headerRow, $headerRow);
            $ws->getHeaderFooter()->setOddFooter('&LPT Auto Prima Sukses — Laporan Penjualan Sales&RHal &P dari &N');
            $ws->freezePane('A'.($headerRow + 1));
            $ws->setShowGridlines(true);
        };

        $filterLabelParts = [];
        $filterLabelParts[] = 'Sales: '.($filters['sales_person'] === '' ? 'Semua Sales' : ($filters['sales_person'] === '__none__' ? 'Direct / Tanpa Sales' : $filters['sales_person']));
        if ($filters['date_from'] !== '' || $filters['date_to'] !== '') {
            $filterLabelParts[] = 'Periode: '.($filters['date_from'] ?: 'Awal').' s/d '.($filters['date_to'] ?: 'Sekarang');
        } else {
            $filterLabelParts[] = 'Periode: Semua Tanggal';
        }
        if ($filters['status'] !== '') {
            $filterLabelParts[] = 'Status: '.$filters['status'];
        }
        $filterSubtitle = implode(' · ', $filterLabelParts).' · Dicetak: '.now()->format('d/m/Y H:i');

        // ===== SHEET 1: REKAP PER SALESMAN =====
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Rekap Per Salesman');
        $sheet1->mergeCells('A1:I1');
        $sheet1->setCellValue('A1', 'PT AUTO PRIMA SUKSES — REKAPITULASI PENJUALAN PER SALESMAN');
        $sheet1->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet1->getRowDimension(1)->setRowHeight(28);

        $sheet1->mergeCells('A2:I2');
        $sheet1->setCellValue('A2', $filterSubtitle);
        $sheet1->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 9.5, 'color' => ['rgb' => '334155']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet1->getRowDimension(2)->setRowHeight(20);

        $s1Headers = [
            'No', 'Nama Salesman', 'Jumlah Faktur', 'Total Qty (pcs)',
            'Total Omzet (Rp)', 'Terbayar / Lunas (Rp)', 'Piutang / Belum Lunas (Rp)',
            'Estimasi Laba (Rp)', 'Kontribusi (%)',
        ];
        foreach ($s1Headers as $idx => $label) {
            $col = Coordinate::stringFromColumnIndex($idx + 1);
            $sheet1->setCellValue("{$col}4", $label);
        }
        $sheet1->getStyle('A4:I4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
        $sheet1->getRowDimension(4)->setRowHeight(26);

        $r1 = 5;
        $totalOmzetVal = max(0, (float) $summary['total_omzet']);
        foreach ($salesmanRecap as $i => $row) {
            $sheet1->setCellValue("A{$r1}", $i + 1);
            $sheet1->setCellValue("B{$r1}", $row['sales_person']);
            $sheet1->setCellValue("C{$r1}", $row['invoice_count']);
            $sheet1->setCellValue("D{$r1}", $row['total_qty']);
            $sheet1->setCellValue("E{$r1}", round($row['total_omzet'], 2));
            $sheet1->setCellValue("F{$r1}", round($row['paid_total'], 2));
            $sheet1->setCellValue("G{$r1}", round($row['unpaid_total'], 2));
            $sheet1->setCellValue("H{$r1}", round($row['estimated_profit'], 2));
            $sheet1->setCellValue("I{$r1}", $totalOmzetVal > 0 ? ($row['total_omzet'] / $totalOmzetVal) : 0);
            if ($i % 2 === 1) {
                $sheet1->getStyle("A{$r1}:I{$r1}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFC');
            }
            $sheet1->getRowDimension($r1)->setRowHeight(21);
            $r1++;
        }

        if ($r1 > 5) {
            $last1 = $r1 - 1;
            $sheet1->getStyle("A5:I{$last1}")->applyFromArray([
                'font' => ['size' => 9.5],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet1->getStyle("A5:A{$last1}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle("C5:D{$last1}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle("C5:H{$last1}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet1->getStyle("I5:I{$last1}")->getNumberFormat()->setFormatCode('0.0%');
            $sheet1->getStyle("H5:H{$last1}")->getFont()->setBold(true)->getColor()->setRGB('047857');

            $sum1 = $last1 + 1;
            $sheet1->mergeCells("A{$sum1}:B{$sum1}");
            $sheet1->setCellValue("A{$sum1}", 'TOTAL KESELURUHAN');
            $sheet1->setCellValue("C{$sum1}", "=SUM(C5:C{$last1})");
            $sheet1->setCellValue("D{$sum1}", "=SUM(D5:D{$last1})");
            $sheet1->setCellValue("E{$sum1}", "=SUM(E5:E{$last1})");
            $sheet1->setCellValue("F{$sum1}", "=SUM(F5:F{$last1})");
            $sheet1->setCellValue("G{$sum1}", "=SUM(G5:G{$last1})");
            $sheet1->setCellValue("H{$sum1}", "=SUM(H5:H{$last1})");
            $sheet1->setCellValue("I{$sum1}", "=SUM(I5:I{$last1})");
            $sheet1->getStyle("A{$sum1}:I{$sum1}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => '0B2D6B']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet1->getStyle("C{$sum1}:D{$sum1}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet1->getStyle("C{$sum1}:H{$sum1}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet1->getStyle("I{$sum1}")->getNumberFormat()->setFormatCode('0.0%');
            $sheet1->getRowDimension($sum1)->setRowHeight(22);
        }

        foreach (['A' => 5, 'B' => 28, 'C' => 14, 'D' => 15, 'E' => 20, 'F' => 21, 'G' => 23, 'H' => 20, 'I' => 14] as $col => $w) {
            $sheet1->getColumnDimension($col)->setWidth($w);
        }
        $configurePrintSheet($sheet1, 4);

        // ===== SHEET 2: DETAIL FAKTUR PENJUALAN =====
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Detail Faktur Penjualan');
        $sheet2->mergeCells('A1:M1');
        $sheet2->setCellValue('A1', 'PT AUTO PRIMA SUKSES — DETAIL FAKTUR PENJUALAN PER SALESMAN');
        $sheet2->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet2->getRowDimension(1)->setRowHeight(28);

        $sheet2->mergeCells('A2:M2');
        $sheet2->setCellValue('A2', $filterSubtitle);
        $sheet2->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 9.5, 'color' => ['rgb' => '334155']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet2->getRowDimension(2)->setRowHeight(20);

        $s2Headers = [
            'No', 'No. Faktur', 'Tanggal', 'Jatuh Tempo', 'Nama Pelanggan', 'Salesman',
            'Metode Bayar', 'Status', 'Subtotal (Rp)', 'Diskon (Rp)', 'Grand Total (Rp)',
            'Estimasi Modal (Rp)', 'Estimasi Laba (Rp)',
        ];
        foreach ($s2Headers as $idx => $label) {
            $col = Coordinate::stringFromColumnIndex($idx + 1);
            $sheet2->setCellValue("{$col}4", $label);
        }
        $sheet2->getStyle('A4:M4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
        $sheet2->getRowDimension(4)->setRowHeight(26);

        $r2 = 5;
        foreach ($invoices as $i => $inv) {
            $txDate = $inv->transaction_date ?? $inv->invoice_date;
            $invGrand = (float) ($inv->grand_total ?: $inv->total);
            $invCost = $this->invoiceEstimatedCost($inv);

            $sheet2->setCellValue("A{$r2}", $i + 1);
            $sheet2->setCellValue("B{$r2}", $inv->invoice_number);
            $sheet2->setCellValue("C{$r2}", optional($txDate)->format('d/m/Y') ?? '-');
            $sheet2->setCellValue("D{$r2}", optional($inv->due_date)->format('d/m/Y') ?? '-');
            $sheet2->setCellValue("E{$r2}", $inv->customer_name);
            $sheet2->setCellValue("F{$r2}", $this->normalizeSalesName($inv->sales_person));
            $sheet2->setCellValue("G{$r2}", $inv->payment_method ?: '-');
            $sheet2->setCellValue("H{$r2}", $inv->is_overdue ? 'Overdue' : ($inv->status ?: 'Belum Lunas'));
            $sheet2->setCellValue("I{$r2}", round((float) $inv->subtotal, 2));
            $sheet2->setCellValue("J{$r2}", round((float) $inv->discount, 2));
            $sheet2->setCellValue("K{$r2}", round($invGrand, 2));
            $sheet2->setCellValue("L{$r2}", round($invCost, 2));
            $sheet2->setCellValue("M{$r2}", "=K{$r2}-L{$r2}");
            if ($i % 2 === 1) {
                $sheet2->getStyle("A{$r2}:M{$r2}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFC');
            }
            $sheet2->getRowDimension($r2)->setRowHeight(20);
            $r2++;
        }

        if ($r2 > 5) {
            $last2 = $r2 - 1;
            $sheet2->getStyle("A5:M{$last2}")->applyFromArray([
                'font' => ['size' => 9.5],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet2->getStyle("A5:A{$last2}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet2->getStyle("C5:D{$last2}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet2->getStyle("H5:H{$last2}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet2->getStyle("I5:M{$last2}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet2->getStyle("M5:M{$last2}")->getFont()->setBold(true)->getColor()->setRGB('047857');

            $sum2 = $last2 + 1;
            $sheet2->mergeCells("A{$sum2}:H{$sum2}");
            $sheet2->setCellValue("A{$sum2}", 'TOTAL FAKTUR PENJUALAN');
            $sheet2->setCellValue("I{$sum2}", "=SUM(I5:I{$last2})");
            $sheet2->setCellValue("J{$sum2}", "=SUM(J5:J{$last2})");
            $sheet2->setCellValue("K{$sum2}", "=SUM(K5:K{$last2})");
            $sheet2->setCellValue("L{$sum2}", "=SUM(L5:L{$last2})");
            $sheet2->setCellValue("M{$sum2}", "=SUM(M5:M{$last2})");
            $sheet2->getStyle("A{$sum2}:M{$sum2}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => '0B2D6B']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet2->getStyle("I{$sum2}:M{$sum2}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet2->getRowDimension($sum2)->setRowHeight(22);
        }

        foreach (['A' => 5, 'B' => 19, 'C' => 12, 'D' => 12, 'E' => 28, 'F' => 20, 'G' => 18, 'H' => 14, 'I' => 16, 'J' => 14, 'K' => 18, 'L' => 18, 'M' => 18] as $col => $w) {
            $sheet2->getColumnDimension($col)->setWidth($w);
        }
        $configurePrintSheet($sheet2, 4);

        // ===== SHEET 3: RINCIAN BARANG TERJUAL =====
        $sheet3 = $spreadsheet->createSheet();
        $sheet3->setTitle('Rincian Barang Terjual');
        $sheet3->mergeCells('A1:L1');
        $sheet3->setCellValue('A1', 'PT AUTO PRIMA SUKSES — RINCIAN BARANG TERJUAL PER SALESMAN');
        $sheet3->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet3->getRowDimension(1)->setRowHeight(28);

        $sheet3->mergeCells('A2:L2');
        $sheet3->setCellValue('A2', $filterSubtitle);
        $sheet3->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 9.5, 'color' => ['rgb' => '334155']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet3->getRowDimension(2)->setRowHeight(20);

        $s3Headers = [
            'No', 'Tanggal', 'No. Faktur', 'Salesman', 'Pelanggan', 'Nama Produk',
            'Ukuran', 'Qty', 'Harga Jual (Rp)', 'Subtotal Jual (Rp)', 'Modal / PO (Rp)', 'Laba Item (Rp)',
        ];
        foreach ($s3Headers as $idx => $label) {
            $col = Coordinate::stringFromColumnIndex($idx + 1);
            $sheet3->setCellValue("{$col}4", $label);
        }
        $sheet3->getStyle('A4:L4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0B2D6B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);
        $sheet3->getRowDimension(4)->setRowHeight(26);

        $r3 = 5;
        $no3 = 1;
        foreach ($invoices as $inv) {
            $txDate = optional($inv->transaction_date ?? $inv->invoice_date)->format('d/m/Y') ?? '-';
            $salesName = $this->normalizeSalesName($inv->sales_person);
            foreach ($inv->items as $item) {
                $qty = (int) $item->quantity;
                $unitSell = (float) $item->price;
                $unitCost = (float) ($item->product->purchase_price ?? 0);
                $totalCost = round($unitCost * $qty, 2);

                $sheet3->setCellValue("A{$r3}", $no3++);
                $sheet3->setCellValue("B{$r3}", $txDate);
                $sheet3->setCellValue("C{$r3}", $inv->invoice_number);
                $sheet3->setCellValue("D{$r3}", $salesName);
                $sheet3->setCellValue("E{$r3}", $inv->customer_name);
                $sheet3->setCellValue("F{$r3}", $item->product->name ?? 'Produk Huber');
                $sheet3->setCellValue("G{$r3}", $item->product->size ?? '-');
                $sheet3->setCellValue("H{$r3}", $qty);
                $sheet3->setCellValue("I{$r3}", round($unitSell, 2));
                $sheet3->setCellValue("J{$r3}", "=H{$r3}*I{$r3}");
                $sheet3->setCellValue("K{$r3}", $totalCost);
                $sheet3->setCellValue("L{$r3}", "=J{$r3}-K{$r3}");
                $sheet3->getRowDimension($r3)->setRowHeight(20);
                $r3++;
            }
        }

        if ($r3 > 5) {
            $last3 = $r3 - 1;
            $sheet3->getStyle("A5:L{$last3}")->applyFromArray([
                'font' => ['size' => 9.5],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet3->getStyle("A5:B{$last3}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet3->getStyle("G5:H{$last3}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet3->getStyle("H5:L{$last3}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet3->getStyle("L5:L{$last3}")->getFont()->setBold(true)->getColor()->setRGB('047857');

            $sum3 = $last3 + 1;
            $sheet3->mergeCells("A{$sum3}:G{$sum3}");
            $sheet3->setCellValue("A{$sum3}", 'TOTAL BARANG TERJUAL');
            $sheet3->setCellValue("H{$sum3}", "=SUM(H5:H{$last3})");
            $sheet3->setCellValue("J{$sum3}", "=SUM(J5:J{$last3})");
            $sheet3->setCellValue("K{$sum3}", "=SUM(K5:K{$last3})");
            $sheet3->setCellValue("L{$sum3}", "=SUM(L5:L{$last3})");
            $sheet3->getStyle("A{$sum3}:L{$sum3}")->applyFromArray([
                'font' => ['bold' => true, 'size' => 9.5, 'color' => ['rgb' => '0B2D6B']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E2E8F0']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet3->getStyle("H{$sum3}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet3->getStyle("H{$sum3}:L{$sum3}")->getNumberFormat()->setFormatCode('#,##0');
            $sheet3->getRowDimension($sum3)->setRowHeight(22);
        }

        foreach (['A' => 5, 'B' => 12, 'C' => 19, 'D' => 20, 'E' => 26, 'F' => 38, 'G' => 11, 'H' => 8, 'I' => 16, 'J' => 18, 'K' => 17, 'L' => 17] as $col => $w) {
            $sheet3->getColumnDimension($col)->setWidth($w);
        }
        $configurePrintSheet($sheet3, 4);

        $spreadsheet->setActiveSheetIndex(0);
        $salesSlug = match ($filters['sales_person']) {
            '' => 'Semua-Sales',
            '__none__' => 'Direct-Kantor',
            default => \Illuminate\Support\Str::slug($filters['sales_person']) ?: 'Sales',
        };
        $filename = "Laporan-Penjualan-{$salesSlug}-APS-".now()->format('Y-m-d').'.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function extractFilters(Request $request): array
    {
        return [
            'sales_person' => $request->string('sales_person')->trim()->toString(),
            'date_from' => $request->string('date_from')->trim()->toString(),
            'date_to' => $request->string('date_to')->trim()->toString(),
            'status' => $request->string('status')->trim()->toString(),
        ];
    }

    private function filteredQuery(array $filters): Builder
    {
        $query = Invoice::query();

        if ($filters['sales_person'] === '__none__') {
            $query->where(function ($q) {
                $q->whereNull('sales_person')->orWhere('sales_person', '');
            });
        } elseif ($filters['sales_person'] !== '') {
            $query->whereRaw('LOWER(TRIM(sales_person)) = ?', [mb_strtolower($filters['sales_person'])]);
        }

        if ($filters['date_from'] !== '') {
            $query->whereDate('transaction_date', '>=', $filters['date_from']);
        }
        if ($filters['date_to'] !== '') {
            $query->whereDate('transaction_date', '<=', $filters['date_to']);
        }

        if ($filters['status'] !== '') {
            if ($filters['status'] === 'Overdue') {
                $query->where('status', '!=', 'Lunas')->where('due_date', '<', now()->toDateString());
            } else {
                $query->where('status', $filters['status']);
            }
        }

        return $query;
    }

    private function getSalesmenOptions(): Collection
    {
        $fromInvoices = Invoice::query()
            ->whereNotNull('sales_person')
            ->where('sales_person', '!=', '')
            ->pluck('sales_person');
        $fromCustomers = Customer::query()
            ->whereNotNull('sales_person')
            ->where('sales_person', '!=', '')
            ->pluck('sales_person');

        return $fromInvoices->merge($fromCustomers)
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->unique(fn ($v) => mb_strtolower($v))
            ->sort()
            ->values();
    }

    private function normalizeSalesName(?string $name): string
    {
        $trimmed = trim((string) $name);

        return $trimmed !== '' ? $trimmed : 'Direct / Sales Kantor';
    }

    private function invoiceEstimatedCost(Invoice $invoice): float
    {
        return (float) $invoice->items->sum(function ($item) {
            return (float) ($item->product->purchase_price ?? 0) * (int) $item->quantity;
        });
    }

    private function buildSummary(Collection $invoices): array
    {
        $totalOmzet = 0.0;
        $paidTotal = 0.0;
        $paidCount = 0;
        $unpaidTotal = 0.0;
        $unpaidCount = 0;
        $totalProfit = 0.0;

        foreach ($invoices as $inv) {
            $grand = (float) ($inv->grand_total ?: $inv->total);
            $cost = $this->invoiceEstimatedCost($inv);
            $totalOmzet += $grand;
            $totalProfit += ($grand - $cost);

            if (strcasecmp((string) $inv->status, 'Lunas') === 0) {
                $paidTotal += $grand;
                $paidCount++;
            } else {
                $unpaidTotal += $grand;
                $unpaidCount++;
            }
        }

        return [
            'invoice_count' => $invoices->count(),
            'total_omzet' => $totalOmzet,
            'paid_total' => $paidTotal,
            'paid_count' => $paidCount,
            'unpaid_total' => $unpaidTotal,
            'unpaid_count' => $unpaidCount,
            'total_profit' => $totalProfit,
        ];
    }

    private function buildSalesmanRecap(Collection $invoices, float $totalOmzetAll): Collection
    {
        return $invoices
            ->groupBy(fn ($inv) => mb_strtolower($this->normalizeSalesName($inv->sales_person)))
            ->map(function (Collection $group) use ($totalOmzetAll) {
                $first = $group->first();
                $label = $this->normalizeSalesName($first?->sales_person);
                $rawValue = trim((string) ($first?->sales_person ?? '')) !== '' ? trim((string) $first->sales_person) : '__none__';

                $omzet = 0.0;
                $paid = 0.0;
                $unpaid = 0.0;
                $profit = 0.0;
                $qty = 0;

                foreach ($group as $inv) {
                    $grand = (float) ($inv->grand_total ?: $inv->total);
                    $cost = $this->invoiceEstimatedCost($inv);
                    $omzet += $grand;
                    $profit += ($grand - $cost);
                    $qty += (int) $inv->items->sum('quantity');
                    if (strcasecmp((string) $inv->status, 'Lunas') === 0) {
                        $paid += $grand;
                    } else {
                        $unpaid += $grand;
                    }
                }

                return [
                    'sales_person' => $label,
                    'filter_value' => $rawValue,
                    'invoice_count' => $group->count(),
                    'total_qty' => $qty,
                    'total_omzet' => $omzet,
                    'paid_total' => $paid,
                    'unpaid_total' => $unpaid,
                    'estimated_profit' => $profit,
                    'share_pct' => $totalOmzetAll > 0 ? round(($omzet / $totalOmzetAll) * 100, 1) : 0,
                ];
            })
            ->sortByDesc('total_omzet')
            ->values();
    }
}
