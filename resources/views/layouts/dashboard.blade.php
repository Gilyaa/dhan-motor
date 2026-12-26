<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title', 'Dashboard')</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        .header {
            background: #1f2937;
            color: white;
            padding: 24px;
        }

        .header h2 {
            margin: 0;
            font-size: 32px;
        }

        .wrapper {
            max-width: 1280px;
            margin: 0 auto;
            padding: 24px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        }

        .card-label {
            margin: 0 0 12px;
            color: #6b7280;
            font-size: 14px;
        }

        .card h2 {
            margin: 0;
            font-size: 30px;
        }

        .section {
            background: white;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
            margin-bottom: 24px;
        }

        .section h3 {
            margin-top: 0;
            margin-bottom: 16px;
            font-size: 18px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .action-grid {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .action-btn {
            text-decoration: none;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 600;
            display: inline-block;
        }

        .action-primary {
            background: #2563eb;
        }

        .action-success {
            background: #16a34a;
        }

        .action-warning {
            background: #d97706;
        }

        .link-btn {
            text-decoration: none;
            color: #2563eb;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            overflow: hidden;
        }

        th, td {
            border: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #f9fafb;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        @media (max-width: 768px) {
            .header h2 {
                font-size: 24px;
            }

            .wrapper {
                padding: 16px;
            }

            .section {
                overflow-x: auto;
            }

            table {
                min-width: 700px;
            }

            .action-grid {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>@yield('page_title', 'Dashboard')</h2>
    </div>

    <div class="wrapper">
        @yield('content')
    </div>
</body>
</html>