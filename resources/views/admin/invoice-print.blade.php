<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Invoice {{ $invoice->kode_invoice }}</title>
    <style>
        @page {
            size: 21cm 14cm;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            background: #e2e8f0;
            color: #000;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: bold;
        }

        .toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 12px;
            background: #0f172a;
        }

        .toolbar button {
            border: 0;
            border-radius: 8px;
            padding: 9px 20px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .toolbar .btn-print {
            background: #15803d;
            color: #fff;
        }

        .toolbar .btn-print:hover {
            background: #166534;
        }

        .toolbar .btn-close {
            background: #fff;
            color: #334155;
        }

        .sheet {
            width: 21cm;
            min-height: 14cm;
            margin: 16px auto;
            padding: 6mm;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .header {
            display: grid;
            grid-template-columns: 1.25fr 0.8fr 1.15fr;
            gap: 6px;
            align-items: start;
        }

        .company-name {
            font-size: 17px;
            line-height: 1.15;
            letter-spacing: 0.2px;
        }

        .company-address {
            margin-top: 2px;
            font-size: 11px;
            line-height: 1.35;
        }

        .invoice-title {
            margin-top: 8px;
            text-align: center;
            font-size: 16px;
            letter-spacing: 1px;
            text-decoration: underline;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            line-height: 15px;
        }

        .meta-table td {
            padding: 1px 0;
            vertical-align: top;
        }

        .meta-table .label {
            width: 24%;
            white-space: nowrap;
        }

        .meta-table .colon {
            width: 6%;
            text-align: center;
        }

        .items {
            width: 100%;
            margin-top: 8px;
            border-collapse: collapse;
            font-size: 11px;
        }

        .items thead tr {
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
        }

        .items th {
            padding: 3px 4px;
            text-align: center;
            font-size: 11px;
        }

        .items th.left,
        .items td.left {
            text-align: left;
        }

        .items th.right,
        .items td.right {
            text-align: right;
        }

        .items th.center,
        .items td.center {
            text-align: center;
        }

        .items tbody td {
            padding: 2.5px 4px;
            vertical-align: top;
            font-size: 11px;
        }

        .items tbody tr {
            page-break-inside: avoid;
        }

        .total-row {
            margin-top: 6px;
            display: flex;
            justify-content: flex-end;
        }

        .total-box {
            width: 38%;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 3px 0;
            display: flex;
            justify-content: space-between;
            font-size: 13px;
        }

        .signature {
            margin-top: 14px;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
        }

        .signature div {
            width: 30%;
            text-align: center;
        }

        .signature .space {
            height: 38px;
        }

        .footer-note {
            margin-top: 6px;
            font-size: 9.5px;
            font-weight: normal;
            letter-spacing: 0.2px;
        }

        @media print {
            html,
            body {
                background: #fff;
            }

            .toolbar {
                display: none !important;
            }

            .sheet {
                width: 21cm;
                min-height: 14cm;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" class="btn-print" onclick="window.print()">Cetak</button>
        <button type="button" class="btn-close" onclick="window.close()">Tutup</button>
    </div>

    <div class="sheet">
        <div>
            <div class="header">
                <div>
                    <div class="company-name">SINAR UTAMA NIAGA AGRO</div>
                    <div class="company-address">
                        Jl. Setiabudi, Medan, Sumatera Utara<br>
                        Telp / WA: +62 812-3456-7890<br>
                        info@sinarutamaagro.co.id
                    </div>
                </div>

                <div>
                    <div class="invoice-title">INVOICE</div>
                </div>

                <div>
                    <table class="meta-table">
                        <tr>
                            <td class="label">NO. INVOICE</td>
                            <td class="colon">:</td>
                            <td>{{ $invoice->kode_invoice }}</td>
                        </tr>
                        <tr>
                            <td class="label">TANGGAL</td>
                            <td class="colon">:</td>
                            <td>{{ $invoice->tanggal ? \Carbon\Carbon::parse($invoice->tanggal)->format('d/m/Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">CUSTOMER</td>
                            <td class="colon">:</td>
                            <td>{{ $invoice->customer?->nama ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">NO. HP</td>
                            <td class="colon">:</td>
                            <td>{{ $invoice->customer?->nohp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">ALAMAT</td>
                            <td class="colon">:</td>
                            <td>{{ $invoice->customer?->alamat ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <table class="items">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th class="left" style="width: 40%">Nama Barang</th>
                        <th class="center" style="width: 12%">Satuan</th>
                        <th class="right" style="width: 8%">Qty</th>
                        <th class="right" style="width: 16%">Harga</th>
                        <th class="right" style="width: 19%">Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoice->items as $index => $item)
                        <tr>
                            <td class="center">{{ $index + 1 }}</td>
                            <td class="left">{{ $item->nama_produk }}</td>
                            <td class="center">{{ $item->produk?->satuan ?? '-' }}</td>
                            <td class="right">{{ $item->qty }}</td>
                            <td class="right">{{ number_format((int) $item->harga, 0, ',', '.') }}</td>
                            <td class="right">{{ number_format((int) $item->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="center" style="padding: 12px 0">Belum ada item produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="total-row">
                <div class="total-box">
                    <span>TOTAL</span>
                    <span>Rp {{ number_format((int) $invoice->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="footer-note">
                Terima kasih telah berbelanja di Sinar Utama Niaga Agro.
            </div>
        </div>

        <div class="signature">
            <div>
                Hormat Kami
                <div class="space"></div>
                (____________________)
            </div>
            <div>
                Penerima
                <div class="space"></div>
                (____________________)
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 300);
        });
    </script>
</body>
</html>
