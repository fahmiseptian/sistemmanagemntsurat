<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $letter->letter_number }} — {{ $letter->displayTitle() }}</title>
    <style>
        @page { margin: 20mm; }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            color: #000;
            margin: 0;
            padding: 0;
            background: #fff;
        }
        .letter-body { max-width: 210mm; margin: 0 auto; }
        .letter-body table { width: 100%; border-collapse: collapse; }
        .letter-body img { max-width: 100%; height: auto; }
        .print-toolbar {
            padding: 16px;
            text-align: center;
            background: #f3f4f6;
            border-bottom: 1px solid #e5e7eb;
            font-family: system-ui, sans-serif;
            font-size: 14px;
        }
        .print-toolbar button {
            margin-top: 8px;
            padding: 8px 20px;
            background: #2d337a;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .print-toolbar { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="print-toolbar">
        <p>Untuk menyimpan sebagai PDF: tekan tombol di bawah atau <strong>Ctrl+P</strong> / <strong>Cmd+P</strong>, lalu pilih <em>Simpan sebagai PDF</em>.</p>
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>
    <div class="letter-body">
        {!! $content !!}
    </div>
</body>
</html>
