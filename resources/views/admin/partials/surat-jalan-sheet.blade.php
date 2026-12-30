@php
    $formatTanggal = fn ($value) => $value
        ? \Carbon\Carbon::parse($value)->locale('id')->translatedFormat('d F Y')
        : '-';
@endphp

<div class="sheet">
    <div class="header">
        <div class="header-left">
            <div class="invoice-title">SURAT JALAN</div>
            <div class="company-name">CV. SINAR UTAMA NIAGA AGRO (SUN AGRO)-MEDAN</div>
            <div class="company-contact">HP : 082246178506</div>

            <table class="meta-table">
                <tr>
                    <td class="label">No Invoice</td>
                    <td class="colon">:</td>
                    <td>{{ $invoice->kode_invoice }}</td>
                </tr>
                <tr>
                    <td class="label">Tanggal</td>
                    <td class="colon">:</td>
                    <td>{{ $formatTanggal($invoice->tanggal) }}</td>
                </tr>
                <tr>
                    <td class="label">Expedisi</td>
                    <td class="colon">:</td>
                    <td>
                        {{ $invoice->ekspedisi?->nama_ekspedisi ?? '-' }}
                        @if ($invoice->ekspedisi?->alamat || $invoice->ekspedisi?->nohp)
                            <br>
                            {{ $invoice->ekspedisi?->alamat ?? '' }}@if ($invoice->ekspedisi?->alamat && $invoice->ekspedisi?->nohp) - @endif{{ $invoice->ekspedisi?->nohp ?? '' }}
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div class="customer-box uppercase">
            <div class="box-title">Kepada Yth</div>
            <div class="box-body">
                <div>{{ $invoice->customer?->nama ?? '-' }}</div>
                <div>HP : {{ $invoice->customer?->nohp ?? '-' }}</div>
                <div>{{ $invoice->customer?->alamat ?? '-' }}</div>
            </div>
        </div>
    </div>

    <div class="items-wrap">
        <table class="items surat-items">
            <colgroup>
                <col style="width: 5%">
                <col style="width: 47%">
                <col style="width: 13%">
                <col style="width: 16%">
                <col style="width: 19%">
            </colgroup>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Qty</th>
                    <th>Berat (@Kg)</th>
                    <th>Jumlah Berat (Kg)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($invoice->items as $item)
                    <tr class="{{ $loop->last ? 'last-data' : '' }}">
                        <td class="center">{{ $loop->iteration }}</td>
                        <td class="left">{{ $item->nama_produk }}</td>
                        <td class="center">{{ $item->qty }} {{ $item->produk?->satuan ?? '' }}</td>
                        <td class="center"></td>
                        <td class="center"></td>
                    </tr>
                @empty
                    <tr class="last-data">
                        <td class="center">-</td>
                        <td class="left">Belum ada item produk.</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endforelse

                <tr class="total-row">
                    <td class="plain"></td>
                    <td class="plain"></td>
                    <td class="plain"></td>
                    <td class="right">Total :</td>
                    <td class="center">-</td>
                </tr>
            </tbody>
        </table>

        <div class="sj-note">Note : Barang sudah diterima dalam keadaan baik</div>
    </div>

    <div class="bottom surat-bottom">
        <div class="signatures surat-signatures">
            <div class="sig">
                <div class="sig-role">Hormat kami</div>
                <div class="sig-space"></div>
                <div class="sig-name">Riris Susi Yanti</div>
                <div class="sig-title">Direktur</div>
            </div>
            <div class="sig">
                <div class="sig-role">Dikirim Oleh</div>
                <div class="sig-space"></div>
                <div class="sig-name">&nbsp;</div>
                <div class="sig-title">&nbsp;</div>
            </div>
            <div class="sig">
                <div class="sig-role">Diterima oleh</div>
                <div class="sig-space"></div>
                <div class="sig-name">&nbsp;</div>
                <div class="sig-title">&nbsp;</div>
            </div>
        </div>

        <div class="sj-right">
            <div class="sj-company-box">CV. SINAR UTAMA NIAGA AGRO</div>
            <div class="sj-notice">
                <div class="sj-notice-title">PERHATIAN :</div>
                <div>- Surat Jalan ini merupakan bukti resmi penerimaan barang</div>
                <div>- Surat Jalan ini bukan bukti penjualan</div>
                <div>- Surat Jalan ini akan dilengkapi Invoice sebagai bukti penjualan</div>
            </div>
        </div>
    </div>
</div>
