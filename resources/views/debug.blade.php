<!DOCTYPE html>
<html>
<head>
    <title>TEST - LAZ AL-BAHJAH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
</head>
<body>
    <h1>DEBUG TEST PAGE</h1>
    
    <div style="background: yellow; padding: 20px;">
        <h2>Variables Test:</h2>
        <p>total_donasi: {{ $total_donasi ?? 'undefined' }}</p>
        <p>trend_percentage: {{ $trend_percentage ?? 'undefined' }}</p>
        <p>top_cs: {{ $top_cs->nama_cs ?? 'undefined' }}</p>
    </div>

    <!-- Test Cards Section with inline CSS -->
    <div style="margin: 20px 0; padding: 20px; background: #f5f5f5;">
        <h3>Cards Test</h3>
        <div style="display: flex; gap: 15px; overflow-x: auto; padding: 10px;">
            <div style="min-width: 280px; height: 120px; background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <h4 style="margin: 0; color: #333;">Card 1: Trend</h4>
                <p style="font-size: 24px; font-weight: bold; margin: 5px 0;">{{ $trend_percentage }}%</p>
                <p style="font-size: 12px; color: #666;">dari kemarin</p>
            </div>
            <div style="min-width: 280px; height: 120px; background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <h4 style="margin: 0; color: #333;">Card 2: Top CS</h4>
                <p style="font-size: 18px; font-weight: bold; margin: 5px 0;">{{ $top_cs->nama_cs }}</p>
                <p style="font-size: 12px; color: #666;">performer terbaik</p>
            </div>
            <div style="min-width: 280px; height: 120px; background: white; border-radius: 8px; padding: 15px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                <h4 style="margin: 0; color: #333;">Card 3: Revenue</h4>
                <p style="font-size: 18px; font-weight: bold; margin: 5px 0;">Rp {{ number_format($total_donasi) }}</p>
                <p style="font-size: 12px; color: #666;">total hari ini</p>
            </div>
        </div>
    </div>

</body>
</html>