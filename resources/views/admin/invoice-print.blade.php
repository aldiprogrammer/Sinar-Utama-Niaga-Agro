<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Invoice {{ $invoice->kode_invoice }}</title>
    @php
        $formatTanggal = fn ($value) => $value
            ? \Carbon\Carbon::parse($value)->locale('id')->translatedFormat('d F Y')
            : '-';
        $formatAngka = fn ($value) => number_format((int) $value, 0, ',', ',');
        $grandTotal = (int) $invoice->total_harga;
    @endphp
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
            position: relative;
            width: 21cm;
            min-height: 14cm;
            margin: 16px auto;
            padding: 5mm 7mm;
            background: #fff;
            display: flex;
            flex-direction: column;
        }

        .watermark {
            position: absolute;
            left: 24%;
            bottom: 7mm;
            width: 95mm;
            opacity: 0.22;
            z-index: 0;
            pointer-events: none;
            user-select: none;
        }

        .header {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
        }

        .header-left {
            width: 62%;
        }

        .invoice-title {
            text-align: center;
            font-size: 14px;
            letter-spacing: 0.6px;
        }

        .company-name {
            margin-top: 2px;
            text-align: center;
            font-size: 14px;
            line-height: 1.2;
            white-space: nowrap;
        }

        .meta-table {
            margin-top: 8px;
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            line-height: 16px;
        }

        .meta-table td {
            padding: 0;
            vertical-align: top;
        }

        .meta-table .label {
            width: 78px;
            white-space: nowrap;
        }

        .meta-table .colon {
            width: 14px;
            text-align: center;
        }

        .customer-box {
            width: 35%;
            border: 1.5px solid #000;
            font-size: 10.5px;
            line-height: 15px;
        }

        .customer-box .box-title {
            padding: 1px 6px;
            border-bottom: 1px solid #000;
        }

        .customer-box .box-body {
            padding: 2px 6px 4px;
            min-height: 60px;
        }

        .customer-box .box-body div {
            min-height: 15px;
        }

        .items-wrap {
            position: relative;
            z-index: 1;
            margin-top: 8px;
        }

        .items {
            width: 100%;
            border: 1.5px solid #000;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 11px;
        }

        .items th,
        .items td {
            border: 0;
            padding: 2px 5px;
            vertical-align: top;
            overflow-wrap: break-word;
        }

        .items th {
            height: 20px;
            text-align: center;
            font-size: 11px;
            border-bottom: 1px solid #000;
        }

        .items th + th,
        .items td + td {
            border-left: 1px solid #000;
        }

        .items td.center,
        .items th.center {
            text-align: center;
        }

        .items td.right {
            text-align: right;
        }

        .items td.left {
            text-align: left;
        }

        .items tr.spacer td {
            height: 1.85cm;
        }

        .under-table {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .totals {
            width: 31%;
            background: #fff;
            border: 1.5px solid #000;
            border-top: 0;
            font-size: 11px;
        }

        .totals-row {
            display: flex;
        }

        .totals-row .t-label {
            width: 46%;
            padding: 1px 5px;
            text-align: right;
            border-right: 1px solid #000;
            white-space: nowrap;
        }

        .totals-row .t-value {
            width: 54%;
            padding: 1px 5px;
            text-align: right;
        }

        .totals-row.last {
            border-top: 1.5px solid #000;
        }

        .note {
            display: flex;
            gap: 6px;
            padding-top: 5px;
            font-size: 10px;
            line-height: 14px;
        }

        .note-label {
            white-space: nowrap;
        }

        .bottom {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 10px;
            font-size: 10.5px;
        }

        .signatures {
            display: flex;
            width: 68%;
            justify-content: space-between;
            text-align: center;
        }

        .sig {
            width: 30%;
        }

        .sig-role {
            line-height: 14px;
        }

        .sig-space {
            height: 34px;
        }

        .sig-name {
            min-height: 14px;
            padding-bottom: 1px;
            border-bottom: 1.5px solid #000;
            white-space: nowrap;
        }

        .sig-title {
            margin-top: 2px;
            line-height: 14px;
        }

        .company-box {
            width: 27%;
            border: 1.5px solid #000;
            padding: 4px 6px;
            text-align: center;
            font-size: 11px;
            line-height: 15px;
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
        <img class="watermark" src="{{ asset('images/logo.png') }}" alt="">

        <div class="header">
            <div class="header-left">
                <div class="invoice-title">INVOICE</div>
                <div class="company-name">CV. SINAR UTAMA NIAGA AGRO (SUN AGRO)-MEDAN</div>

                <table class="meta-table">
                    <tr>
                        <td class="label">Tanggal</td>
                        <td class="colon">:</td>
                        <td>{{ $formatTanggal($invoice->tanggal) }}</td>
                    </tr>
                    <tr>
                        <td class="label">No Invoice</td>
                        <td class="colon">:</td>
                        <td>{{ $invoice->kode_invoice }}</td>
                    </tr>
                    <tr>
                        <td class="label">Termin</td>
                        <td class="colon">:</td>
                        <td>{{ $invoice->termin ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Due Date</td>
                        <td class="colon">:</td>
                        <td>{{ $formatTanggal($invoice->due_date) }}</td>
                    </tr>
                </table>
            </div>

            <div class="customer-box">
                <div class="box-title">Kepada Yth</div>
                <div class="box-body">
                    <div>{{ $invoice->customer?->nama ?? '-' }}</div>
                    <div>HP : {{ $invoice->customer?->nohp ?? '-' }}</div>
                    <div>{{ $invoice->customer?->alamat ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="items-wrap">
            <table class="items">
                <colgroup>
                    <col style="width: 6%">
                    <col style="width: 57%">
                    <col style="width: 10.5%">
                    <col style="width: 16.5%">
                    <col style="width: 10%">
                </colgroup>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoice->items as $item)
                        <tr>
                            <td class="center">{{ $loop->iteration }}</td>
                            <td class="left">{{ $item->nama_produk }}</td>
                            <td class="center">{{ $item->qty }}</td>
                            <td class="right">{{ $formatAngka($item->harga) }}</td>
                            <td class="right">{{ $formatAngka($item->total_harga) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="center">-</td>
                            <td class="left">Belum ada item produk.</td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endforelse

                    <tr class="spacer">
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>

            <div class="under-table">
                <div class="note">
                    <div class="note-label">Note :</div>
                    <div>
                        <div>- Harga Sudah Termasuk PPN</div>
                        <div>- Transfer ke rek BCA 8205652015 An. Riris Susi Yanti</div>
                    </div>
                </div>

                <div class="totals">
                    <div class="totals-row">
                        <div class="t-label">Total :</div>
                        <div class="t-value">{{ $formatAngka($grandTotal) }}</div>
                    </div>
                    <div class="totals-row">
                        <div class="t-label">PPN :</div>
                        <div class="t-value"></div>
                    </div>
                    <div class="totals-row">
                        <div class="t-label">Biaya kirim :</div>
                        <div class="t-value"></div>
                    </div>
                    <div class="totals-row">
                        <div class="t-label">Total Faktur :</div>
                        <div class="t-value">{{ $formatAngka($grandTotal) }}</div>
                    </div>
                    <div class="totals-row last">
                        <div class="t-label">Total Faktur :</div>
                        <div class="t-value">{{ $formatAngka($grandTotal) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bottom">
            <div class="signatures">
                <div class="sig">
                    <div class="sig-role">Hormat kami</div>
                    <div class="sig-space"></div>
                    <div class="sig-name">Partindungan L.</div>
                    <div class="sig-title">Manager</div>
                </div>
                <div class="sig">
                    <div class="sig-role">Diketahui oleh</div>
                    <div class="sig-space"></div>
                    <div class="sig-name">Riris Susi Yanti</div>
                    <div class="sig-title">Direktur</div>
                </div>
                <div class="sig">
                    <div class="sig-role">Diterima oleh</div>
                    <div class="sig-space"></div>
                    <div class="sig-name">&nbsp;</div>
                    <div class="sig-title">&nbsp;</div>
                </div>
            </div>

            <div class="company-box">
                CV. SINAR UTAMA NIAGA AGRO<br>
                (SUN AGRO)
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
