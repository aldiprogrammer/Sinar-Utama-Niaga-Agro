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
        font-size: 15px;
        font-weight: 800;
        letter-spacing: 0.6px;
    }

    .company-name {
        margin-top: 2px;
        text-align: center;
        font-size: 14px;
        font-weight: 800;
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
        border: 1px solid #000;
        font-size: 10.5px;
        line-height: 15px;
    }

    .customer-box .box-title {
        padding: 1px 6px;
        font-weight: 800;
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
        border: 1px solid #000;
        border-bottom: 0;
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
        font-weight: 800;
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

    .table-line {
        width: 100%;
        height: 0;
        border-top: 1px solid #000;
    }

    .under-table {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .totals {
        width: 31%;
        background: transparent;
        border: 1px solid #000;
        border-top: 0;
        font-size: 11px;
    }

    .totals-row {
        display: flex;
    }

    .totals-row .t-label {
        width: 48.39%;
        padding: 1px 5px;
        text-align: right;
        border-right: 1px solid #000;
        white-space: nowrap;
    }

    .totals-row .t-value {
        width: 51.61%;
        padding: 1px 5px;
        text-align: right;
    }

    .totals-row.last {
        border-top: 1px solid #000;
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
        font-weight: 800;
        border-bottom: 1px solid #000;
        white-space: nowrap;
    }

    .sig-title {
        margin-top: 2px;
        line-height: 14px;
    }

    .company-box {
        width: 27%;
        border: 1px solid #000;
        padding: 4px 6px;
        text-align: center;
        font-size: 11px;
        font-weight: 800;
        line-height: 15px;
    }

    .company-contact {
        margin-top: 1px;
        text-align: center;
        font-size: 11px;
        line-height: 14px;
    }

    .customer-box.uppercase .box-body {
        text-transform: uppercase;
    }

    .items.surat-items {
        border: 0;
    }

    .items.surat-items thead th {
        border-top: 1px solid #000;
    }

    .items.surat-items thead th:first-child,
    .items.surat-items tbody td:first-child {
        border-left: 1px solid #000;
    }

    .items.surat-items thead th:last-child,
    .items.surat-items tbody td:last-child {
        border-right: 1px solid #000;
    }

    .items.surat-items tr.last-data td {
        border-bottom: 1px solid #000;
    }

    .items.surat-items tr.total-row td {
        border-top: 1px solid #000;
        border-bottom: 1px solid #000;
    }

    .items.surat-items tr.total-row td.plain {
        border: 0;
    }

    .sj-note {
        margin-top: 4px;
        font-size: 11px;
        font-style: italic;
        line-height: 14px;
    }

    .bottom.surat-bottom {
        margin-top: auto;
        align-items: flex-start;
    }

    .signatures.surat-signatures {
        width: 64%;
        align-items: flex-start;
    }

    .sj-right {
        width: 34%;
    }

    .sj-company-box {
        border: 1px solid #000;
        padding: 4px 6px;
        text-align: center;
        font-size: 11px;
        font-weight: 800;
        line-height: 15px;
    }

    .sj-notice {
        margin-top: 8px;
        font-size: 8.5px;
        line-height: 11px;
    }

    .sj-notice-title {
        margin-bottom: 2px;
        font-weight: 800;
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
