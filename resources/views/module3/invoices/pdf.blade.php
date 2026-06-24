<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 14mm 18mm 14mm;
        }
        html, body {
            margin: 0;
            padding: 0;
            background: #fff;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9.5pt;
            color: #1a1a1a;
        }
    </style>
</head>
<body>

@include('module3.invoices.partials.invoice-document', [
    'invoice'  => $invoice,
    'do'       => $do,
    'vendor'   => $vendor,
    'dueDate'  => $dueDate,
    'proofUrl' => $proofUrl,
    'logoSrc'  => $logoSrc,
    'items'    => $items ?? collect(),
])

</body>
</html>
