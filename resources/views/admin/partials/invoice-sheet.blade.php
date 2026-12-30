@php
    $formatTanggal = fn ($value) => $value
        ? \Carbon\Carbon::parse($value)->locale('id')->translatedFormat('d F Y')
        : '-';
    $formatAngka = fn ($value) => number_format((int) $value, 0, ',', ',');
    $subtotal = (int) $invoice->items->sum('total_harga');
    $ppnPercent = (float) ($invoice->ppn ?? 0);
    $ppnAmount = (int) round($subtotal * $ppnPercent / 100);
    $grandTotal = $subtotal + $ppnAmount;
    $ppnLabel = rtrim(rtrim(number_format($ppnPercent, 2, '.', ''), '0'), '.');
@endphp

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
                <col style="width: 58%">
                <col style="width: 5%">
                <col style="width: 15%">
                <col style="width: 16%">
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

        <div class="table-line"></div>

        <div class="under-table">
            <div class="note">
                <div class="note-label">Note :</div>
                <div>
                    <div>- Harga {{ $ppnPercent > 0 ? 'Belum' : 'Sudah' }} Termasuk PPN</div>
                    <div>- Transfer ke rek BCA 8205652015 An. Riris Susi Yanti</div>
                </div>
            </div>

            <div class="totals">
                <div class="totals-row">
                    <div class="t-label">Total :</div>
                    <div class="t-value">{{ $formatAngka($subtotal) }}</div>
                </div>
                <div class="totals-row">
                    <div class="t-label">PPN{{ $ppnPercent > 0 ? ' '.$ppnLabel.'%' : '' }} :</div>
                    <div class="t-value">{{ $ppnPercent > 0 ? $formatAngka($ppnAmount) : '' }}</div>
                </div>
                <div class="totals-row">
                    <div class="t-label">Biaya kirim :</div>
                    <div class="t-value"></div>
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
