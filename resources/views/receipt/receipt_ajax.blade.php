<style>
    div.print_main {
        font-family: sans-serif;
        margin: 0;
        font-size: 5mm;
    }

    .header_print {
        font-size: 4.4mm;
    }

    div.portrait {
        width: 190mm;
        margin: 10px auto;
        padding: 10mm;
        background: white;
    }

    td.padding-left {
        padding-left: 2.5mm;
    }

    td.text-right {
        text-align: right;
    }

    table.table-dashed td.left,
    table.table-dashed td.right {
        min-width: 40mm;
        text-align: center;
        padding-right: 2.5mm;
        padding-left: 2mm;
        border-top: 0.25mm dashed #000;
        border-bottom: 0.25mm dashed #000;
    }

    table.table-dashed {
        min-width: 119mm;
    }

    table.table-dashed td {
        white-space: nowrap;
    }

    table.table-content {
        min-width: 119mm;
        padding: 0;
        font-size: 4.8mm;
        border-collapse: collapse;
    }

    table.table-content tr td:first-child {
        white-space: nowrap;
        width: 6mm;
    }

    table.table-content tr td:last-child {
        white-space: nowrap;
    }

    .clearfix::after {
        content: "";
        clear: both;
        display: block;
    }

    @media print {
        div.portrait {
            margin: 0;
            padding: 0;
            border: none;
            background: none;
        }
    }
</style>
<div class="portrait print_main">
    <div class="header_print">
        <div style="float:left;">
            <img src="{{ asset('image/cmwi.jpg') }}" style="width: 29mm; margin:3mm 1mm;">
        </div>
        <div style="float:left;">
            <div><b>PT. CENTRAL MOTOR WHEEL INDONESIA</b></div>
            <div>Jl. Raya Rembang Industri II No. 2</div>
            <div>Pasuruan</div>
        </div>
    </div>

    <div class="clearfix"></div>
    <div>----------------------------------------------------------------------</div>

    <div>
        <table>
            <tr>
                <td>Tiket Penimbangan - Cetak Ulang ke</td>
                <td>&nbsp;<b>{{ $data_model->printCount }}</b></td>
            </tr>
        </table>
    </div>

    <div style="margin: 10px 0;"></div>

    <div>
        <table class="table-content">
            <tr>
                <td class="text-right">No Record</td>
                <td style="width: 5mm; text-align:center;">:</td>
                <td class="padding-left">{{ $data_model->id }}</td>
            </tr>
            <tr>
                <td class="text-right">No. Polisi</td>
                <td style="width: 5mm; text-align:center;">:</td>
                <td class="padding-left">{{ $data_model->TruckNo }}</td>
            </tr>
            <tr><td colspan="2" style="font-size:2mm;">&nbsp;</td></tr>
            <tr>
                <td class="text-right">Tgl/Jam Masuk</td>
                <td style="width: 5mm; text-align:center;">:</td>
                <td class="padding-left">{{ date('d/m/Y H:i:s', strtotime($data_model->TransactionDate)) }}</td>
            </tr>
            <tr>
                <td class="text-right">Tgl/Jam Keluar</td>
                <td style="width: 5mm; text-align:center;">:</td>
                <td class="padding-left">{{ !empty($data_model->TransactionDateOut) ? date('d/m/Y H:i:s', strtotime($data_model->TransactionDateOut)) : '-' }}</td>
            </tr>
            <tr><td colspan="2" style="font-size:2mm;">&nbsp;</td></tr>
            <tr>
                <td class="text-right">Perusahaan</td>
                <td style="width: 5mm; text-align:center;">:</td>
                <td class="padding-left">{{ $data_model->company?->CompanyName ?? '-' }}</td>
            </tr>
            <tr>
                <td class="text-right">Material</td>
                <td style="width: 5mm; text-align:center;">:</td>
                <td class="padding-left">{{ $data_model->material?->MaterialName ?? '-' }}</td>
            </tr>
            <tr>
                <td class="text-right" style="vertical-align:top;">Keterangan</td>
                <td style="width: 5mm; text-align:center; vertical-align:top;">:</td>
                <td class="padding-left" style="white-space:normal; max-width:81mm; line-height:90%;">{{ $data_model->Remark1 }}</td>
            </tr>
            <tr><td colspan="2" style="font-size:2mm;">&nbsp;</td></tr>
            <tr>
                <td class="text-right">Berat 1</td>
                <td style="width: 5mm; text-align:center;">:</td>
                <td class="padding-left" style="width:40mm; text-align:right; padding-right:15mm !important;">{{ number_format($data_model->Gross, 1, ',', '.') }} Kg</td>
            </tr>
            <tr>
                <td class="text-right">Berat 2</td>
                <td style="width: 5mm; text-align:center;">:</td>
                <td class="padding-left" style="width:40mm; text-align:right; padding-right:15mm !important; border-bottom:1px solid #000;">{{ number_format($data_model->Tare, 1, ',', '.') }} Kg</td>
            </tr>
            <tr>
                <td class="text-right">Netto</td>
                <td style="width: 5mm; text-align:center;">:</td>
                <td class="padding-left" style="width:40mm; text-align:right; padding-right:15mm !important;">{{ number_format($data_model->Nett, 1, ',', '.') }} Kg</td>
            </tr>
            <tr><td colspan="2" style="font-size:5mm;">&nbsp;</td></tr>
        </table>
    </div>

    <div>
        <table class="table-dashed">
            <tr>
                <td class="right">
                    <div>Sopir</div>
                    <div>&nbsp;<br>&nbsp;<br>&nbsp; {{ $data_model->DriverName }}</div>
                </td>
                <td class="left">
                    <div>Penimbang</div>
                    <div>&nbsp;<br>&nbsp;<br>&nbsp; {{ $data_model->userAdd?->name ?? '' }}</div>
                </td>
            </tr>
        </table>
    </div>

    <div style="font-size:4mm;" id="print_date">
        <div>Tanggal Cetak {{ date('d/m/Y - H:i:s') }}</div>
        <div>Ver : 1.2</div>
    </div>
</div>
