<style>
        /* =========================================================
           ROOT / RESET
        ========================================================= */

        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;

            --bg: #f6f7fb;
            --surface: #ffffff;

            --text: #172033;
            --muted: #697386;

            --line: #e7eaf0;

            --success: #059669;
            --danger: #dc2626;
            --warning: #d97706;

            --sidebar: #111827;

            --shadow: 0 10px 30px rgba(17, 24, 39, .07);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;

            font-family:
                Inter,
                ui-sans-serif,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;

            background: var(--bg);
            color: var(--text);

            line-height: 1.5;
        }

        button,
        input,
        select,
        textarea {
            font: inherit;
        }

        button {
            border: 0;
        }

        a {
            color: inherit;
        }

        h1 {
            margin-top: 0;
            font-size: 27px;
            letter-spacing: -.035em;
        }

        h2 {
            font-size: 19px;
            letter-spacing: -.02em;
        }

        h3 {
            margin-top: 0;
        }

        .muted {
            color: var(--muted);
        }

        .text-right {
            text-align: right;
        }

        .text-success {
            color: var(--success) !important;
        }

        .text-danger {
            color: var(--danger) !important;
        }


        /* =========================================================
           APPLICATION
        ========================================================= */

        .app-shell {
            min-height: 100vh;
        }


        /* =========================================================
           SIDEBAR
        ========================================================= */

        .sidebar {
            position: fixed;

            top: 0;
            bottom: 0;
            left: 0;

            width: 255px;

            padding: 24px 16px;

            display: flex;
            flex-direction: column;

            background:
                linear-gradient(
                    180deg,
                    #111827,
                    #182235
                );

            color: #fff;

            z-index: 30;
        }

        .brand {
            display: flex;
            align-items: center;

            gap: 12px;

            padding: 4px 10px 26px;

            text-decoration: none;
        }

        .brand-mark {
            width: 42px;
            height: 42px;

            display: grid;
            place-items: center;

            flex-shrink: 0;

            border-radius: 13px;

            background:
                linear-gradient(
                    135deg,
                    #6366f1,
                    #8b5cf6
                );

            font-size: 21px;

            box-shadow:
                0 8px 22px rgba(99, 102, 241, .33);
        }

        .brand strong {
            display: block;

            font-size: 17px;
        }

        .brand small {
            display: block;

            margin-top: 1px;

            color: #9ca3af;

            font-size: 11px;
        }

        .nav-label {
            padding: 7px 12px;

            color: #6b7280;

            font-size: 10px;
            font-weight: 800;

            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .nav-links {
            display: grid;

            gap: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;

            gap: 11px;

            width: 100%;

            padding: 11px 12px;

            border-radius: 10px;

            color: #b9c0cc;

            text-decoration: none;

            font-size: 14px;
            font-weight: 650;

            transition: .2s;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, .06);

            color: #fff;

            transform: translateX(2px);
        }

        .nav-link.active {
            background:
                linear-gradient(
                    90deg,
                    #4f46e5,
                    #6366f1
                );

            color: #fff;

            box-shadow:
                0 7px 18px rgba(0, 0, 0, .13);
        }

        .nav-icon {
            width: 22px;

            text-align: center;
        }

        .sidebar-bottom {
            margin-top: auto;

            padding-top: 14px;

            border-top:
                1px solid rgba(255, 255, 255, .07);
        }

        .sidebar-bottom form {
            margin: 0;
        }

        .logout-btn {
            width: 100%;

            background: transparent;

            cursor: pointer;

            text-align: left;
        }


        /* =========================================================
           MAIN CONTENT
        ========================================================= */

        .main {
            min-height: 100vh;

            margin-left: 255px;
        }

        .topbar {
            position: sticky;

            top: 0;

            height: 72px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 32px;

            background: rgba(255, 255, 255, .90);

            backdrop-filter: blur(12px);

            border-bottom: 1px solid var(--line);

            z-index: 20;
        }

        .topbar-left {
            display: flex;
            align-items: center;

            gap: 12px;
        }

        .top-title {
            font-weight: 800;
        }

        .user-chip {
            display: flex;
            align-items: center;

            gap: 10px;

            color: var(--muted);

            font-size: 13px;
        }

        .avatar {
            width: 35px;
            height: 35px;

            display: grid;
            place-items: center;

            border-radius: 50%;

            background: #eef2ff;

            color: var(--primary);

            font-weight: 800;
        }

        .mobile-menu {
            display: none;

            padding: 8px 10px;

            border-radius: 9px;

            background: #f3f4f6;

            cursor: pointer;
        }

        .container {
            width: calc(100% - 56px);
            max-width: 1450px;

            margin: 30px auto;
        }


        /* =========================================================
           PAGE HEADER
        ========================================================= */

        .page-head,
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 18px;

            margin-bottom: 22px;
        }

        .page-head h1,
        .page-head h2,
        .page-header h1,
        .page-header h2 {
            margin: 0;
        }

        .page-head p,
        .page-header p {
            margin: 5px 0 0;
        }

        .page-head > div:first-child,
        .page-header > div:first-child {
            min-width: 0;
        }


        /* =========================================================
           CARD
        ========================================================= */

        .card {
            margin-bottom: 20px;

            padding: 24px;

            background: var(--surface);

            border: 1px solid var(--line);
            border-radius: 16px;

            box-shadow: var(--shadow);
        }


        /* =========================================================
           BUTTONS
        ========================================================= */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 6px;

            padding: 9px 13px;

            background: var(--primary);

            color: #fff;

            border: 1px solid transparent;
            border-radius: 9px;

            text-decoration: none;

            cursor: pointer;

            font-size: 13px;
            font-weight: 700;

            box-shadow:
                0 3px 8px rgba(79, 70, 229, .13);

            transition:
                background .18s,
                transform .18s,
                border-color .18s;
        }

        .btn:hover {
            background: var(--primary-dark);

            transform: translateY(-1px);
        }

        .btn-success {
            background: var(--success);
        }

        .btn-success:hover {
            background: #047857;
        }

        .btn-danger {
            background: var(--danger);
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        .btn-warning {
            background: var(--warning);
        }

        .btn-warning:hover {
            background: #b45309;
        }

        .btn-secondary {
            background: #fff;

            color: #4b5563;

            border-color: #dfe3e8;

            box-shadow: none;
        }

        .btn-secondary:hover {
            background: #f8fafc;

            color: #111827;
        }

        .btn-sm {
            padding: 7px 11px;

            font-size: 12px;
        }


        /* =========================================================
           FORMS
        ========================================================= */

        label {
            display: block;

            margin-bottom: 5px;

            color: #374151;

            font-size: 13px;
            font-weight: 750;
        }

        input,
        select,
        textarea {
            width: 100%;

            margin: 0 0 16px;

            padding: 10px 12px;

            background: #fff;

            color: var(--text);

            border: 1px solid #dce1e8;
            border-radius: 9px;

            outline: none;

            transition:
                border-color .18s,
                box-shadow .18s;
        }

        textarea {
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #818cf8;

            box-shadow:
                0 0 0 3px rgba(99, 102, 241, .10);
        }

        .form-grid {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 0 18px;
        }

        .form-group {
            min-width: 0;
        }

        .form-actions {
            display: flex;
            align-items: center;

            gap: 10px;

            margin-top: 10px;
            padding-top: 20px;

            border-top: 1px solid var(--line);
        }

        .required {
            color: var(--danger);
        }

        .field-error {
            display: block;

            margin-top: -10px;
            margin-bottom: 12px;

            color: var(--danger);

            font-size: 11px;
            font-weight: 600;
        }

        .form-help {
            display: block;

            margin-top: -10px;
            margin-bottom: 12px;

            color: var(--muted);

            font-size: 11px;
        }

        .input-error {
            border-color: var(--danger) !important;
        }

        .input-error:focus {
            box-shadow:
                0 0 0 3px rgba(220, 38, 38, .10) !important;
        }


        /* =========================================================
           ALERTS
        ========================================================= */

        .alert {
            margin-bottom: 18px;

            padding: 12px 15px;

            background: #ecfdf5;

            color: #047857;

            border: 1px solid #a7f3d0;
            border-radius: 10px;

            font-size: 13px;
            font-weight: 600;
        }

        .alert ul {
            margin: 7px 0 0;

            padding-left: 20px;
        }

        .alert-error,
        .alert-danger {
            background: #fef2f2;

            color: #b91c1c;

            border-color: #fecaca;
        }

        .alert-success {
            background: #ecfdf5;

            color: #047857;

            border-color: #a7f3d0;
        }


        /* =========================================================
           TABLE
        ========================================================= */

        .table-wrap {
            width: 100%;

            overflow-x: auto;

            border: 1px solid var(--line);
            border-radius: 12px;
        }

        table,
        .data-table {
            width: 100%;

            border-collapse: collapse;

            background: #fff;
        }

        th,
        td {
            padding: 13px 14px;

            border-bottom: 1px solid #edf0f4;

            text-align: left;

            white-space: nowrap;

            font-size: 13px;
        }

        th {
            background: #f8fafc;

            color: #7a8494;

            font-size: 11px;
            font-weight: 800;

            letter-spacing: .055em;
            text-transform: uppercase;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:hover {
            background: #fafbff;
        }

        .actions,
        .table-actions {
            display: flex;
            align-items: center;

            gap: 6px;
        }

        .table-actions {
            justify-content: flex-end;
        }

        .actions form,
        .table-actions form {
            margin: 0;
        }


        /* =========================================================
           SEARCH
        ========================================================= */

        .search {
            display: flex;

            gap: 9px;

            margin-bottom: 18px;
        }

        .search input {
            margin: 0;
        }

        .search-form {
            display: flex;
            align-items: center;

            gap: 9px;

            flex: 1;
        }

        .search-input-wrap {
            position: relative;

            width: 100%;
            max-width: 500px;
        }

        .search-input-wrap input {
            margin: 0;

            padding-left: 39px;
        }

        .search-icon {
            position: absolute;

            top: 50%;
            left: 14px;

            transform: translateY(-50%);

            color: #94a3b8;

            pointer-events: none;
        }

        .record-count {
            color: var(--muted);

            font-size: 12px;
            font-weight: 700;

            white-space: nowrap;
        }

        .books-toolbar,
        .members-toolbar,
        .categories-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 20px;

            margin-bottom: 22px;
        }


        /* =========================================================
           BADGES / STATUS
        ========================================================= */

        .badge,
        .status-badge {
            display: inline-flex;
            align-items: center;

            gap: 4px;

            padding: 4px 9px;

            border-radius: 999px;

            background: #f3f4f6;

            color: #4b5563;

            font-size: 11px;
            font-weight: 800;
        }

        .badge-green,
        .status-available {
            background: #ecfdf5;

            color: #047857;
        }

        .badge-red,
        .status-unavailable {
            background: #fef2f2;

            color: #b91c1c;
        }

        .status-low {
            background: #fff7ed;

            color: #c2410c;
        }

        .status-borrowed {
            background: #eef2ff;

            color: #4338ca;
        }


        /* =========================================================
           BOOKS
        ========================================================= */

        .book-info {
            display: flex;
            align-items: center;

            gap: 12px;

            min-width: 190px;
        }

        .book-icon {
            width: 38px;
            height: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            background: #eff6ff;

            border-radius: 9px;

            font-size: 18px;
        }

        .book-info strong {
            display: block;

            color: #0f172a;

            font-size: 13px;
        }

        .book-info small {
            display: block;

            margin-top: 4px;

            color: #94a3b8;

            font-size: 11px;
        }

        .category-badge {
            display: inline-flex;

            padding: 5px 9px;

            background: #f1f5f9;

            color: #475569;

            border-radius: 999px;

            font-size: 11px;
            font-weight: 700;
        }

        .isbn {
            color: #64748b;

            font-family: monospace;

            font-size: 12px;
        }


        /* =========================================================
           MEMBERS
        ========================================================= */

        .member-cell {
            display: flex;
            align-items: center;

            gap: 12px;

            min-width: 180px;
        }

        .member-avatar {
            width: 40px;
            height: 40px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            background: #eef2ff;

            color: var(--primary);

            border-radius: 50%;

            font-size: 14px;
            font-weight: 800;
        }

        .member-cell strong {
            display: block;

            color: #0f172a;
        }

        .member-cell small {
            display: block;

            max-width: 220px;

            margin-top: 4px;

            color: #94a3b8;

            font-size: 11px;
        }

        .member-code {
            display: inline-block;

            padding: 5px 9px;

            background: #f1f5f9;

            color: #475569;

            border-radius: 6px;

            font-family: monospace;

            font-size: 12px;
            font-weight: 600;
        }

        .table-link {
            color: #2563eb;

            text-decoration: none;
        }

        .table-link:hover {
            text-decoration: underline;
        }


        /* =========================================================
           CATEGORIES
        ========================================================= */

        .category-form-card {
            max-width: 750px;
        }

        .category-cell {
            display: flex;
            align-items: center;

            gap: 12px;

            min-width: 180px;
        }

        .category-icon {
            width: 40px;
            height: 40px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            background: #f0fdf4;

            border-radius: 10px;

            font-size: 18px;
        }

        .category-cell strong {
            display: block;

            color: #0f172a;
        }

        .category-cell small {
            display: block;

            margin-top: 3px;

            color: #94a3b8;

            font-size: 11px;
        }

        .category-description {
            display: block;

            max-width: 450px;

            color: #64748b;

            line-height: 1.5;

            white-space: normal;
        }

        .book-count-badge {
            display: inline-flex;

            padding: 6px 10px;

            background: #eff6ff;

            color: #2563eb;

            border-radius: 999px;

            font-size: 11px;
            font-weight: 700;
        }


        /* =========================================================
           INFORMATION PANELS
        ========================================================= */

        .inventory-info,
        .member-info,
        .category-info {
            display: grid;

            gap: 15px;

            margin-top: 28px;
            padding: 18px;

            background: #f8fafc;

            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .inventory-info,
        .member-info {
            grid-template-columns:
                repeat(3, minmax(0, 1fr));
        }

        .category-info {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

        .inventory-info div,
        .member-info div,
        .category-info div {
            display: flex;
            flex-direction: column;

            gap: 5px;
        }

        .inventory-info span,
        .member-info span,
        .category-info span {
            color: #64748b;

            font-size: 12px;
            font-weight: 600;
        }

        .inventory-info strong,
        .member-info strong,
        .category-info strong {
            color: #0f172a;

            font-size: 17px;
        }

        .inventory-info strong {
            font-size: 22px;
        }


        /* =========================================================
           EMPTY STATE
        ========================================================= */

        .empty-state {
            padding: 45px 20px;

            text-align: center;
        }

        .empty-icon {
            margin-bottom: 12px;

            font-size: 38px;
        }

        .empty-state h3 {
            margin: 0 0 7px;

            color: var(--text);
        }

        .empty-state p {
            margin: 0 0 18px;

            color: var(--muted);
        }


        /* =========================================================
           DASHBOARD
        ========================================================= */

        .grid,
        .dashboard-stats {
            display: grid;

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 16px;

            margin-bottom: 24px;
        }

        .stat {
            position: relative;

            overflow: hidden;

            padding: 21px;
        }

        .stat::before {
            content: "";

            position: absolute;

            top: -28px;
            right: -24px;

            width: 80px;
            height: 80px;

            background: #eef2ff;

            border-radius: 50%;
        }

        .stat strong {
            display: block;

            margin-top: 8px;

            font-size: 31px;

            letter-spacing: -.04em;
        }

        .dashboard-stat {
            display: flex;
            align-items: center;

            gap: 16px;

            padding: 22px;
        }

        .stat-icon {
            width: 52px;
            height: 52px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 14px;

            font-size: 21px;
            font-weight: 800;
        }

        .stat-blue {
            background: #dbeafe;
            color: #2563eb;
        }

        .stat-green {
            background: #dcfce7;
            color: #15803d;
        }

        .stat-purple {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .stat-orange {
            background: #ffedd5;
            color: #c2410c;
        }

        .stat-red {
            background: #fee2e2;
            color: #dc2626;
        }

        .stat-cyan {
            background: #cffafe;
            color: #0e7490;
        }

        .stat-content span {
            display: block;

            margin-bottom: 4px;

            color: #64748b;

            font-size: 12px;
            font-weight: 700;
        }

        .stat-content strong {
            display: block;

            color: #0f172a;

            font-size: 28px;
            line-height: 1.1;
        }

        .stat-content small {
            display: block;

            margin-top: 5px;

            color: #94a3b8;

            font-size: 11px;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 20px;

            margin-bottom: 20px;
        }

        .section-header h2 {
            margin: 0;
        }

        .section-header p {
            margin: 5px 0 0;

            font-size: 12px;
        }

        .quick-actions-card {
            margin-bottom: 24px;
        }

        .quick-actions {
            display: grid;

            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            gap: 12px;
        }

        .quick-action {
            display: flex;
            align-items: center;

            gap: 12px;

            padding: 15px;

            color: inherit;

            border: 1px solid #e2e8f0;
            border-radius: 10px;

            text-decoration: none;

            transition: .15s;
        }

        .quick-action:hover {
            background: #f8fafc;

            border-color: #cbd5e1;

            transform: translateY(-1px);
        }

        .quick-action-icon {
            width: 38px;
            height: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            background: #eff6ff;

            border-radius: 9px;

            font-size: 17px;
        }

        .quick-action strong {
            display: block;

            font-size: 12px;
        }

        .quick-action small {
            display: block;

            margin-top: 3px;

            color: #94a3b8;

            font-size: 10px;
        }

        .dashboard-book {
            display: flex;
            align-items: center;

            gap: 10px;

            min-width: 160px;
        }

        .dashboard-book-icon {
            width: 32px;
            height: 32px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            background: #eff6ff;

            border-radius: 8px;
        }

        .overdue-date {
            color: var(--danger);

            font-weight: 700;
        }


        /* =========================================================
           PAGINATION
        ========================================================= */

        .pagination,
        .pagination-wrapper {
            margin-top: 20px;
        }

        nav[role="navigation"] {
            margin-top: 18px;
        }


        /* =========================================================
           LOGIN
        ========================================================= */

        .guest-container {
            width: 100%;
        }

        .login-page {
            min-height: 100vh;

            display: grid;

            grid-template-columns: 1.1fr .9fr;
        }

        .login-visual {
            position: relative;

            display: flex;
            flex-direction: column;
            justify-content: center;

            overflow: hidden;

            padding: 64px;

            background:
                linear-gradient(
                    145deg,
                    #111827,
                    #312e81
                );

            color: #fff;
        }

        .login-visual::after {
            content: "";

            position: absolute;

            right: -150px;
            bottom: -140px;

            width: 420px;
            height: 420px;

            background:
                rgba(99, 102, 241, .20);

            border-radius: 50%;
        }

        .login-visual .big-icon {
            margin-bottom: 18px;

            font-size: 58px;
        }

        .login-visual h1 {
            max-width: 520px;

            margin: 0 0 14px;

            font-size: 42px;
        }

        .login-visual p {
            max-width: 520px;

            color: #c7d2fe;
        }

        .login-panel {
            display: flex;
            align-items: center;
            justify-content: center;

            padding: 34px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
        }

        .login-card h1 {
            font-size: 30px;
        }

        .login-card .card {
            padding: 0;

            background: transparent;

            border: 0;

            box-shadow: none;
        }

        .login-card .btn {
            padding: 12px;
        }


        /* =========================================================
           RESPONSIVE - TABLET
        ========================================================= */

        @media (max-width: 1100px) {

            .dashboard-stats,
            .grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .quick-actions {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

        }


        @media (max-width: 900px) {

            .sidebar {
                transform: translateX(-100%);

                transition: transform .25s;
            }

            .sidebar.open {
                transform: translateX(0);

                box-shadow:
                    20px 0 50px rgba(0, 0, 0, .27);
            }

            .main {
                margin-left: 0;
            }

            .mobile-menu {
                display: block;
            }

            .topbar {
                padding: 0 18px;
            }

            .container {
                width: calc(100% - 28px);

                margin: 20px auto;
            }

            .login-page {
                grid-template-columns: 1fr;
            }

            .login-visual {
                display: none;
            }

            .login-panel {
                min-height: 100vh;
            }

            .user-chip span {
                display: none;
            }

        }


        /* =========================================================
           RESPONSIVE - MOBILE
        ========================================================= */

        @media (max-width: 650px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .page-head,
            .page-header {
                align-items: stretch;
                flex-direction: column;
            }

            .page-head > .btn,
            .page-header > .btn {
                width: 100%;
            }

            .card {
                padding: 18px;

                border-radius: 13px;
            }

            .search,
            .search-form {
                align-items: stretch;
                flex-direction: column;
            }

            .search .btn,
            .search-form .btn {
                width: 100%;
            }

            .search-input-wrap {
                max-width: none;
            }

            .books-toolbar,
            .members-toolbar,
            .categories-toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .record-count {
                text-align: right;
            }

            .dashboard-stats,
            .grid {
                grid-template-columns: 1fr;
            }

            .quick-actions {
                grid-template-columns: 1fr;
            }

            .inventory-info,
            .member-info,
            .category-info {
                grid-template-columns: 1fr;
            }

            .form-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .form-actions .btn {
                width: 100%;
            }

            .actions {
                flex-wrap: wrap;
            }

            .section-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar {
                height: 62px;
            }

        }

    
/* LibraFlow - Light Pastel Theme */
:root {
    --primary: #426baf;
    --primary-dark: #31538c;
    --bg: #f4f7fc;
    --surface: #ffffff;
    --text: #24364d;
    --muted: #586b80;
    --line: #dce6f2;
    --sidebar: #edf4ff;
    --shadow: 0 8px 28px rgba(66,107,175,.08);
}
.sidebar { background: linear-gradient(175deg,#fff,#edf4ff 65%,#e8f0fc); color: var(--text); border-right: 1px solid var(--line); box-shadow: var(--shadow); }
.brand-mark { background: linear-gradient(135deg,#dbeafe,#e9e3fa); box-shadow: var(--shadow); }
.brand small, .nav-label { color: var(--muted); }
.nav-link { color: #405570; border: 1px solid transparent; }
.nav-link:hover { background: #e0ebfc; color: #284c85; }
.nav-link.active { background: #dbeafe; color: #244b88; border-color: #c5d9f6; box-shadow: inset 3px 0 0 #7199d8; }
.sidebar-bottom { border-color: var(--line); }
.logout-btn { color: #a83243; }
.logout-btn:hover { background: #ffe4e6; color: #a83243; }
.topbar { background: rgba(255,255,255,.95); }
.avatar, .mobile-menu { background: #e1edff; color: #31538c; }
.card { border-color: var(--line); }
.dashboard-stat:nth-child(6n+1) { background: #edf4ff; }
.dashboard-stat:nth-child(6n+2) { background: #eaf8ef; }
.dashboard-stat:nth-child(6n+3) { background: #f3edff; }
.dashboard-stat:nth-child(6n+4) { background: #fff3e5; }
.dashboard-stat:nth-child(6n+5) { background: #ffeef0; }
.dashboard-stat:nth-child(6n+6) { background: #e8f8fc; }
.btn-success { background: #d1fae5; color: #047857; }
.btn-success:hover { background: #a7f3d0; }
.btn-danger { background: #ffe4e6; color: #a83243; }
.btn-danger:hover { background: #fecdd3; }
.btn-warning { background: #fef3c7; color: #92400e; }
.btn-warning:hover { background: #fde68a; }
.btn-secondary { background: #edf4ff; color: #31538c; border-color: var(--line); }
.btn-secondary:hover { background: #dbeafe; color: #244b88; }
input:focus, select:focus, textarea:focus { border-color: #7199d8; box-shadow: 0 0 0 3px rgba(66,107,175,.12); }
th, .data-table thead th { background: #edf4ff; color: #405570; }
tbody tr:hover { background: #f2f7ff; }
.book-icon, .dashboard-book-icon, .quick-action-icon { background: #dbeafe; }
.member-avatar, .category-badge, .status-borrowed { background: #e9e3fa; color: #60428f; }
.category-icon { background: #e1f5ed; }
.inventory-info, .member-info, .category-info { background: #f0f6ff; border-color: var(--line); }
.quick-action { background: #f8fbff; border-color: var(--line); }
.quick-action:hover { background: #edf4ff; border-color: #c5d9f6; }
.book-info small, .member-cell small, .category-cell small, .stat-content small, .quick-action small { color: var(--muted); }
.login-page, .login-panel { background: #f5f8fd; }
.login-visual { background: linear-gradient(145deg,#dbeafe,#e9e3fa 65%,#e1f5ed); color: var(--text); }
.login-visual p, .login-feature { color: #405570; }
.login-visual::after { background: rgba(255,255,255,.35); pointer-events: none; }
.login-button { background: var(--primary); color: #fff; }
.login-button:hover { background: var(--primary-dark); }
@media (max-width: 900px) { .sidebar.open { box-shadow: 12px 0 35px rgba(36,54,77,.18); } }

        /* User details and role badges */
        .user-details { display: flex; flex-direction: column; align-items: flex-end; gap: 4px; }
        .user-name { font-size: 13px; font-weight: 700; color: var(--text); }
        .role-badge { display: inline-flex; padding: 3px 10px; border-radius: 20px; font-size: 10px; font-weight: 700; }
        .role-admin { background: #dbeafe; color: #31538c; border: 1px solid #bfdbfe; }
        .role-librarian { background: #e1f5ed; color: #047857; border: 1px solid #a7f3d0; }
        @media (max-width: 650px) {
            .user-name { font-size: 11px; }
            .role-badge { font-size: 9px; }
        }


        /* Password recovery */
        .recovery-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 25px; background: linear-gradient(135deg,#dbeafe,#e9e3fa,#e1f5ed); }
        .recovery-card { width: 100%; max-width: 450px; padding: 35px; background: #fff; border: 1px solid var(--line); border-radius: 22px; box-shadow: var(--shadow); }
        .recovery-icon { width: 65px; height: 65px; display: grid; place-items: center; margin: 0 auto 20px; background: #edf4ff; border-radius: 18px; font-size: 30px; }
        .recovery-card h1, .recovery-card > p { text-align: center; }
        .recovery-card > p { margin-bottom: 28px; }
        .recovery-card input { padding: 13px; background: #f8fbff; }
        .recovery-button { width: 100%; padding: 13px; }
        .recovery-footer { margin-top: 24px; text-align: center; }
        .recovery-footer a, .forgot-password-link { color: var(--primary); font-size: 13px; font-weight: 600; text-decoration: none; }
        .recovery-footer a:hover, .forgot-password-link:hover { text-decoration: underline; }
        .sidebar { overflow-y: auto; }
        @media (max-width: 500px) { .recovery-card { padding: 25px; } }

        /* MY PROFILE */
        .profile-header { display: flex; align-items: center; gap: 24px; padding: 30px; background: linear-gradient(135deg,#edf4ff,#f3edff,#eaf8ef); }
        .profile-avatar { width: 90px; height: 90px; display: grid; place-items: center; flex-shrink: 0; background: #dbeafe; color: #31538c; border: 4px solid #fff; border-radius: 50%; font-size: 36px; font-weight: 800; box-shadow: var(--shadow); }
        .profile-header h2 { margin: 0 0 5px; font-size: 24px; }
        .profile-header p { margin: 0 0 10px; }
        .profile-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 22px; }
        .profile-grid .card h2 { margin-top: 0; }
        .profile-grid .card > p { margin-bottom: 24px; font-size: 13px; }
        .profile-grid input { background: #f8fbff; }
        .profile-grid input:disabled { background: #edf4ff; color: var(--muted); cursor: not-allowed; }
        @media (max-width: 900px) { .profile-grid { grid-template-columns: 1fr; } }
        @media (max-width: 500px) { .profile-header { flex-direction: column; text-align: center; } .profile-avatar { width: 75px; height: 75px; font-size: 28px; } }
    </style>
