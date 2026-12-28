<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $report['title'] }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; margin: 0; color: #0f2942; }
        p { margin: 2px 0 12px; color: #475569; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ $profile?->pharmacy_name ?? config('app.name') }} — {{ $report['title'] }}</h1>
    <p>Generated on {{ now()->format('d M Y, h:i A') }} @if($from || $to) | Period: {{ $from ?: 'Start' }} to {{ $to ?: 'Today' }} @endif</p>
    <table>
        <thead>
            <tr>
                @foreach($report['headers'] as $h)<th>{{ $h }}</th>@endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($report['rows'] as $row)
                <tr>
                    @foreach($row as $cell)<td>{{ $cell ?? '—' }}</td>@endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
