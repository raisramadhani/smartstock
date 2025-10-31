<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>@yield('title', 'Laporan')</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        .header {
            margin-bottom: 5px;
        }

        .brand-name {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .brand-address {
            text-align: center;
            font-size: 14px;
            color: #555;
            margin-bottom: 15px;
        }

        .header-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px 40px;
            max-width: 700px;
            margin: 10px auto 0 auto;
            font-size: 13px;
        }

        .header-info .info-group {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .info-label {
            font-weight: bold;
            display: inline-block;
            min-width: 90px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px 8px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #f0f0f0;
        }

        .bg-light {
            background-color: #f9f9f9;
        }

        .fw-bold {
            font-weight: bold;
        }

        .text-end {
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="brand-name">Smart Stock</div>
        <div class="brand-address">Jetis 01/03 Wonorejo Sukoharjo</div>
        <div class="header-info">
            <div class="info-group">
                <div><span class="info-label">Judul</span> : @yield('report_title', '-')</div>
                <div><span class="info-label">Periode</span> : @yield('report_period', '-')</div>
            </div>
            <div class="info-group">
                <div><span class="info-label">Oleh</span> : {{ Auth::user()->name ?? '-' }}</div>
                <div><span class="info-label">Filter/Search</span> @yield('report_filter_search', '-')</div>
            </div>
        </div>
    </div>

    @yield('content')
</body>

</html>
