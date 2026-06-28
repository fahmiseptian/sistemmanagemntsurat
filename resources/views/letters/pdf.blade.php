<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $letter->letter_number }}</title>
    <style>
        @page { margin: 20mm 15mm; }
        body {
            font-family: DejaVu Serif, serif;
            font-size: 12pt;
            color: #000;
            margin: 0;
            padding: 0;
        }
        .letter-body { width: 100%; }
        .letter-body table { width: 100%; border-collapse: collapse; }
        .letter-body img { max-width: 180px; max-height: 90px; }
        .letter-body td { vertical-align: top; }
    </style>
</head>
<body>
    <div class="letter-body">
        {!! $content !!}
    </div>
</body>
</html>
