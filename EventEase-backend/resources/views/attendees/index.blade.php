<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>EventEase Attendees</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f5f6fa;
            color: #333;
        }
        .container {
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar */
        .sidebar {
            width: 80px;
            background-color: white;
            border-right: 1px solid #ddd;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 20px;
        }
        .sidebar a {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 50px;
            height: 50px;
            margin: 10px 0;
            border-radius: 12px;
            color: #555;
            font-size: 1.2rem;
            text-decoration: none;
            transition: background 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #e0e7ff;
            color: #004080;
        }
        /* Main Content */
        .main-content {
            flex: 1;
            padding: 20px 30px;
        }
        .header {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        th, td {
            padding: 14px 16px;
            text-align: left;
        }
        th {
            background-color: #f1f3f5;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #fafafa;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <a href="/admin">🏠</a>
            <a href="{{ route('events.index') }}">📅</a>
            <a href="{{ route('attendees.index') }}" class="active">👥</a>
            <a href="{{ route('analytics.index') }}">📊</a>
            <a href="#">⚙️</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">Attendees</div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Event</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($attendees as $attendee)
                        <tr>
                            <td>{{ $attendee->id }}</td>
                            <td>{{ $attendee->name }}</td>
                            <td>{{ $attendee->email }}</td>
                            <td>{{ $attendee->event->title ?? 'N/A' }}</td>
                            <td>{{ $attendee->created_at->format('F d, Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
