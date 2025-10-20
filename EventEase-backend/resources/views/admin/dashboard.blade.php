<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EventEase Admin Dashboard</title>
    <style>
        body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    background-color: #f4f6f9;
    color: #2c3e50;
}

.container {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 80px;
    background-color: #fff;
    border-right: 1px solid #e0e0e0;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding-top: 20px;
    box-shadow: 2px 0 5px rgba(0, 0, 0, 0.02);
}

.sidebar a {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 50px;
    height: 50px;
    margin: 12px 0;
    border-radius: 12px;
    color: #7f8c8d;
    font-size: 1.3rem;
    text-decoration: none;
    transition: background-color 0.2s ease, color 0.2s ease;
}

.sidebar a:hover,
.sidebar a.active {
    background-color: #e3ebff;
    color: #2962ff;
}

/* Main Content */
.main-content {
    flex: 1;
    padding: 30px 40px;
}

.header {
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 30px;
    color: #2d3436;
}

/* Overview Cards */
.overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    transition: transform 0.2s ease-in-out;
    border-left: 4px solid #2962ff;
}

.card:hover {
    transform: translateY(-3px);
}

.card h2 {
    margin: 0;
    font-size: 1.6rem;
    color: #2962ff;
}

.card p {
    margin: 8px 0 0;
    color: #666;
}

/* Add Button */
.btn-add {
    display: inline-block;
    background-color: #2962ff;
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    transition: background-color 0.3s ease;
    margin-bottom: 20px;
}

.btn-add:hover {
    background-color: #0039cb;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
}

th, td {
    padding: 16px 20px;
    text-align: left;
    font-size: 0.95rem;
    color: #2c3e50;
}

th {
    background-color: #f0f2f5;
    font-weight: 600;
}

tr:nth-child(even) {
    background-color: #fafbfc;
}

tr:hover {
    background-color: #f4f8ff;
}

/* Status badges */
.status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-block;
    min-width: 90px;
    text-align: center;
    text-transform: capitalize;
}

.confirmed {
    background-color: #e0f7e9;
    color: #2e7d32;
}

.pending {
    background-color: #fff3cd;
    color: #ff9800;
}

.cancelled {
    background-color: #fdecea;
    color: #c62828;
}

/* Actions */
.actions a,
.actions button {
    border: none;
    background: none;
    cursor: pointer;
    font-size: 1.1rem;
    color: #555;
    transition: color 0.2s ease;
}

