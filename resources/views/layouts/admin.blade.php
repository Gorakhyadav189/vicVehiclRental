<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Admin Dashboard') | CarRental
    </title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f6f8;
            color: #202020;
        }

        a {
            text-decoration: none;
        }


        /* =================================
           ADMIN LAYOUT
        ================================= */

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }


        /* =================================
           SIDEBAR
        ================================= */

        .admin-sidebar {
            width: 250px;
            background: #202020;
            color: white;

            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;

            padding: 25px 15px;

            overflow-y: auto;
        }


        .admin-logo {
            padding: 5px 15px 30px;
            border-bottom: 1px solid #333;
            margin-bottom: 20px;
        }

        .admin-logo img {
            width: 135px;
        }


        .menu-title {
            color: #777;
            font-size: 10px;
            text-transform: uppercase;

            padding: 0 15px;
            margin-bottom: 10px;
        }


        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;

            gap: 13px;

            padding: 12px 15px;

            border-radius: 7px;

            color: #bbb;

            font-size: 12px;

            transition: .3s;
        }

        .sidebar-menu a i {
            width: 18px;
            text-align: center;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #f4512a;
            color: white;
        }


        /* =================================
           MAIN AREA
        ================================= */

        .admin-main {
            margin-left: 250px;

            width: calc(100% - 250px);

            min-height: 100vh;
        }


        /* =================================
           TOPBAR
        ================================= */

        .admin-topbar {
            height: 70px;

            background: white;

            border-bottom: 1px solid #eee;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 30px;
        }


        .page-title {
            font-size: 18px;
            font-weight: 600;
        }


        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }


        .notification {
            position: relative;

            width: 35px;
            height: 35px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #f5f5f5;

            color: #555;

            font-size: 14px;
        }


        .notification span {
            position: absolute;

            top: -2px;
            right: -2px;

            width: 15px;
            height: 15px;

            border-radius: 50%;

            background: #f4512a;

            color: white;

            font-size: 8px;

            display: flex;
            align-items: center;
            justify-content: center;
        }


        .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }


        .admin-avatar {
            width: 38px;
            height: 38px;

            border-radius: 50%;

            background: #f4512a;

            color: white;

            display: flex;
            align-items: center;
            justify-content: center;
        }


        .admin-profile-info strong {
            display: block;
            font-size: 11px;
        }

        .admin-profile-info span {
            color: #999;
            font-size: 9px;
        }


        /* =================================
           CONTENT
        ================================= */

        .admin-content {
            padding: 30px;
        }


        .welcome-section {
            margin-bottom: 25px;
        }

        .welcome-section h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .welcome-section p {
            color: #888;
            font-size: 12px;
        }


        /* =================================
           STAT CARDS
        ================================= */

        .stats-grid {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 18px;

            margin-bottom: 25px;
        }


        .stat-card {
            background: white;

            border-radius: 10px;

            padding: 20px;

            border: 1px solid #eee;

            display: flex;

            align-items: center;

            justify-content: space-between;

            transition: .3s;
        }


        .stat-card:hover {
            transform: translateY(-3px);

            box-shadow:
                0 10px 25px rgba(0,0,0,.06);
        }


        .stat-info span {
            display: block;

            color: #999;

            font-size: 10px;

            margin-bottom: 6px;
        }


        .stat-info h2 {
            font-size: 24px;
        }


        .stat-info small {
            color: #22a06b;
            font-size: 9px;
        }


        .stat-icon {
            width: 45px;
            height: 45px;

            border-radius: 10px;

            display: flex;

            align-items: center;
            justify-content: center;

            background: #fff0eb;

            color: #f4512a;

            font-size: 18px;
        }


        /* =================================
           DASHBOARD GRID
        ================================= */

        .dashboard-grid {
            display: grid;

            grid-template-columns:
                2fr 1fr;

            gap: 20px;
        }


        .dashboard-card {
            background: white;

            border: 1px solid #eee;

            border-radius: 10px;

            padding: 22px;
        }


        .card-header {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 20px;
        }


        .card-header h3 {
            font-size: 14px;
        }


        .view-all {
            color: #f4512a;

            font-size: 10px;

            font-weight: 600;
        }


        /* =================================
           TABLE
        ================================= */

        .booking-table {
            width: 100%;

            border-collapse: collapse;
        }


        .booking-table th {
            text-align: left;

            color: #999;

            font-size: 9px;

            font-weight: 500;

            padding: 10px;

            border-bottom: 1px solid #eee;
        }


        .booking-table td {
            padding: 13px 10px;

            font-size: 10px;

            border-bottom: 1px solid #f2f2f2;
        }


        .customer {
            display: flex;
            align-items: center;
            gap: 8px;
        }


        .customer-avatar {
            width: 28px;
            height: 28px;

            border-radius: 50%;

            background: #eee;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 10px;
        }


        .customer-name {
            font-weight: 600;
        }


        .status {
            padding: 5px 9px;

            border-radius: 15px;

            font-size: 8px;

            font-weight: 600;
        }


        .status.confirmed {
            background: #e8f8ef;
            color: #159957;
        }

        .status.pending {
            background: #fff5db;
            color: #d99100;
        }

        .status.active {
            background: #e9f2ff;
            color: #2878d4;
        }


        /* =================================
           VEHICLE AVAILABILITY
        ================================= */

        .availability-item {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 20px;
        }


        .availability-info {
            display: flex;

            align-items: center;

            gap: 10px;
        }


        .availability-icon {
            width: 38px;
            height: 38px;

            border-radius: 8px;

            background: #fff0eb;

            color: #f4512a;

            display: flex;
            align-items: center;
            justify-content: center;
        }


        .availability-info strong {
            display: block;
            font-size: 11px;
        }

        .availability-info span {
            color: #999;
            font-size: 9px;
        }


        .availability-number {
            font-size: 18px;
            font-weight: 600;
        }


        /* =================================
           RESPONSIVE
        ================================= */

        @media(max-width: 1100px) {

            .stats-grid {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

        }


        @media(max-width: 700px) {

            .admin-sidebar {
                width: 70px;
            }

            .admin-logo {
                padding-left: 5px;
            }

            .admin-logo img {
                width: 45px;
                object-fit: cover;
                object-position: left;
            }

            .menu-title,
            .sidebar-menu a span {
                display: none;
            }

            .sidebar-menu a {
                justify-content: center;
            }

            .admin-main {
                margin-left: 70px;

                width: calc(100% - 70px);
            }

            .admin-topbar {
                padding: 0 15px;
            }

            .admin-content {
                padding: 20px 15px;
            }

        }


        @media(max-width: 500px) {

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .admin-profile-info {
                display: none;
            }

            .booking-table {
                min-width: 600px;
            }

            .dashboard-card {
                overflow-x: auto;
            }

        }

    </style>

</head>


<body>


<div class="admin-wrapper">


    <!-- =================================
         SIDEBAR
    ================================= -->

    <aside class="admin-sidebar">


        <div class="admin-logo">

            <img
                src="{{ asset('images/logo.png') }}"
                alt="CarRental"
            >

        </div>


        <div class="menu-title">
            Main Menu
        </div>


        <ul class="sidebar-menu">


            <li>

                <a href="{{ url('/admin') }}"
                   class="active">

                    <i class="fa-solid fa-chart-line"></i>

                    <span>
                        Dashboard
                    </span>

                </a>

            </li>


            <li>

                <a href="{{ route('admin.customers.index') }}">

                    <i class="fa-solid fa-users"></i>

                    <span>
                        Customers
                    </span>

                </a>

            </li>


            <li>

               <a href="{{ route('admin.vehicles.index') }}">
                    <i class="fa-solid fa-car"></i>

                    <span>
                        Vehicles
                    </span>

                </a>

            </li>


            <li>

                <a href="{{ route('admin.bookings.index') }}">

                    <i class="fa-solid fa-calendar-check"></i>

                    <span>
                        Bookings
                    </span>

                </a>

            </li>

            <li>

                <a href="{{ route('admin.coupons.index') }}">

                    <i class="fa-solid fa-ticket"></i>

                    <span>
                        Coupons
                    </span>

                </a>

            </li>

            <li>

                <a href="{{ route('admin.reviews.index') }}">

                    <i class="fa-solid fa-star"></i>

                    <span>
                        Reviews
                    </span>

                </a>

            </li>

            <li>

                <a href="{{ route('admin.payments.index') }}">

                    <i class="fa-solid fa-credit-card"></i>

                    <span>
                        Payments
                    </span>

                </a>

            </li>


            <li>

                <a href="{{ route('admin.reports.index') }}">

                    <i class="fa-solid fa-chart-pie"></i>

                    <span>
                        Reports
                    </span>

                </a>

            </li>


        </ul>


        <div class="menu-title"
             style="margin-top:25px;">

            Management

        </div>


        <ul class="sidebar-menu">


            <li>

                <a href="{{ route('admin.maintenances.index') }}">

                    <i class="fa-solid fa-screwdriver-wrench"></i>

                    <span>
                        Maintenance
                    </span>

                </a>

            </li>


            <li>

                <a href="#">

                    <i class="fa-solid fa-blog"></i>

                    <span>
                        Blog
                    </span>

                </a>

            </li>


            <li>

                <a href="#">

                    <i class="fa-solid fa-envelope"></i>

                    <span>
                        Messages
                    </span>

                </a>

            </li>


            <li>

                <a href="#">

                    <i class="fa-solid fa-gear"></i>

                    <span>
                        Settings
                    </span>

                </a>

            </li>


        </ul>


    </aside>



    <!-- =================================
         MAIN
    ================================= -->

    <main class="admin-main">


        <!-- TOPBAR -->

        <header class="admin-topbar">


            <div class="page-title">

                Dashboard

            </div>


            <div class="topbar-right">


                <div class="notification">

                    <i class="fa-solid fa-bell"></i>

                    <span>
                        3
                    </span>

                </div>


                <div class="admin-profile">

                    <div class="admin-avatar">

                        <i class="fa-solid fa-user"></i>

                    </div>


                    <div class="admin-profile-info">

                        <strong>
                            Admin
                        </strong>

                        <span>
                            Administrator
                        </span>

                    </div>

                </div>


            </div>


        </header>


        <!-- PAGE CONTENT -->

        <div class="admin-content">

            @yield('content')

        </div>


    </main>


</div>


</body>

</html>