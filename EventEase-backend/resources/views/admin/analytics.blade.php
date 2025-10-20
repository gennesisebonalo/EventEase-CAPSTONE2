<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>EventEase Analytics</title>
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
            overflow-y: auto;
        }
        .header {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 6px;
        }
        .subheader {
            color: #666;
            margin-bottom: 24px;
        }
        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            text-align: center;
        }
        .card h5 {
            margin: 0;
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }
        .card h3 {
            margin: 0;
        }
        .text-primary { color: #004080; }
        .text-success { color: #2e7d32; }
        .text-warning { color: #ef6c00; }
        .text-danger { color: #c62828; }
        /* Chart Container */
        .chart-container {
            margin-top: 40px;
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .chart-container h5 {
            margin-bottom: 16px;
            color: #444;
        }
        canvas {
            width: 100% !important;
            height: 300px !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <a href="/admin">🏠</a>
            <a href="{{ route('events.index') }}">📅</a>
            <a href="{{ route('attendees.index') }}">👥</a>
            <a href="{{ route('analytics.index') }}" class="active">📊</a>
            <a href="#">⚙️</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">📊 Analytics Overview</div>
            <div class="subheader">Real-time event statistics and insights</div>

            <div class="cards-grid">
                <div class="card">
                    <h5>Total Events</h5>
                    <h3 class="text-primary">45</h3>
                </div>
                <div class="card">
                    <h5>Total Attendees</h5>
                    <h3 class="text-success">1,230</h3>
                </div>
                <div class="card">
                    <h5>Ongoing Events</h5>
                    <h3 class="text-warning">5</h3>
                </div>
                <div class="card">
                    <h5>Feedback Score</h5>
                    <h3 class="text-danger">4.8 ⭐</h3>
                </div>
            </div>

            <div class="chart-container">
                <h5>Event Attendance Trends</h5>
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('attendanceChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Attendees',
                    data: [200, 300, 500, 450, 700, 650],
                    borderColor: 'rgb(54, 162, 235)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>