.actions a:hover,
.actions button:hover {
    color: #2962ff;
}

    </style>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <a href="/admin" class="active">🏠</a>
            <a href="{{ route('events.index') }}">📅</a>
            <a href="{{ route('attendees.index') }}">👥</a>
            <a href="{{ route('analytics.index') }}">📊</a>
            <a href="#">⚙️</a>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">EventEase Admin Dashboard</div>

            <!-- Overview Cards -->
            <div class="overview">
                <div class="card" id="attendees-card">
                    <h2 id="attendees-count">...</h2>
                    <p>Attendees</p>
                    <div class="loading-spinner" style="display: none;">⏳</div>
                </div>
                <div class="card" id="events-card">
                    <h2 id="upcoming-events-count">...</h2>
                    <p>Upcoming Events</p>
                    <div class="loading-spinner" style="display: none;">⏳</div>
                </div>
                <div class="card" id="tasks-card">
                    <h2 id="tasks-count">...</h2>
                    <p>Tasks</p>
                    <div class="loading-spinner" style="display: none;">⏳</div>
                </div>
                <div class="card" id="registrations-card">
                    <h2 id="registrations-count">...</h2>
                    <p>Registrations</p>
                    <div class="loading-spinner" style="display: none;">⏳</div>
                </div>
            </div>

            <!-- Manage Events Table -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <a href="{{ route('events.create') }}" class="btn-add">+ Add New Event</a>
                
                <!-- Search and Filter -->
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" id="search-input" placeholder="Search events..." style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; width: 200px;">
                    <select id="status-filter" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px;">
                        <option value="">All Status</option>
                        <option value="upcoming">Upcoming</option>
                        <option value="ongoing">Ongoing</option>
                        <option value="completed">Completed</option>
                    </select>
                    <button onclick="refreshEvents()" style="padding: 8px 12px; background: #2962ff; color: white; border: none; border-radius: 6px; cursor: pointer;">🔄 Refresh</button>
                </div>
            </div>
            
            <div id="events-table-container">
                <table id="events-table">
                <thead>
                    <tr>
                        <th onclick="sortTable('title')" style="cursor: pointer;">Event Name ↕️</th>
                        <th onclick="sortTable('start_time')" style="cursor: pointer;">Date ↕️</th>
                        <th onclick="sortTable('location')" style="cursor: pointer;">Location ↕️</th>
                        <th>Status</th>
                        <th>Attendees</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="events-tbody">
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 20px;">
                            <div id="table-loading">Loading events...</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Global variables for state management
        let currentSortBy = 'created_at';
        let currentSortOrder = 'desc';
        let currentPage = 1;
        let isLoading = false;

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            loadDashboardData();
            loadEventsData();
            
            // Set up real-time updates every 30 seconds
            setInterval(() => {
                loadDashboardData();
                loadEventsData();
            }, 30000);
            
            // Set up search and filter event listeners
            document.getElementById('search-input').addEventListener('input', debounce(loadEventsData, 500));
            document.getElementById('status-filter').addEventListener('change', loadEventsData);
        });

        // Load dashboard overview data
        async function loadDashboardData() {
            try {
                showLoadingSpinners();
                const response = await fetch('/api/dashboard/overview');
                const result = await response.json();
                
                if (result.success) {
                    const data = result.data;
                    
                    // Animate number changes
                    animateNumber('attendees-count', data.total_attendees);
                    animateNumber('upcoming-events-count', data.upcoming_events);
                    animateNumber('tasks-count', data.total_tasks);
                    animateNumber('registrations-count', data.total_registrations);
                } else {
                    console.error('Failed to load dashboard data:', result.error);
                }
            } catch (error) {
                console.error('Error loading dashboard data:', error);
            } finally {
                hideLoadingSpinners();
            }
        }

        // Load events data with filtering and sorting
        async function loadEventsData() {
            if (isLoading) return;
            
            isLoading = true;
            try {
                const searchTerm = document.getElementById('search-input').value;
                const statusFilter = document.getElementById('status-filter').value;
                
                const params = new URLSearchParams({
                    search: searchTerm,
                    status: statusFilter,
                    sort_by: currentSortBy,
                    sort_order: currentSortOrder,
                    page: currentPage,
                    per_page: 10
                });
                
                document.getElementById('table-loading').textContent = 'Loading events...';
                
                const response = await fetch(`/api/events/list?${params}`);
                const result = await response.json();
                
                if (result.success) {
                    renderEventsTable(result.data.events, result.data.pagination);
                } else {
                    console.error('Failed to load events:', result.error);
                    document.getElementById('events-tbody').innerHTML = 
                        '<tr><td colspan="6" style="text-align: center; color: red;">Failed to load events</td></tr>';
                }
            } catch (error) {
                console.error('Error loading events:', error);
                document.getElementById('events-tbody').innerHTML = 
                    '<tr><td colspan="6" style="text-align: center; color: red;">Error loading events</td></tr>';
            } finally {
                isLoading = false;
            }
        }

        // Render events table
        function renderEventsTable(events, pagination) {
            const tbody = document.getElementById('events-tbody');
            
            if (events.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No events found</td></tr>';
                return;
            }
            
            let html = '';
            events.forEach(event => {
                const statusClass = event.status === 'upcoming' ? 'pending' : 
                                  event.status === 'ongoing' ? 'confirmed' : 'cancelled';
                
                html += `
                    <tr>
                        <td>${event.title}</td>
                        <td>${event.date}</td>
                        <td>${event.location}</td>
                        <td><span class="status ${statusClass}">${event.status}</span></td>
                        <td>${event.attendees_count}</td>
                        <td class="actions">
                            <a href="/events/${event.id}/edit">✏️</a>
                            <button onclick="markEventCompleted(${event.id})" ${event.status === 'completed' ? 'disabled' : ''}>✅</button>
                            <button onclick="deleteEvent(${event.id})">❌</button>
                        </td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
        }

        // Sort table
        function sortTable(field) {
            if (currentSortBy === field) {
                currentSortOrder = currentSortOrder === 'asc' ? 'desc' : 'asc';
            } else {
                currentSortBy = field;
                currentSortOrder = 'asc';
            }
            currentPage = 1;
            loadEventsData();
        }

        // Refresh events
        function refreshEvents() {
            loadEventsData();
        }

        // Mark event as completed
        async function markEventCompleted(eventId) {
            if (!confirm('Are you sure you want to mark this event as completed?')) return;
            
            try {
                const response = await fetch(`/api/events/${eventId}/complete`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Event marked as completed successfully!');
                    loadEventsData();
                    loadDashboardData();
                } else {
                    alert('Failed to mark event as completed: ' + result.message);
                }
            } catch (error) {
                console.error('Error marking event as completed:', error);
                alert('Error marking event as completed');
            }
        }

        // Delete event
        async function deleteEvent(eventId) {
            if (!confirm('Are you sure you want to delete this event? This action cannot be undone.')) return;
            
            try {
                const response = await fetch(`/api/events/${eventId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (response.ok) {
                    alert('Event deleted successfully!');
                    loadEventsData();
                    loadDashboardData();
                } else {
                    alert('Failed to delete event');
                }
            } catch (error) {
                console.error('Error deleting event:', error);
                alert('Error deleting event');
            }
        }

        // Animate number changes
        function animateNumber(elementId, newValue) {
            const element = document.getElementById(elementId);
            const currentValue = parseInt(element.textContent.replace(/,/g, '')) || 0;
            
            if (currentValue === newValue) return;
            
            const duration = 1000;
            const startTime = performance.now();
            
            function updateNumber(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                const current = Math.round(currentValue + (newValue - currentValue) * progress);
                element.textContent = current.toLocaleString();
                
                if (progress < 1) {
                    requestAnimationFrame(updateNumber);
                }
            }
            
            requestAnimationFrame(updateNumber);
        }

        // Show/hide loading spinners
        function showLoadingSpinners() {
            document.querySelectorAll('.loading-spinner').forEach(spinner => {
                spinner.style.display = 'inline';
            });
        }

        function hideLoadingSpinners() {
            document.querySelectorAll('.loading-spinner').forEach(spinner => {
                spinner.style.display = 'none';
            });
        }

        // Debounce function for search
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // Pusher for real-time updates (if configured)
        try {
            Pusher.logToConsole = true;
            var pusher = new Pusher('{{ env("PUSHER_APP_KEY") }}', {
                cluster: '{{ env("PUSHER_APP_CLUSTER") }}'
            });
            var channel = pusher.subscribe('events');
            channel.bind('App\\Events\\NewEventCreated', function(data) {
                alert('A new event has been created: ' + data.event.title);
                loadEventsData();
                loadDashboardData();
            });
        } catch (error) {
            console.log('Pusher not configured, using polling instead');
        }
    </script>
</body>
</html>
