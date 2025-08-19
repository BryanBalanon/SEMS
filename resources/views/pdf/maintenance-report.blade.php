<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
            color: #666;
        }
        .filters {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .filters h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #333;
        }
        .filters p {
            margin: 2px 0;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 10px;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>University of Baguio - Physical Education Office</p>
        <p>Generated on: {{ $generated_at }}</p>
    </div>

    @if(!empty($filters))
    <div class="filters">
        <h3>Applied Filters:</h3>
        @if(isset($filters['equipment']) && $filters['equipment'])
            <p><strong>Equipment:</strong> {{ $filters['equipment'] }}</p>
        @endif
        @if(isset($filters['maintenance_type']) && $filters['maintenance_type'])
            <p><strong>Maintenance Type:</strong> {{ ucfirst($filters['maintenance_type']) }}</p>
        @endif
        @if(isset($filters['date_from']) && $filters['date_from'])
            <p><strong>Date From:</strong> {{ $filters['date_from'] }}</p>
        @endif
        @if(isset($filters['date_to']) && $filters['date_to'])
            <p><strong>Date To:</strong> {{ $filters['date_to'] }}</p>
        @endif
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Equipment</th>
                <th>Category</th>
                <th>Maintenance Type</th>
                <th>Description</th>
                <th>Performed By</th>
                <th>Maintenance Date</th>
                <th>Cost</th>
                <th>Next Maintenance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($maintenanceRecords as $record)
            <tr>
                <td>{{ $record->equipment->name }}</td>
                <td>{{ $record->equipment->category->name }}</td>
                <td>{{ ucfirst($record->maintenance_type) }}</td>
                <td>{{ Str::limit($record->description, 40) }}</td>
                <td>{{ $record->performed_by }}</td>
                <td>{{ $record->maintenance_date->format('M d, Y') }}</td>
                <td>₱{{ number_format($record->cost ?? 0, 2) }}</td>
                <td>{{ $record->next_maintenance_date ? $record->next_maintenance_date->format('M d, Y') : 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Total Records: {{ $maintenanceRecords->count() }}</p>
        <p>This report was generated automatically by the SEMS system.</p>
    </div>
</body>
</html>
