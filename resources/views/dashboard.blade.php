<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | PELITA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #fff;
            color: #681f31;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .dashboard-container {
            width: min(1100px, 90%);
            margin: 25px auto 60px;
        }
        .dashboard-hero {
            min-height: 140px;
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            border: 1px solid #eee7e8;
            border-radius: 12px;
            background:
                radial-gradient(circle at 100% 45%, rgba(160, 57, 83, .78), transparent 28%),
                #fffafa;
            box-shadow: 0 2px 5px rgba(0,0,0,.04);
        }
        .dashboard-hero-copy { max-width: 600px; }
        .dashboard-hero h1 {
            margin: 0 0 7px;
            color: #702238;
            font: 700 clamp(20px, 2.4vw, 27px)/1.3 'Poppins', sans-serif;
        }
        .dashboard-hero p {
            margin: 0;
            color: #b43f5b;
            font-size: 14px;
            line-height: 1.65;
        }
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(74px, 1fr));
            gap: 9px;
            padding: 12px;
            border-radius: 10px;
            background: #702238;
            flex-shrink: 0;
        }
        .dashboard-stat {
            min-width: 74px;
            padding: 10px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            background: #fff;
            text-align: center;
        }
        .dashboard-stat strong {
            color: #702238;
            font: 700 24px/1.2 'Poppins', sans-serif;
        }
        .dashboard-stat:last-child strong { color: #a56600; }
        .dashboard-stat span {
            margin-top: 3px;
            color: #a13d58;
            font-size: 9px;
            white-space: nowrap;
        }
        .quick-section { margin-top: 25px; }
        .quick-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 12px;
        }
        .quick-heading h2 {
            margin: 0;
            color: #702238;
            font: 600 18px 'Poppins', sans-serif;
        }
        .quick-heading p {
            margin: 0;
            color: #687080;
            font-size: 10px;
        }
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
        }
        .quick-card {
            min-height: 225px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            border: 1px solid #e9e9e9;
            border-radius: 11px;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,.03);
            text-decoration: none;
            color: inherit;
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .quick-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(112,34,56,.09);
        }
        .quick-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: #fff1c9;
            color: #702238;
        }
        .quick-card:nth-child(3) .quick-icon { color: #986000; }
        .quick-card h3 {
            margin: 7px 0 6px;
            color: #702238;
            font: 600 14px 'Poppins', sans-serif;
        }
        .quick-card p {
            max-width: 260px;
            margin: 0 0 16px;
            color: #b43f5b;
            font-size: 11px;
            line-height: 1.65;
        }
        .quick-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding-top: 11px;
            border-top: 1px solid #f0eeee;
            color: #702238;
            font-size: 10px;
            font-weight: 600;
        }
        .quick-card-footer svg { flex-shrink: 0; }
        @media (max-width: 800px) {
            .dashboard-hero { align-items: flex-start; flex-direction: column; }
            .dashboard-stats { width: 100%; }
            .dashboard-stat { min-width: 0; }
            .quick-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 560px) {
            .dashboard-container { width: 92%; margin-top: 18px; }
            .dashboard-hero { padding: 19px; }
            .quick-heading { align-items: flex-start; flex-direction: column; }
            .quick-grid { grid-template-columns: 1fr; }
            .quick-card { min-height: 190px; }
        }
    </style>
</head>
<body>

    @include('components.navbar')

    <main class="dashboard-container">
        @include('dashboard.partials.top')

        {{-- Bagian bawah dikerjakan temanmu. File boleh ditambahkan nanti. --}}
        @includeIf('dashboard.partials.bottom')
    </main>

</body>
</html>
