<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Events - EventEase</title>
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
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .page-header h1 {
            margin: 0;
            font-size: 1.8rem;
        }
        .btn-add {
            background-color: #004080;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.95rem;
        }
        .btn-add:hover {
            background-color: #003366;
        }
        /* Filters */
        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .filters input, .filters select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.9rem;
        }
        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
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
        /* Status badges */
        .status {
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: bold;
            text-transform: capitalize;
        }
        .confirmed { background-color: #e6f4ea; color: #2e7d32; }
        .pending { background-color: #fff3e0; color: #ef6c00; }
        .cancelled { background-color: #fdecea; color: #c62828; }
        .upcoming { background-color: #dbe9ff; color: #2962ff; }
        .ongoing { background-color: #d4edda; color: #155724; }
        .past { background-color: #f8d7da; color: #721c24; }
        /* Actions */
        .actions a, .actions button {
            border: none;
            background: none;
            cursor: pointer;
            font-size: 1.1rem;
            margin-right: 8px;
        }
        /* Notifications */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            z-index: 1000;
            animation: slideIn 0.3s ease-out;
        }
        .notification.success {
            background-color: #4CAF50;
        }
        .notification.error {
            background-color: #F44336;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="notification success" id="notification">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="notification error" id="notification">
            {{ session('error') }}
        </div>
    @endif

    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <a href="/admin">🏠</a>
            <a href="{{ route('events.index') }}" class="active">📅</a>
            <a href="{{ route('attendees.index') }}">👥</a>
            <a href="{{ route('analytics.index') }}">📊</a>
            <a href="#">⚙️</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="page-header">
                <h1>Manage Events</h1>
                <a href="{{ route('events.create') }}" class="btn-add">+ Add New Event</a>
            </div>

            <form method="GET" action="{{ route('events.index') }}" class="filters">
                <input type="text" name="search" placeholder="Search by title" value="{{ request('search') }}">
                <select name="status">
                    <option value="">All Statuses</option>
                    <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                    <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="past" {{ request('status') == 'past' ? 'selected' : '' }}>Past</option>
                </select>
                <button type="submit" class="btn-add" style="background:#0066cc; padding: 8px 12px;">Filter</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Target Audience</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td>{{ $event->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->start_time)->format('F d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->end_time)->format('F d, Y') }}</td>
                            <td>{{ $event->venue->name ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $status = get_event_status($event->start_time, $event->end_time);
                                @endphp
                                <span class="status {{ strtolower($status) }}">{{ $status }}</span>
                            </td>
                            <td>{{ ucfirst(str_replace('_',' ', $event->target_audience ?? '')) }}</td>
                            <td>{{ strtoupper($event->course ?? '') }}</td>
                            <td class="actions">
                                <a href="{{ route('events.edit', $event->id) }}" title="Edit">✏️</a>
                                <form action="{{ route('events.destroy', $event->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete" onclick="return confirmDelete('{{ $event->title }}')">❌</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding: 20px;">No events found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Improved delete confirmation
        function confirmDelete(eventTitle) {
            return confirm(`Are you sure you want to delete "${eventTitle}"?\n\nThis action cannot be undone and will also delete all related notifications.`);
        }

        // Auto-hide notifications after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const notification = document.getElementById('notification');
            if (notification) {
                setTimeout(function() {
                    notification.style.animation = 'slideOut 0.3s ease-in';
                    setTimeout(function() {
                        notification.remove();
                    }, 300);
                }, 5000);
            }
        });

        // Add slideOut animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(100%); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
