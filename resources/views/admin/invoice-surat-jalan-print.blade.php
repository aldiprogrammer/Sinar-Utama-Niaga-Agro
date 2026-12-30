<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Invoice &amp; Surat Jalan {{ $invoice->kode_invoice }}</title>
    @include('admin.partials.print-style')
    <style>
        @media print {
            .sheet:not(:last-of-type) {
                page-break-after: always;
                break-after: page;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" class="btn-print" onclick="window.print()">Cetak</button>
        <button type="button" class="btn-close" onclick="window.close()">Tutup</button>
    </div>

    @include('admin.partials.invoice-sheet')
    @include('admin.partials.surat-jalan-sheet')

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 300);
        });
    </script>
</body>
</html>
