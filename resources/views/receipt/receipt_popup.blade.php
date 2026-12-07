<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tiket Penimbangan — {{ $data_model->TransactionID }}</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            background: #e2e8f0;
            font-size: 4mm;
        }
        .header { font-size: 3.4mm; }
        div.portrait {
            width: 190mm;
            min-height: 270mm;
            margin: 10px auto;
            padding: 10mm;
            border: solid 1px #94a3b8;
            background: white;
        }
        td.padding-left {
            padding-left: 2.5mm;
            letter-spacing: 0.6mm;
            font-size: 3.8mm;
        }
        table { border-collapse: collapse; }
        td.text-right { text-align: right; }
        table.table-dashed td.left,
        table.table-dashed td.right {
            width: 150px;
            text-align: center;
            padding-right: 2.5mm;
            padding-left: 2mm;
            border-top: 0.25mm dashed #000;
            border-bottom: 0.25mm dashed #000;
        }
        table.table-content { font-size: 3.5mm; }
        table.table-content tr td { vertical-align: top; }
        .clearfix::after { content: ""; clear: both; display: block; }
        @media print {
            body { margin: 0; padding: 0; background: none; }
            div.portrait { margin: 0; padding: 0; border: none; background: none; }
        }
    </style>
</head>
<body>
    @include('receipt.receipt_ajax')
    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
