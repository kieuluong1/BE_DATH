<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · DZ Homestay</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous"/>
    @stack('styles')
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #eef2ff;
            --accent: #06b6d4;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --bg: #0f172a;
            --surface: #1e293b;
            --surface2: #273449;
            --border: rgba(255,255,255,0.08);
            --text: #f1f5f9;
            --text-muted: #94a3b8;
            --radius: 14px;
            --shadow: 0 8px 32px rgba(0,0,0,0.35);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 240px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            box-shadow: 4px 0 24px rgba(0,0,0,0.2);
        }

        .sidebar-logo {
            padding: 24px 20px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid var(--border);
        }

        .sidebar-logo .logo-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            color: #fff;
            box-shadow: 0 4px 16px rgba(79,70,229,0.4);
        }

        .sidebar-logo .logo-text {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -0.3px;
            color: var(--text);
        }

        .sidebar-logo .logo-sub {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 400;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-section-title {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 10px 4px;
            margin-top: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 10px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-link i { width: 18px; text-align: center; font-size: 15px; }

        .nav-link:hover, .nav-link.active {
            background: rgba(79,70,229,0.15);
            color: #a5b4fc;
        }

        .nav-link.active {
            background: linear-gradient(90deg, rgba(79,70,229,0.25), rgba(6,182,212,0.1));
            color: #c7d2fe;
            box-shadow: inset 3px 0 0 var(--primary);
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--border);
        }

        .admin-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px;
            border-radius: 10px;
            background: var(--surface2);
        }

        .admin-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 14px;
            color: #fff;
        }

        .admin-name { font-size: 13px; font-weight: 600; color: var(--text); }
        .admin-role { font-size: 11px; color: var(--text-muted); }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            margin-top: 10px;
            padding: 9px 14px;
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.2);
            border-radius: 10px;
            color: #f87171;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(239,68,68,0.2);
            color: #fca5a5;
        }

        /* ── MAIN CONTENT ── */
        .main {
            margin-left: 240px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 90;
            backdrop-filter: blur(8px);
        }

        .page-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-title i {
            color: #818cf8;
        }

        .content {
            padding: 28px;
            flex: 1;
        }

        /* ── CARDS ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        .card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-body { padding: 20px 24px; }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 16px;
            border-radius: 10px;
            border: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #6366f1);
            color: #fff;
            box-shadow: 0 4px 14px rgba(79,70,229,0.35);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(79,70,229,0.5);
        }

        .btn-success {
            background: linear-gradient(135deg, #059669, var(--success));
            color: #fff;
            box-shadow: 0 4px 14px rgba(16,185,129,0.3);
        }

        .btn-danger {
            background: linear-gradient(135deg, #dc2626, var(--danger));
            color: #fff;
            box-shadow: 0 4px 14px rgba(239,68,68,0.3);
        }

        .btn-ghost {
            background: var(--surface2);
            color: var(--text-muted);
            border: 1px solid var(--border);
        }

        .btn-ghost:hover { color: var(--text); border-color: rgba(255,255,255,0.15); }

        .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }

        /* ── BADGE ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-success { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.25); }
        .badge-danger  { background: rgba(239,68,68,0.15);  color: #f87171; border: 1px solid rgba(239,68,68,0.25); }
        .badge-warning { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.25); }
        .badge-info    { background: rgba(6,182,212,0.15);  color: #22d3ee; border: 1px solid rgba(6,182,212,0.25); }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        thead tr { border-bottom: 1px solid var(--border); }

        th {
            padding: 13px 16px;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            white-space: nowrap;
            text-align: left;
        }

        td {
            padding: 13px 16px;
            font-size: 14px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            vertical-align: middle;
            color: var(--text);
        }

        tbody tr {
            transition: background 0.15s;
        }

        tbody tr:hover { background: rgba(255,255,255,0.03); }

        .room-img {
            width: 80px;
            height: 54px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--border);
        }

        .room-name { font-weight: 600; color: var(--text); }
        .room-type { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

        .price-main { font-weight: 700; color: #34d399; }
        .price-sale { font-size: 12px; color: var(--text-muted); text-decoration: line-through; }

        /* ── FORM ── */
        .form-group { margin-bottom: 18px; }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 7px;
        }

        input, select, textarea {
            width: 100%;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 14px;
            color: var(--text);
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,0.15);
        }

        input::placeholder, textarea::placeholder { color: #475569; }

        select option { background: #1e293b; }

        textarea { min-height: 120px; resize: vertical; }

        /* ── FILTER BAR ── */
        .filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: flex-end;
            margin-bottom: 20px;
        }

        .filter-bar input, .filter-bar select {
            min-width: 200px;
            width: auto;
            flex: 1;
        }

        /* ── ALERT ── */
        .alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .alert-success {
            background: rgba(16,185,129,0.12);
            border: 1px solid rgba(16,185,129,0.25);
            color: #6ee7b7;
        }

        .alert-danger {
            background: rgba(239,68,68,0.12);
            border: 1px solid rgba(239,68,68,0.25);
            color: #fca5a5;
        }

        /* ── TABS ── */
        .tabs {
            display: flex;
            gap: 6px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 24px;
        }

        .tab-btn {
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            background: transparent;
            border: none;
            border-bottom: 2px solid transparent;
            cursor: pointer;
            transition: all 0.2s;
            border-radius: 0;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .tab-btn:hover { color: var(--text); }

        .tab-btn.active {
            color: #818cf8;
            border-bottom-color: #818cf8;
        }

        .tab-panel { display: none; }
        .tab-panel.active { display: block; }

        /* ── GRID ── */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }

        @media (max-width: 900px) {
            .sidebar { width: 64px; }
            .sidebar-logo .logo-text, .sidebar-logo .logo-sub,
            .nav-link span, .admin-name, .admin-role,
            .nav-section-title, .btn-logout span { display: none; }
            .main { margin-left: 64px; }
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
        }

        /* ── STAR RATING ── */
        .star-rating { color: #fbbf24; font-size: 14px; }
        .star-rating .fa-star { margin-right: 2px; }
        .star-rating .fa-star-half-alt { margin-right: 2px; }

        /* ── REVIEW CARD ── */
        .review-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 16px;
            transition: border-color 0.2s;
        }
        .review-card:hover { border-color: rgba(255,255,255,0.15); }
        .review-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .review-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .review-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 14px;
            color: #fff;
        }
        .review-user-name { font-weight: 600; font-size: 14px; }
        .review-user-email { font-size: 12px; color: var(--text-muted); }
        .review-date { font-size: 12px; color: var(--text-muted); }
        .review-room {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            background: var(--surface2);
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 13px;
            color: var(--text-muted);
        }
        .review-room img {
            width: 32px; height: 24px;
            border-radius: 4px;
            object-fit: cover;
        }
        .review-content { font-size: 14px; line-height: 1.6; color: var(--text); }

        /* ── BOOKING CARD ── */
        .booking-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 16px;
        }
        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 14px;
        }
        .booking-code {
            font-family: monospace;
            font-weight: 700;
            font-size: 15px;
            color: #818cf8;
        }
        .booking-customer { font-weight: 600; }
        .booking-contact { font-size: 12px; color: var(--text-muted); }
        .booking-dates {
            display: flex;
            gap: 20px;
            padding: 12px;
            background: var(--surface2);
            border-radius: 8px;
            margin-bottom: 14px;
        }
        .booking-date-item { flex: 1; }
        .booking-date-label { font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
        .booking-date-value { font-weight: 600; font-size: 14px; margin-top: 2px; }
        .booking-amount { font-size: 18px; font-weight: 700; color: #34d399; }
        .booking-actions { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; }

        /* ── USER CARD ── */
        .user-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .user-avatar-lg {
            width: 48px; height: 48px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
        }
        .user-avatar-lg img {
            width: 100%; height: 100%;
            object-fit: cover;
        }
        .user-avatar-placeholder {
            width: 48px; height: 48px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: 18px;
            color: #fff;
        }
        .user-info { flex: 1; min-width: 0; }
        .user-name { font-weight: 700; font-size: 15px; }
        .user-email { font-size: 13px; color: var(--text-muted); }
        .user-phone { font-size: 12px; color: var(--text-muted); }
        .user-role-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .role-admin { background: rgba(239,68,68,0.15); color: #f87171; }
        .role-user { background: rgba(6,182,212,0.15); color: #22d3ee; }
        .user-actions { display: flex; gap: 8px; flex-wrap: wrap; }

        /* ── PAGINATION ── */
        .pagination { display: flex; gap: 6px; justify-content: center; margin-top: 24px; }
        .pagination a, .pagination span {
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 36px; height: 36px;
            padding: 0 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        .pagination a {
            background: var(--surface2);
            color: var(--text-muted);
            border: 1px solid var(--border);
        }
        .pagination a:hover { color: var(--text); border-color: rgba(255,255,255,0.15); }
        .pagination span {
            background: var(--primary);
            color: #fff;
        }

        /* ── LOADING ── */
        .loading-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15,23,42,0.7);
            display: flex; align-items: center; justify-content: center;
            z-index: 9999;
        }
        .spinner {
            width: 40px; height: 40px;
            border: 3px solid var(--surface2);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--text-muted);
        }
        .empty-state i { font-size: 48px; margin-bottom: 16px; opacity: 0.5; }
        .empty-state h3 { font-size: 18px; margin-bottom: 8px; color: var(--text); }
        .empty-state p { font-size: 14px; }

        /* ── FILTER ROW ── */
        .filter-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            align-items: flex-end;
        }
        .filter-item { flex: 1; min-width: 180px; }
        .filter-item label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 6px; display: block; }
        .filter-item input, .filter-item select {
            width: 100%;
            padding: 9px 12px;
            font-size: 13px;
        }

        /* ── STATUS COLORS ── */
        .status-cho_xac_nhan { background: rgba(245,158,11,0.15); color: #fbbf24; border: 1px solid rgba(245,158,11,0.3); padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .status-da_xac_nhan { background: rgba(6,182,212,0.15); color: #22d3ee; border: 1px solid rgba(6,182,212,0.3); padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .status-da_huy { background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.3); padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .status-hoan_thanh { background: rgba(16,185,129,0.15); color: #34d399; border: 1px solid rgba(16,185,129,0.3); padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .status-cho_thanh_toan { background: rgba(168,85,247,0.15); color: #c084fc; border: 1px solid rgba(168,85,247,0.3); padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    </style>
</head>
<body>
    @include('admin.partials.sidebar')
    <div class="main">
        @yield('content')
    </div>
</body>
</html>
