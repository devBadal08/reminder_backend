<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Reminder App</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --brown: #914B31;
            --brown-dark: #783C27;
            --brown-light: #A85D40;
            --cream: #F7F4EF;
            --cream-dark: #EDE3DA;
            --beige: #E8D5C7;
            --white: #FFFFFF;
            --text: #292A38;
            --muted: #777681;
            --green: #62846B;
            --green-light: #E7F0E9;
            --orange: #B87950;
            --orange-light: #F5E8DD;
            --purple: #77708E;
            --purple-light: #ECEAF2;
            --blue: #637D91;
            --blue-light: #E7EDF1;
            --border: rgba(145, 75, 49, 0.10);
            --shadow:
                0 10px 30px rgba(75, 43, 30, 0.07);
            --shadow-hover:
                0 15px 35px rgba(75, 43, 30, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* =========================================
        USER REGISTRATION CHART
        ========================================= */
        .chart-card {
            background: var(--white);
            border-radius: 22px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 28px;
            margin-top: 22px;
        }

        .chart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .chart-title {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 600;
            color: var(--text);
        }

        .chart-description {
            font-size: 13px;
            color: var(--muted);
            margin-top: 4px;
        }

        .chart-wrapper {
            position: relative;
            width: 100%;
            height: 330px;
        }

        @media (max-width: 700px) {
            .chart-card {
                padding: 20px;
            }
            .chart-wrapper {
                height: 260px;
            }
            .chart-title {
                font-size: 22px;
            }
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(
                    circle at 90% 0%,
                    rgba(232, 213, 199, 0.45),
                    transparent 28%
                ),
                var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        /* =========================================
           NAVBAR
        ========================================= */
        .navbar {
            height: 76px;
            background: rgba(255,255,255,0.92);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(12px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: var(--brown);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow:
                0 7px 18px rgba(145,75,49,0.20);
        }

        .brand-icon svg {
            width: 22px;
            height: 22px;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 600;
            color: var(--brown);
            letter-spacing: -0.5px;
        }

        /* USER */
        .user-area {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }

        .user-role {
            font-size: 12px;
            color: var(--muted);
            margin-top: 2px;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--brown);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
        }

        /* =========================================
           MAIN CONTAINER
        ========================================= */
        .container {
            width: 100%;
            max-width: 1240px;
            margin: 0 auto;
            padding: 42px 32px 60px;
        }

        /* =========================================
           WELCOME HEADER
        ========================================= */
        .welcome-card {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(
                    135deg,
                    #E9D9CE 0%,
                    #F1E5DC 55%,
                    #E4D0C3 100%
                );
            border-radius: 26px;
            padding: 34px 38px;
            margin-bottom: 30px;
            min-height: 190px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow);
        }

        .welcome-card::before {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(145,75,49,0.12);
            border-radius: 50%;
            right: -80px;
            top: -150px;
        }

        .welcome-card::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border: 1px solid rgba(145,75,49,0.10);
            border-radius: 50%;
            right: 90px;
            bottom: -130px;
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .small-label {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--brown);
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .welcome-title {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 600;
            color: var(--brown);
            line-height: 1.2;
        }

        .welcome-description {
            margin-top: 9px;
            font-size: 14px;
            color: #6E6260;
        }

        .welcome-bell {
            position: relative;
            z-index: 2;
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: rgba(145,75,49,0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 50px;
        }

        .welcome-bell-inner {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: var(--brown);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow:
                0 10px 25px rgba(145,75,49,0.20);
        }

        .welcome-bell svg {
            width: 35px;
            height: 35px;
        }

        /* =========================================
           SECTION HEADER
        ========================================= */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 600;
            color: var(--text);
        }

        .section-description {
            font-size: 13px;
            color: var(--muted);
            margin-top: 3px;
        }

        /* =========================================
           STATS
        ========================================= */
        .stats-grid {
            display: grid;
            grid-template-columns: minmax(280px, 380px);
            gap: 18px;
            margin-bottom: 0;
        }

        .stat-card {
            background: var(--white);
            border-radius: 22px;
            padding: 22px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon svg {
            width: 22px;
            height: 22px;
        }

        .users-icon {
            background: var(--orange-light);
            color: var(--orange);
        }

        .reminders-icon {
            background: var(--green-light);
            color: var(--green);
        }

        .today-icon {
            background: var(--purple-light);
            color: var(--purple);
        }

        .pending-icon {
            background: var(--blue-light);
            color: var(--blue);
        }

        .stat-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
        }

        .stat-value {
            font-size: 34px;
            line-height: 1;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -1px;
        }

        .stat-footer {
            margin-top: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--muted);
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
        }

        /* =========================================
           LOWER GRID
        ========================================= */
        .content-grid {
            display: grid;
            grid-template-columns:
                1.65fr
                1fr;
            gap: 22px;
        }

        .panel {
            background: var(--white);
            border-radius: 22px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 25px;
        }

        /* =========================================
           RECENT REMINDERS
        ========================================= */
        .reminder-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .reminder-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            background: #FBF9F7;
            border-radius: 15px;
            border: 1px solid rgba(145,75,49,0.07);
        }

        .reminder-left {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .reminder-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: var(--cream-dark);
            color: var(--brown);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .reminder-icon svg {
            width: 20px;
            height: 20px;
        }

        .reminder-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }

        .reminder-date {
            font-size: 12px;
            color: var(--muted);
            margin-top: 3px;
        }

        .reminder-status {
            padding: 6px 10px;
            border-radius: 999px;
            background: var(--green-light);
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
        }

        /* =========================================
           QUICK ACTIONS
        ========================================= */
        .actions {
            display: grid;
            grid-template-columns:
                repeat(2, 1fr);
            gap: 12px;
        }

        .action {
            border: 1px solid rgba(145,75,49,0.10);
            background: #FBF9F7;
            border-radius: 16px;
            padding: 18px;
            text-decoration: none;
            color: var(--text);
            transition: 0.2s ease;
        }

        .action:hover {
            background: var(--brown);
            color: white;
            transform: translateY(-2px);
        }

        .action-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--cream-dark);
            color: var(--brown);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .action:hover .action-icon {
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .action-title {
            font-size: 13px;
            font-weight: 700;
        }

        .action-description {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .action:hover .action-description {
            color: rgba(255,255,255,0.75);
        }
        /* =========================================
           RESPONSIVE
        ========================================= */
        @media (max-width: 1000px) {
            .stats-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 0 20px;
            }
            .user-name,
            .user-role {
                display: none;
            }
            .container {
                padding: 25px 18px 45px;
            }
            .welcome-card {
                padding: 28px;
                min-height: 210px;
            }
            .welcome-title {
                font-size: 29px;
            }
            .welcome-bell {
                width: 85px;
                height: 85px;
                margin-right: 0;
            }
            .welcome-bell-inner {
                width: 60px;
                height: 60px;
            }
            .stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }
            .stat-card {
                padding: 17px;
            }
            .stat-value {
                font-size: 28px;
            }
            .stat-icon {
                width: 42px;
                height: 42px;
            }
        }

        @media (max-width: 480px) {
            .brand-title {
                font-size: 21px;
            }
            .welcome-bell {
                display: none;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .actions {
                grid-template-columns: 1fr;
            }
        }

        /* ==============================
        RECENT USERS
        ============================== */
        .recent-users-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 28px;
            margin-top: 24px;
            box-shadow: 0 10px 30px rgba(41, 42, 56, 0.06);
        }

        .recent-users-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .recent-users-title {
            margin: 0;
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            color: #292A38;
        }

        .recent-users-description {
            margin: 6px 0 0;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: #777681;
        }

        .view-all-users {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            border-radius: 12px;
            background: #914B31;
            color: #ffffff;
            text-decoration: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s ease;
        }

        .view-all-users:hover {
            opacity: 0.9;
        }

        .users-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
            font-family: 'DM Sans', sans-serif;
        }

        .users-table th {
            padding: 13px 14px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: #777681;
            background: #F7F4EF;
            border-bottom: 1px solid #E8D5C7;
        }

        .users-table td {
            padding: 16px 14px;
            font-size: 13px;
            color: #292A38;
            border-bottom: 1px solid #F0ECE7;
        }

        .users-table tbody tr:last-child td {
            border-bottom: none;
        }

        .user-name {
            font-weight: 700;
            color: #292A38;
        }

        .no-users {
            text-align: center !important;
            padding: 30px !important;
            color: #777681 !important;
        }

        /*DASHBOARD OVERVIEW */
        .dashboard-overview-grid {
            display: grid;
            grid-template-columns: 300px minmax(0, 1fr);
            gap: 24px;
            align-items: stretch;
            margin-bottom: 24px;
        }

        /* Total Users card */
        .dashboard-overview-grid .stat-card {
            height: 100%;
        }

        /* Registration chart */
        .dashboard-overview-grid .chart-card {
            height: 100%;
            margin: 0;
        }

        /* Keep chart height controlled */
        .dashboard-overview-grid .chart-wrapper {
            height: 260px;
        }
    </style>
