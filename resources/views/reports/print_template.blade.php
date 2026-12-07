<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - Official Maintenance Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            color: #111;
            padding: 2rem;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
        }
        .header-box {
            border-bottom: 2px solid #0f172a;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        table {
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="no-print mb-3 text-end">
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            Print / Save to PDF
        </button>
        <button onclick="window.close()" class="btn btn-secondary btn-sm">
            Close Window
        </button>
    </div>

    <div class="header-box d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold mb-0">FACILITRACK SYSTEM</h3>
            <div class="text-muted small">School Classroom Facility Damage & Maintenance Division</div>
        </div>
        <div class="text-end small">
            <div><strong>Generated:</strong> {{ $generatedAt }}</div>
            <div><strong>Report Type:</strong> {{ $title }}</div>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                @foreach($headers as $header)
                    <th>{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headers) }}" class="text-center text-muted">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4 pt-4 border-top d-flex justify-content-between text-muted small">
        <div>System Verified Document &bull; Generated from Official Facility Records</div>
        <div>Page 1 of 1</div>
    </div>
</body>
</html>
