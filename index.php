<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrackkarStore - Premium Habit Tracker</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar glass-panel">
            <div class="logo">
                <i class="fa-solid fa-gamepad"></i>
                <h2>Trackkar<span>Store</span></h2>
            </div>
            
            <nav class="main-nav">
                <a href="#" class="nav-item active" data-target="dashboard">
                    <i class="fa-solid fa-chart-line"></i> Dashboard
                </a>
                <a href="#" class="nav-item" data-target="manage">
                    <i class="fa-solid fa-list-check"></i> Manage Habits
                </a>
                <a href="#" class="nav-item" data-target="settings">
                    <i class="fa-solid fa-gear"></i> Settings
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <div class="quote">
                    <p>"You do not rise to the level of your goals. You fall to the level of your systems."</p>
                    <span>— James Clear</span>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-header">
                <div>
                    <h1 id="page-title">Dashboard</h1>
                    <p class="subtitle" id="current-date">Today is ...</p>
                </div>
                <div class="user-profile">
                    <div class="avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>
                </div>
            </header>

            <div class="content-area">
                <!-- Dashboard View -->
                <div id="view-dashboard" class="view-section active">
                    <!-- Stats Overview -->
                    <div class="stats-grid">
                        <div class="stat-card glass-panel">
                            <div class="stat-icon" style="color: #4CAF50;"><i class="fa-solid fa-fire"></i></div>
                            <div class="stat-details">
                                <h3>Total Streaks</h3>
                                <p id="total-streaks">0</p>
                            </div>
                        </div>
                        <div class="stat-card glass-panel">
                            <div class="stat-icon" style="color: #448AFF;"><i class="fa-solid fa-chart-pie"></i></div>
                            <div class="stat-details">
                                <h3>Completion Rate</h3>
                                <p id="completion-rate">0%</p>
                            </div>
                        </div>
                        <div class="stat-card glass-panel">
                            <div class="stat-icon" style="color: #FF9800;"><i class="fa-solid fa-layer-group"></i></div>
                            <div class="stat-details">
                                <h3>Active Habits</h3>
                                <p id="active-habits-count">0</p>
                            </div>
                        </div>
                    </div>

                    <!-- Habits Tracker Grid -->
                    <div class="tracker-container glass-panel mt-4">
                        <div class="tracker-header">
                            <h3>Weekly Overview</h3>
                            <div class="week-navigation">
                                <button id="prev-week" class="btn-icon"><i class="fa-solid fa-chevron-left"></i></button>
                                <span id="week-label">Current Week</span>
                                <button id="next-week" class="btn-icon"><i class="fa-solid fa-chevron-right"></i></button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="tracker-table" id="tracker-table">
                                <thead>
                                    <tr id="tracker-dates">
                                        <!-- Populated by JS -->
                                    </tr>
                                </thead>
                                <tbody id="tracker-body">
                                    <!-- Populated by JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Charts Area -->
                    <div class="charts-grid mt-4">
                        <div class="chart-card glass-panel">
                            <h3>Monthly Progress</h3>
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Manage Habits View -->
                <div id="view-manage" class="view-section" style="display: none;">
                    <div class="glass-panel">
                        <div class="flex-between">
                            <h3>Your Habits</h3>
                            <button class="btn btn-primary" onclick="openAddModal()">
                                <i class="fa-solid fa-plus"></i> Add Habit
                            </button>
                        </div>
                        <div class="habits-list mt-4" id="manage-habits-list">
                            <!-- Populated by JS -->
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Habit Modal -->
    <div class="modal-overlay" id="add-modal">
        <div class="modal glass-panel">
            <div class="modal-header">
                <h3>Add New Habit</h3>
                <button class="btn-icon" onclick="closeAddModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="modal-body">
                <form id="add-habit-form">
                    <div class="form-group">
                        <label>Habit Name</label>
                        <input type="text" id="habit-name" required placeholder="e.g., Read 10 Pages, No Porn, Sleep">
                    </div>
                    <div class="form-group">
                        <label>Tracking Type</label>
                        <select id="habit-type">
                            <option value="boolean">Yes / No (Checkmark)</option>
                            <option value="number">Numeric Value (e.g., Hours, Liters)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Color Tag</label>
                        <input type="color" id="habit-color" value="#448AFF">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-2">Save Habit</button>
                </form>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