</head>
<body>

<!-- =========================================
     NAVBAR
========================================= -->
<header class="navbar">
    <div class="brand">
        <div class="brand-icon">
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round">
                <path
                    d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9">
                </path>
                <path
                    d="M13.73 21a2 2 0 0 1-3.46 0">
                </path>
            </svg>
        </div>
        <span class="brand-title">
            Reminder
        </span>
    </div>
    <div class="user-area">
        <div>
            <div class="user-name">
                Admin
            </div>
            <div class="user-role">
                Administrator
            </div>
        </div>
        <div class="user-avatar">
            A
        </div>
    </div>
</header>

<!-- =========================================
     MAIN
========================================= -->

<main class="container">
    <!-- WELCOME -->
    <section class="welcome-card">
        <div class="welcome-content">
            <div class="small-label">
                Dashboard
            </div>
            <h1 class="welcome-title">
                Welcome back, Admin 👋
            </h1>
            <p class="welcome-description">
                Here's what's happening with your Reminder application today.
            </p>
        </div>

        <div class="welcome-bell">
            <div class="welcome-bell-inner">
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
            </div>
        </div>
    </section>


    <!-- OVERVIEW -->
    <div class="dashboard-overview-grid">
        <!-- ONLY TOTAL USERS -->
        <section class="stats-grid">
            <div>
                <h2 class="section-title">
                    Overview
                </h2>
                <p class="section-description">
                    A quick look at your application.
                </p>
            </div>
            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-label">
                        Total Users
                    </div>
                    <div class="stat-icon users-icon">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                </div>
                <div class="stat-value">
                    {{ $totalUsers }}
                </div>
                <div class="stat-footer">
                    <span class="status-dot"></span>
                    <span>
                        Registered accounts
                    </span>
                </div>
            </div>
        </section>

        <!-- USER REGISTRATION TREND -->
        <section class="chart-card">

            <div class="chart-header">

                <div>
                    <h2 class="chart-title">
                        User Registrations
                    </h2>

                    <p class="chart-description">
                        New user registrations over the last 6 months.
                    </p>
                </div>

            </div>

            <div class="chart-wrapper">
                <canvas id="registrationChart"></canvas>
            </div>

        </section>
    </div>

    <!-- RECENT USERS -->
    <section class="recent-users-card">

        <div class="recent-users-header">

            <div>
                <h2 class="recent-users-title">
                    Recent Users
                </h2>

                <p class="recent-users-description">
                    Latest users who registered on the platform.
                </p>
            </div>

            <a href="{{ url('/admin/users') }}" class="view-all-users">
                View All Users
            </a>

        </div>

        <div class="users-table-wrapper">

            <table class="users-table">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Registered</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($recentUsers as $user)

                        <tr>

                            <td>
                                <div class="user-name">
                                    {{ $user->name ?? 'N/A' }}
                                </div>
                            </td>

                            <td>
                                {{ $user->email ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $user->phone ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $user->created_at?->format('d M Y') ?? 'N/A' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="no-users">
                                No users registered yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>
</main>

<script>
    const registrationData = @json($registrationTrend);
    const labels = registrationData.map(item => item.month);
    const totals = registrationData.map(item => item.total);
    const ctx = document
        .getElementById('registrationChart')
        .getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'New Users',
                data: totals,
                borderColor: '#914B31',
                backgroundColor: 'rgba(145, 75, 49, 0.10)',
                borderWidth: 3,
                pointBackgroundColor: '#914B31',
                pointBorderColor: '#FFFFFF',
                pointBorderWidth: 3,
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#292A38',
                    titleColor: '#FFFFFF',
                    bodyColor: '#FFFFFF',
                    padding: 12,
                    cornerRadius: 10,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' new users';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    border: {
                        display: false
                    },
                    ticks: {
                        color: '#777681',
                        font: {
                            family: 'DM Sans',
                            size: 12
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: '#777681',
                        font: {
                            family: 'DM Sans',
                            size: 12
                        }
                    },
                    grid: {
                        color: 'rgba(145, 75, 49, 0.08)'
                    },
                    border: {
                        display: false
                    }
                }
            }
        }
    });
</script>

</body>
</html>
