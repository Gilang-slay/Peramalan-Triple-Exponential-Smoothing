<!-- Bootstrap CSS -->
<link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/bootstrap-datepicker/css/bootstrap-datepicker.min.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/datatables/datatables.min.css') }}">

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
        --primary-color: #FAC900;
        --secondary-color: #2c3e50;
        --text-dark: #2c3e50;
        --text-light: #7f8c8d;
        --border-color: #ecf0f1;
        --transition: all 0.3s ease;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* ======================== NAVBAR ======================== */
    .navbar {
        background-color: var(--primary-color) !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        position: relative;
        z-index: 999;
    }

    .navbar .nav-link {
        color: var(--text-dark) !important;
        font-weight: 500;
        transition: var(--transition);
        margin: 0 5px;
    }

    .navbar .nav-link:hover {
        color: #fff !important;
    }

    .navbar .nav-link.active {
        color: #fff !important;
        background-color: rgba(0, 0, 0, 0.1);
        border-radius: 4px;
    }

    /* ======================== SIDEBAR ======================== */
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        width: 280px;
        height: 100vh;
        background: linear-gradient(135deg, var(--secondary-color) 0%, #34495e 100%);
        color: #fff;
        padding: 20px 0;
        overflow-y: auto;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.15);
        z-index: 1000;
        transition: var(--transition);
    }

    /* Sidebar Header */
    .sidebar-header {
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        margin-bottom: 20px;
    }

    .sidebar-logo {
        width: 45px;
        height: 45px;
        border-radius: 8px;
        object-fit: contain;
    }

    .sidebar-title {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: var(--primary-color);
    }

    /* Sidebar Navigation */
    .sidebar-nav {
        padding: 0 10px;
    }

    .sidebar-nav .nav-item {
        margin-bottom: 5px;
    }

    .sidebar-nav .nav-link {
        color: rgba(255, 255, 255, 0.8);
        padding: 12px 15px;
        border-radius: 8px;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
        position: relative;
    }

    .sidebar-nav .nav-link:hover {
        color: #fff;
        background-color: rgba(255, 255, 255, 0.1);
        transform: translateX(5px);
    }

    .sidebar-nav .nav-link.active {
        background-color: var(--primary-color);
        color: var(--secondary-color);
        box-shadow: 0 4px 12px rgba(250, 201, 0, 0.3);
        font-weight: 600;
    }

    .sidebar-nav .nav-link.active::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
        background-color: var(--primary-color);
        border-radius: 0 4px 4px 0;
    }

    /* Icons - Using Font Awesome */
    .nav-icon {
        flex-shrink: 0;
    }

    .sidebar-divider {
        border-color: rgba(255, 255, 255, 0.1);
        margin: 15px 0;
    }

    .logout-link {
        color: #ff6b6b !important;
    }

    .logout-link:hover {
        background-color: rgba(255, 107, 107, 0.15) !important;
        color: #ff8787 !important;
    }

    /* Sidebar Footer */
    .sidebar-footer {
        position: absolute;
        bottom: 20px;
        left: 0;
        right: 0;
        padding: 0 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 20px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 45px;
        height: 45px;
        background-color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--secondary-color);
        flex-shrink: 0;
    }

    .user-details {
        flex: 1;
        min-width: 0;
    }

    .user-name {
        margin: 0;
        font-size: 14px;
        font-weight: 600;
        color: #fff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-role {
        margin: 2px 0 0 0;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.7);
    }

    /* Sidebar Toggler */
    .sidebar-toggler {
        display: none;
        position: fixed;
        top: 15px;
        left: 15px;
        z-index: 1001;
        background-color: var(--primary-color);
        border: none;
        padding: 8px 12px;
        border-radius: 6px;
        cursor: pointer;
        color: var(--secondary-color);
        font-size: 18px;
        transition: var(--transition);
        font-weight: bold;
    }

    .sidebar-toggler:hover {
        background-color: #f5b800;
        transform: scale(1.1);
    }

    /* ======================== MAIN CONTENT LAYOUT ======================== */
    body.sidebar-active {
        margin-left: 280px;
    }

    .main-content {
        margin-left: 280px;
        transition: var(--transition);
        min-height: 100vh;
        padding-top: 20px;
    }

    /* ======================== RESPONSIVE ======================== */
    @media (max-width: 992px) {
        .sidebar {
            margin-left: -280px;
        }

        .sidebar-toggler {
            display: block;
        }

        body.sidebar-active .sidebar {
            margin-left: 0;
        }

        .main-content {
            margin-left: 0;
        }

        body.sidebar-active .main-content {
            margin-left: 280px;
        }
    }

    @media (max-width: 576px) {
        .sidebar {
            width: 250px;
            margin-left: -250px;
        }

        .main-content {
            margin-left: 0;
        }

        body.sidebar-active .main-content {
            margin-left: 250px;
        }

        .sidebar-header {
            padding: 15px;
        }

        .sidebar-logo {
            width: 35px;
            height: 35px;
        }

        .sidebar-title {
            font-size: 16px;
        }
    }

    /* ======================== UTILITIES ======================== */
    .datepicker {
        padding-right: 20px !important;
    }

    .card {
        border: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        transition: var(--transition);
    }

    .card:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
    }

    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: var(--secondary-color);
        font-weight: 600;
    }

    .btn-primary:hover {
        background-color: #f5b800;
        border-color: #f5b800;
    }

    /* Scrollbar styling */
    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 3px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    /* Lucide Icons Global Styling */
    [data-lucide] {
        width: 18px;
        height: 18px;
        stroke-width: 2;
    }

    /* Icon sizes for buttons */
    .btn [data-lucide],
    button [data-lucide],
    a [data-lucide] {
        width: 16px;
        height: 16px;
    }
</style>
