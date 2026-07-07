<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2 { color: #1e3a5f; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background: #1e3a5f; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
    </style>
</head>
<body>
    <h2>Agent Registrations Report</h2>
    <p>Generated: {{ $generatedAt }}</p>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Organization</th><th>Owner</th><th>Phone</th><th>CBE Account</th><th>Region</th><th>District</th><th>Status</th><th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->organization_name }}</td>
                <td>{{ $r->owner_name }}</td>
                <td>{{ $r->phone_number }}</td>
                <td>{{ $r->cbe_account_number }}</td>
                <td>{{ $r->region }}</td>
                <td>{{ $r->district }}</td>
                <td>{{ $r->status?->label() ?? $r->status }}</td>
                <td>{{ $r->registration_date?->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
