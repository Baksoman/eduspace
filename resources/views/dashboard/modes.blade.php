<x-layouts.app title="Dashboard">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap');

        .db-wrap {
            --bg-base: #F4F1EA;
            --bg-mid: #EDE8DF;
            --bg-surface: #E6DAC8;
            --bg-deep: #CBB9A4;
            --bg-deeper: #B8A492;
            --text-primary: #2E2018;
            --text-secondary: #5A3F2E;
            --text-muted: #8A6E5B;
            --accent: #7A5540;
            --accent-warm: #9B6040;
            --danger-bg: #4A1A10;
            --danger-border: #7A2A18;
            --danger-text: #2E0E06;
            --danger-sub: #5C1E10;
            --danger-badge: #F5CFC7;
            --danger-badge-text: #4A1A10;
            --success-bg: #DFF0E6;
            --success-text: #1A4A2E;
            --warning-bg: #F0E5CC;
            --warning-text: #4A3010;
            --neo-out: 6px 6px 14px #C5B29E, -6px -6px 14px #FFFEF8;
            --neo-out-sm: 3px 3px 8px #C5B29E, -3px -3px 8px #FFFEF8;
            --neo-in: inset 4px 4px 10px #C2AF9B, inset -4px -4px 10px #FFFEF6;
            --neo-press: inset 3px 3px 8px #BDB09E, inset -1px -1px 4px #FFFDF4;
            --r-sm: 10px;
            --r-md: 16px;
            --r-lg: 22px;
            --r-xl: 30px;

            background: var(--bg-base);
            font-family: 'DM Sans', sans-serif;
            color: var(--text-primary);
            padding: 1.75rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* ─── MODE TABS ─────────────────────────────────── */
        .mode-tabs {
            display: flex;
            gap: 0.6rem;
            margin-bottom: 1.5rem;
        }

        .mode-tab {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.55rem 1.3rem;
            border-radius: 50px;
            border: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-muted);
            background: var(--bg-base);
            box-shadow: var(--neo-out-sm);
            cursor: pointer;
            transition: box-shadow 0.15s, color 0.15s;
        }

        .mode-tab:hover {
            color: var(--text-secondary);
        }

        .mode-tab.active {
            box-shadow: var(--neo-press);
            color: var(--accent);
            font-weight: 600;
        }

        .mode-tab .material-icons-outlined {
            font-size: 18px;
        }

        /* ─── URGENCY BANNER ────────────────────────────── */
        .urgency-banner {
            background: #3B1209;
            border-radius: var(--r-lg);
            box-shadow: 8px 8px 18px #2A0D06, -2px -2px 6px #5C2010;
            padding: 0;
            margin-bottom: 1.75rem;
            display: flex;
            overflow: hidden;
            position: relative;
        }

        .urgency-stripe {
            width: 6px;
            background: repeating-linear-gradient(180deg,
                    #C0391A 0px, #C0391A 12px,
                    #8B2510 12px, #8B2510 24px);
            flex-shrink: 0;
        }

        .urgency-body {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            padding: 1.25rem 1.5rem;
            flex: 1;
            transition: all 0.5s ease-in-out;
        }

        .urgency-icon-wrap {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #5C1E0E;
            box-shadow: inset 3px 3px 8px #3A1008, inset -2px -2px 6px #7A2810;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #F5A090;
            font-size: 24px;
            transition: all 0.5s ease-in-out;
        }

        .urgency-text-group {
            flex: 1;
        }

        .urgency-title {
            font-family: 'Lora', serif;
            font-size: 16px;
            font-weight: 600;
            color: #F5CFC7;
            margin-bottom: 3px;
            transition: all 0.5s ease-in-out;
        }

        .urgency-subtitle {
            font-size: 12.5px;
            color: #C08070;
        }

        .urgency-count {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #C0391A;
            box-shadow: inset 2px 2px 6px #8B2510, inset -1px -1px 3px #D84020;
            font-size: 18px;
            font-weight: 700;
            color: #F5CFC7;
            font-family: 'Lora', serif;
            flex-shrink: 0;
        }

        .urgency-tasks-col {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-left: auto;
            flex-shrink: 0;
        }

        .urgency-task-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.5rem 0.9rem;
            border-radius: var(--r-sm);
            background: #4E1810;
            box-shadow: inset 3px 3px 7px #361008, inset -2px -2px 5px #6A2018;
            border: none;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px;
            font-weight: 500;
            color: #F0C0B0;
            min-width: 210px;
            text-decoration: none;
            transition: box-shadow 0.15s;
        }

        .urgency-task-btn:hover {
            box-shadow: inset 4px 4px 9px #2E0C08, inset -1px -1px 3px #6A2018;
            color: #F5D0C0;
        }

        .urgency-badge {
            background: #C0391A;
            color: #F5CFC7;
            font-size: 10.5px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .urgency-more {
            font-size: 11px;
            color: #A07060;
            text-align: right;
            padding-right: 0.2rem;
        }

        /* ─── DB CARD ───────────────────────────────────── */
        .db-card {
            background: var(--bg-base);
            border-radius: var(--r-lg);
            box-shadow: var(--neo-out);
            padding: 1.5rem;
        }

        /* ─── MAIN GRID ─────────────────────────────────── */
        .main-grid {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        /* ─── PROGRESS RING ─────────────────────────────── */
        .ring-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 0.85rem;
        }

        .ring-title {
            font-family: 'Lora', serif;
            font-size: 15px;
            font-weight: 600;
            color: var(--text-primary);
            align-self: flex-start;
        }

        .ring-wrap {
            position: relative;
            width: 148px;
            height: 148px;
        }

        .ring-wrap svg {
            width: 148px;
            height: 148px;
            transform: rotate(-90deg);
            filter: drop-shadow(4px 4px 8px #C2AF9B) drop-shadow(-3px -3px 6px #FFFEF5);
            border-radius: 50%;
        }

        .ring-inner {
            position: absolute;
            inset: 22px;
            background: var(--bg-base);
            border-radius: 50%;
            box-shadow: var(--neo-in);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .ring-pct {
            font-family: 'Lora', serif;
            font-size: 26px;
            font-weight: 600;
            color: var(--accent);
            line-height: 1;
        }

        .ring-label {
            font-size: 10.5px;
            color: var(--text-muted);
            font-weight: 500;
            margin-top: 3px;
        }

        .ring-caption {
            font-size: 12px;
            color: var(--text-muted);
        }

        .ring-success {
            font-size: 12px;
            font-weight: 600;
            color: var(--success-text);
            background: var(--success-bg);
            padding: 4px 14px;
            border-radius: 50px;
            box-shadow: var(--neo-in);
        }

        /* ─── NOTIF HUB ─────────────────────────────────── */
        .notif-hub {
            display: flex;
            flex-direction: column;
            padding: 0 !important;
            overflow: hidden;
        }

        .notif-tab-bar {
            display: flex;
            background: var(--bg-mid);
            box-shadow: var(--neo-in);
            padding: 0.5rem;
            gap: 0.4rem;
            border-radius: var(--r-lg) var(--r-lg) 0 0;
        }

        .notif-tab-btn {
            flex: 1;
            padding: 0.6rem 0.75rem;
            border: none;
            border-radius: var(--r-sm);
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--text-muted);
            background: transparent;
            cursor: pointer;
            transition: all 0.18s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }

        .notif-tab-btn.active {
            background: var(--bg-base);
            color: var(--accent);
            font-weight: 600;
            box-shadow: var(--neo-out-sm);
        }

        .notif-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 20px;
            height: 18px;
            background: var(--bg-surface);
            box-shadow: var(--neo-in);
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-secondary);
            padding: 0 5px;
        }

        .notif-scroll {
            overflow-y: auto;
            max-height: 320px;
            padding: 0.75rem;
        }

        .notif-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .notif-scroll::-webkit-scrollbar-track {
            background: var(--bg-mid);
            border-radius: 4px;
        }

        .notif-scroll::-webkit-scrollbar-thumb {
            background: var(--bg-deep);
            border-radius: 4px;
        }

        /* ─── TASK ITEM ─────────────────────────────────── */
        .task-item {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.75rem 0.9rem;
            border-radius: var(--r-md);
            margin-bottom: 0.5rem;
            background: var(--bg-base);
            box-shadow: var(--neo-out-sm);
            text-decoration: none;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.5s ease-in-out;
        }

        .task-item:hover {
            box-shadow: var(--neo-press);
            transition: all 0.5s ease-in-out;
        }

        .task-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--bg-surface);
            box-shadow: var(--neo-in);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: var(--accent);
            font-size: 18px;
        }

        .task-title {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-primary);
            line-height: 1.3;
        }

        .task-due {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .task-due.urgent {
            color: #8B2010;
            font-weight: 600;
        }

        .task-chevron {
            margin-left: auto;
            color: var(--text-muted);
            font-size: 18px;
            flex-shrink: 0;
        }

        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            color: var(--text-muted);
            font-size: 13px;
        }

        .empty-state .material-icons-outlined {
            font-size: 32px;
            display: block;
            margin-bottom: 0.4rem;
            opacity: 0.4;
        }

        /* ─── MODE GURU ─────────────────────────────────── */
        .guru-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
        }

        .guru-title {
            font-family: 'Lora', serif;
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .selected-count {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .bulk-panel {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.95rem 1rem;
            margin-bottom: 1rem;
            border-radius: var(--r-lg);
            background: var(--bg-base);
            box-shadow: var(--neo-out-sm);
        }

        .bulk-actions {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .db-btn.primary {
            min-height: 42px;
            padding-inline: 1.35rem;
            background: var(--accent);
            color: var(--bg-base);
            box-shadow: var(--neo-out);
        }

        .db-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.6rem 1.25rem;
            border-radius: var(--r-sm);
            background: var(--bg-base);
            box-shadow: var(--neo-out-sm);
            border: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: var(--accent);
            cursor: pointer;
            transition: box-shadow 0.15s, color 0.15s;
        }

        .db-btn:hover:not(:disabled) {
            box-shadow: var(--neo-press);
        }

        .db-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .db-btn .material-icons-outlined {
            font-size: 18px;
        }

        .table-wrap {
            background: var(--bg-base);
            border-radius: var(--r-lg);
            box-shadow: var(--neo-out);
            overflow: auto;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 980px;
            table-layout: auto;
        }

        .student-table thead tr {
            background: var(--bg-surface);
        }

        .student-table th {
            padding: 0.9rem 1rem;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
            text-align: left;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            border-bottom: 1.5px solid var(--bg-deep);
            white-space: nowrap;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        .student-table td {
            padding: 0.8rem 1rem;
            font-size: 13px;
            color: var(--text-primary);
            border-bottom: 1px solid var(--bg-mid);
            vertical-align: middle;
        }

        .student-table tbody tr:last-child td {
            border-bottom: none;
        }

        .student-table tbody tr {
            transition: background 0.12s;
        }

        .student-table tbody tr:hover {
            background: var(--bg-mid);
        }

        .avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--bg-surface);
            box-shadow: var(--neo-out-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: var(--accent);
            flex-shrink: 0;
        }

        .status-dots {
            display: flex;
            gap: 4px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .status-dot {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            cursor: help;
        }

        .status-dot.green {
            background: #D5EDDF;
            color: #1A4A2E;
            box-shadow: inset 2px 2px 5px #BDD9CA, inset -1px -1px 3px #EBF5EF;
        }

        .status-dot.red {
            background: #F0D5CF;
            color: #4A1A10;
            box-shadow: inset 2px 2px 5px #D8BEB7, inset -1px -1px 3px #F8E8E5;
        }

        .status-dot.yellow {
            background: #EEE0C5;
            color: #4A3010;
            box-shadow: inset 2px 2px 5px #D5C9AA, inset -1px -1px 3px #FAF2E2;
        }

        .status-dot.gray {
            background: var(--bg-surface);
            color: var(--text-muted);
            box-shadow: inset 2px 2px 5px #C2AF9B, inset -1px -1px 3px #F5F0EA;
        }

        .status-dot.ai-hint {
            outline: 2px solid #D7A629;
            outline-offset: 2px;
        }

        .status-dot .material-icons-outlined {
            font-size: 14px;
        }

        .action-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--bg-base);
            box-shadow: var(--neo-out-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            font-size: 18px;
            border: none;
            cursor: pointer;
            transition: box-shadow 0.14s;
            text-decoration: none;
        }

        .action-icon:hover {
            box-shadow: var(--neo-press);
        }

        .action-icon .material-icons-outlined {
            font-size: 18px;
        }

        .grading-panel {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(320px, 0.8fr);
            gap: 1rem;
            margin-top: 1.25rem;
            padding: 1rem;
            border-radius: var(--r-lg);
            background: var(--bg-base);
            box-shadow: var(--neo-out);
        }

        .submission-preview,
        .grading-form {
            min-width: 0;
        }

        .panel-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
        }

        .submission-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-bottom: 0.85rem;
        }

        .meta-pill {
            padding: 0.32rem 0.55rem;
            border-radius: 7px;
            background: var(--bg-surface);
            color: var(--text-secondary);
            font-size: 11.5px;
            font-weight: 600;
        }

        .work-box {
            min-height: 190px;
            max-height: 320px;
            overflow: auto;
            padding: 0.9rem;
            border-radius: var(--r-sm);
            background: var(--bg-surface);
            color: var(--text-primary);
            font-size: 13px;
            line-height: 1.6;
        }

        .attachment-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 0;
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }

        .ai-suggestion {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.8rem;
            padding: 0.75rem;
            margin-bottom: 0.85rem;
            border-radius: var(--r-sm);
            background: #FFF3CC;
            color: #5C4200;
            box-shadow: inset 2px 2px 5px rgba(147, 105, 0, 0.16);
        }

        .dismiss-ai {
            border: none;
            background: transparent;
            color: #5C4200;
            cursor: pointer;
            font-weight: 700;
            font-size: 12px;
        }

        .grade-input,
        .feedback-input {
            width: 100%;
            border: none;
            border-radius: var(--r-sm);
            background: var(--bg-base);
            box-shadow: var(--neo-in);
            color: var(--text-primary);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            padding: 0.75rem 0.85rem;
            margin-bottom: 0.75rem;
        }

        .feedback-input {
            min-height: 135px;
            resize: vertical;
        }

        @media (max-width: 900px) {
            .guru-header,
            .bulk-panel {
                align-items: flex-start;
                flex-direction: column;
            }

            .grading-panel {
                grid-template-columns: 1fr;
            }
        }

        .db-checkbox {
            width: 18px;
            height: 18px;
            appearance: none;
            -webkit-appearance: none;
            background: var(--bg-base);
            border-radius: 6px;
            box-shadow: var(--neo-in);
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
            border: none;
        }

        .db-checkbox:checked {
            background: var(--accent);
            box-shadow: inset 2px 2px 5px rgba(0, 0, 0, 0.25);
        }

        .db-checkbox:checked::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 2px;
            width: 5px;
            height: 9px;
            border: 2px solid var(--bg-base);
            border-top: none;
            border-left: none;
            transform: rotate(45deg);
        }

        .guru-legend {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            margin-top: 1rem;
            font-size: 12px;
            color: var(--text-muted);
            flex-wrap: wrap;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 4px;
        }

        .group-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
            gap: 1.5rem;
        }

        .group-section {
            margin-top: 1rem;
        }

        .group-section-title {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 0.6rem;
        }

        .group-section-title .material-icons-outlined {
            font-size: 16px;
            color: var(--accent);
        }

        .sandbox-list,
        .contrib-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            max-height: 190px;
            overflow-y: auto;
            padding: 0.1rem;
        }

        .sandbox-item,
        .contrib-item {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.7rem;
            border-radius: var(--r-sm);
            background: var(--bg-base);
            box-shadow: var(--neo-in);
            color: var(--text-primary);
        }

        .sandbox-file-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: var(--bg-surface);
            box-shadow: var(--neo-out-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            flex-shrink: 0;
        }

        .sandbox-file-icon .material-icons-outlined {
            font-size: 17px;
        }

        .sandbox-title,
        .contrib-name {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-primary);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sandbox-meta,
        .contrib-meta {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .sandbox-download {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: var(--bg-base);
            box-shadow: var(--neo-out-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            text-decoration: none;
            flex-shrink: 0;
        }

        .sandbox-download:hover {
            box-shadow: var(--neo-press);
        }

        .sandbox-download .material-icons-outlined {
            font-size: 16px;
        }

        .contrib-status {
            width: 10px;
            height: 10px;
            border-radius: 4px;
            flex-shrink: 0;
            background: var(--bg-deep);
            box-shadow: var(--neo-in);
        }

        .contrib-status.active {
            background: var(--accent);
        }

        .nudge-btn {
            padding: 0.45rem 0.65rem;
            font-size: 11px;
            margin-left: auto;
            white-space: nowrap;
        }

        .group-fade {
            display: none;
            opacity: 0;
            transform: translateY(8px);
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .group-fade.is-active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .group-class-card {
            width: 100%;
            border: none;
            text-align: left;
            cursor: pointer;
            min-height: 150px;
        }

        .group-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .group-back-btn {
            padding: 0.5rem 0.75rem;
        }

        .group-panel {
            padding: 1rem;
            border-radius: var(--r-md);
            background: var(--bg-base);
            box-shadow: var(--neo-in);
            margin-bottom: 1rem;
        }

        .group-member-card {
            padding: 0.85rem;
            border-radius: var(--r-md);
            background: var(--bg-base);
            box-shadow: var(--neo-in);
            margin-bottom: 0.75rem;
        }

        .progress-track {
            width: 100%;
            height: 8px;
            border-radius: 50px;
            background: var(--bg-surface);
            box-shadow: var(--neo-in);
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--accent);
            transition: width 0.35s ease;
        }

        .subtask-chip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.55rem 0.65rem;
            border-radius: var(--r-sm);
            background: var(--bg-base);
            box-shadow: var(--neo-out-sm);
            font-size: 12px;
            color: var(--text-primary);
            margin-top: 0.45rem;
        }

        .group-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }

        .group-input,
        .group-select {
            width: 100%;
            padding: 0.65rem 0.8rem;
            border: none;
            border-radius: var(--r-sm);
            background: var(--bg-base);
            box-shadow: var(--neo-in);
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px;
            color: var(--text-primary);
            outline: none;
        }

        .member-row {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        @media (max-width: 640px) {
            .group-grid {
                grid-template-columns: 1fr;
            }

            .group-form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="db-wrap" x-data="{ currentMode: 'siswa' }">

        {{-- Mode Tabs --}}
        <div class="mode-tabs">
            <button class="mode-tab" :class="currentMode === 'siswa' ? 'active' : ''" @click="currentMode = 'siswa'">
                <span class="material-icons-outlined">school</span>
                Mode Siswa
            </button>
            @if ($teachingClasses->count() > 0)
                <button class="mode-tab" :class="currentMode === 'guru' ? 'active' : ''"
                    @click="currentMode = 'guru'">
                    <span class="material-icons-outlined">co_present</span>
                    Mode Guru
                </button>
            @endif
            @if (isset($userGroups) && $userGroups->count() > 0)
                <button class="mode-tab" :class="currentMode === 'kelompok' ? 'active' : ''"
                    @click="currentMode = 'kelompok'">
                    <span class="material-icons-outlined">groups</span>
                    Mode Kelompok
                </button>
            @endif
        </div>

        {{-- ═══════════════════════════════ MODE SISWA ═══════════════════════════════ --}}
        <div x-show="currentMode === 'siswa'" x-transition.opacity>

            {{-- Urgency Banner --}}
            @if ($urgencyTasks->count() > 0)
                <div class="urgency-banner">
                    <div class="urgency-stripe"></div>
                    <div class="urgency-body">
                        <div class="urgency-icon-wrap">
                            <span class="material-icons-outlined">warning</span>
                        </div>
                        <div class="urgency-text-group">
                            <div class="urgency-title">Perhatian! Deadline Mendekat</div>
                            <div class="urgency-subtitle">{{ $urgencyTasks->count() }} tugas harus segera diselesaikan
                            </div>
                        </div>
                        <div class="urgency-count">{{ $urgencyTasks->count() }}</div>
                        <div class="urgency-tasks-col">
                            @foreach ($urgencyTasks->take(2) as $task)
                                <a href="{{ route('classwork.show', ['classroom' => $task->classroom, 'classwork' => $task]) }}" 
                                   class="urgency-task-btn">
                                    <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:140px;">{{ $task->title }}</span>
                                    <span class="urgency-badge">{{ \Carbon\Carbon::parse($task->due_date)->diffForHumans() }}</span>
                                </a>
                            @endforeach
                            @if ($urgencyTasks->count() > 2)
                                <span class="urgency-more">+ {{ $urgencyTasks->count() - 2 }} tugas lainnya</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            {{-- Main Grid --}}
            <div class="main-grid">

                {{-- Progress Ring --}}
                <div class="db-card ring-card">
                    <span class="ring-title">Progres Minggu Ini</span>
                    <div class="ring-wrap">
                        <svg viewBox="0 0 148 148" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="74" cy="74" r="56" fill="none" stroke="#CBB9A4"
                                stroke-width="10" />
                            <circle cx="74" cy="74" r="56" fill="none"
                                stroke="{{ $progressPercentage == 100 ? '#3B6D40' : '#7A5540' }}" stroke-width="10"
                                stroke-linecap="round" stroke-dasharray="351.86"
                                stroke-dashoffset="{{ 351.86 - (351.86 * $progressPercentage) / 100 }}" />
                        </svg>
                        <div class="ring-inner">
                            <span class="ring-pct">{{ $progressPercentage }}%</span>
                            <span class="ring-label">Selesai</span>
                        </div>
                    </div>
                    @if ($progressPercentage == 100 && $tasksThisWeek->count() > 0)
                        <span class="ring-success">
                            <span class="material-icons-outlined"
                                style="font-size:14px;vertical-align:-3px;">celebration</span>
                            Semua beres!
                        </span>
                    @else
                        <span class="ring-caption">{{ $completedTasksThisWeek->count() }} dari
                            {{ $tasksThisWeek->count() }} tugas selesai</span>
                    @endif
                </div>

                {{-- Notif Hub --}}
                <div class="db-card notif-hub" x-data="{ notifTab: 'wajib' }">
                    <div class="notif-tab-bar">
                        <button class="notif-tab-btn" :class="notifTab === 'wajib' ? 'active' : ''"
                            @click="notifTab = 'wajib'">
                            Wajib Dikerjakan
                            <span class="notif-count">{{ $wajibTasks->count() }}</span>
                        </button>
                        <button class="notif-tab-btn" :class="notifTab === 'info' ? 'active' : ''"
                            @click="notifTab = 'info'">
                            Informasi Lainnya
                        </button>
                    </div>

                    <div class="notif-scroll">
                        {{-- Tab Wajib --}}
                        <div x-show="notifTab === 'wajib'">
                            @forelse($wajibTasks as $task)
                                <a href="{{ route('classwork.show', ['classroom' => $task->classroom, 'classwork' => $task]) }}" 
                                   class="task-item">
                                    <div class="task-icon">
                                        <span class="material-icons-outlined">assignment</span>
                                    </div>
                                    <div style="flex:1;min-width:0;">
                                        <div class="task-title">{{ $task->title }}</div>
                                        <div class="task-due {{ is_urgent_deadline($task->due_date ? \Carbon\Carbon::parse($task->due_date)->setTimeFromTimeString($task->due_time ?? '23:59:59') : null) ? 'urgent' : '' }}">
                                            @if ($task->due_date)
                                                Tenggat: {{ \Carbon\Carbon::parse($task->due_date)->translatedFormat('d M Y') }}
                                            @else
                                                Tanpa Tenggat Waktu
                                            @endif
                                        </div>
                                    </div>
                                    <span class="material-icons-outlined task-chevron">chevron_right</span>
                                </a>
                            @empty
                                <div class="empty-state">
                                    <span class="material-icons-outlined">done_all</span>
                                    Tidak ada tugas wajib yang tertunda
                                </div>
                            @endforelse
                        </div>

                        {{-- Tab Info --}}
                        <div x-show="notifTab === 'info'">
                            @forelse($infoNotifications as $notif)
                                <div class="task-item" style="cursor:default;">
                                    <div class="task-icon" style="color:var(--accent-warm);">
                                        <span class="material-icons-outlined">info</span>
                                    </div>
                                    <div style="flex:1;min-width:0;">
                                        <div class="task-title">{{ $notif->data['message'] ?? 'Informasi Baru' }}</div>
                                        <div class="task-due">{{ $notif->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state">
                                    Belum ada informasi terbaru.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- ═══════════════════════════════ MODE GURU ════════════════════════════════ --}}
        @if ($teachingClasses->count() > 0)
            <div x-show="currentMode === 'guru'" x-transition.opacity style="display:none;"
                x-data="teacherDashboard(@js($guruMissingStudentIds), @js($guruGradingSubmissions))">

                <div class="guru-header">
                    <span class="guru-title">Status Tugas Siswa</span>
                    <div class="selected-count">{{ $guruTasks->count() }} tugas aktif - {{ count($guruMatrix) }} siswa</div>
                </div>

                <div class="bulk-panel">
                    <div>
                        <div style="font-weight:700;font-size:13px;color:var(--text-primary);">Bulk Action Panel</div>
                        <div class="selected-count" x-text="selectedStudents.length + ' siswa dipilih'"></div>
                    </div>
                    <div class="bulk-actions">
                        <button type="button" class="db-btn" @click="selectMissing()">
                            <span class="material-icons-outlined">playlist_add_check</span>
                            Pilih Semua yang Belum Kumpul
                        </button>
                        <button type="button" class="db-btn" @click="selectedStudents = []">
                            <span class="material-icons-outlined">backspace</span>
                            Bersihkan
                        </button>
                        <button type="button" class="db-btn primary" :disabled="selectedStudents.length === 0 || sending"
                            @click="sendReminder('{{ route('dashboard.remind') }}', '{{ csrf_token() }}')">
                            <span class="material-icons-outlined">notifications_active</span>
                            <span x-text="sending ? 'Mengirim...' : 'Kirim Pengingat'"></span>
                        </button>
                    </div>
                </div>

                <div class="table-wrap">
                    <table class="student-table">
                        <thead>
                            <tr>
                                <th style="width:52px;text-align:center;">
                                    <input type="checkbox" class="db-checkbox"
                                        :checked="allRowsSelected"
                                        @change="selectedStudents = $event.target.checked ? allStudentIds : []">
                                </th>
                                <th style="min-width:240px;">Siswa</th>
                                <th style="min-width:170px;">Kelas</th>
                                @foreach ($guruTasks as $task)
                                    <th style="min-width:92px;text-align:center;"
                                        title="{{ $task->dashboard_class->name }} - {{ $task->title }}">
                                        {{ \Illuminate\Support\Str::limit($task->title, 16) }}
                                    </th>
                                @endforeach
                                <th style="min-width:76px;text-align:right;">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($guruMatrix as $row)
                                <tr>
                                    <td style="text-align:center;">
                                        <input type="checkbox" class="db-checkbox student-cb"
                                            value="{{ $row['student']->id }}" x-model="selectedStudents">
                                    </td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:0.7rem;">
                                            <div class="avatar-circle">
                                                {{ mb_strtoupper(mb_substr($row['student']->name, 0, 2)) }}</div>
                                            <div style="min-width:0;">
                                                <div
                                                    style="font-weight:600;font-size:13px;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                                    {{ $row['student']->name }}</div>
                                                <div
                                                    style="font-size:11px;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                                    {{ $row['student']->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                     <td style="color:var(--text-secondary);font-size:12.5px;">
                                        {{ $row['class']->name }}</td>
                                    @foreach ($guruTasks as $task)
                                        @php
                                            $taskInfo = $row['tasks'][$task->id];
                                            $dotClass = $taskInfo['status'];
                                            $icon = match ($dotClass) {
                                                'green' => 'check',
                                                'red' => 'close',
                                                'yellow' => 'warning',
                                                default => 'remove',
                                            };
                                        @endphp
                                        <td style="text-align:center;">
                                            <button type="button"
                                                class="status-dot {{ $dotClass }} {{ $taskInfo['ai_similarity'] !== null ? 'ai-hint' : '' }}"
                                                title="{{ $task->title }} - {{ $taskInfo['label'] }}{{ $taskInfo['ai_similarity'] !== null ? ' - Kemiripan ' . round($taskInfo['ai_similarity']) . '%' : '' }}"
                                                @click="openGrading('{{ $taskInfo['submission_id'] }}')"
                                                @disabled(!$taskInfo['submission_id'])>
                                                <span class="material-icons-outlined">{{ $icon }}</span>
                                            </button>
                                        </td>
                                    @endforeach
                                    <td style="text-align:right;">
                                        @php
                                            $firstSubmission = collect($row['tasks'])->firstWhere('submission_id');
                                        @endphp
                                        @if ($firstSubmission)
                                            <button type="button" class="action-icon"
                                                title="Buka panel penilaian"
                                                @click="openGrading('{{ $firstSubmission['submission_id'] }}')">
                                                <span class="material-icons-outlined">vertical_split</span>
                                            </button>
                                        @else
                                            <button disabled class="action-icon opacity-50 cursor-not-allowed" title="Belum ada submission">
                                                <span class="material-icons-outlined">vertical_split</span>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $guruTasks->count() + 4 }}"
                                        style="padding:3rem;text-align:center;color:var(--text-muted);font-size:13px;">
                                        Belum ada data siswa.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="grading-panel" x-show="currentSubmission" x-transition>
                    <div class="submission-preview">
                        <div class="panel-title" x-text="currentSubmission ? currentSubmission.classwork.title : 'Submission'"></div>
                        <div class="submission-meta" x-show="currentSubmission">
                            <span class="meta-pill" x-text="currentSubmission?.student.name"></span>
                            <span class="meta-pill" x-text="currentSubmission?.classroom.name"></span>
                            <span class="meta-pill" x-text="'Maks ' + (currentSubmission?.classwork.points ?? 100)"></span>
                        </div>
                        <div class="work-box">
                            <template x-if="currentSubmission?.attachments?.length">
                                <div>
                                    <template x-for="attachment in currentSubmission.attachments" :key="attachment.id">
                                        <a class="attachment-link" :href="attachment.url" target="_blank" rel="noopener">
                                            <span class="material-icons-outlined">attach_file</span>
                                            <span x-text="attachment.name"></span>
                                        </a>
                                    </template>
                                </div>
                            </template>
                            <template x-if="currentSubmission?.answers?.length">
                                <div>
                                    <template x-for="answer in currentSubmission.answers" :key="answer.id">
                                        <p x-text="answer.answer_text || answer.question_option?.text || '-'"></p>
                                    </template>
                                </div>
                            </template>
                            <template x-if="currentSubmission && !currentSubmission.attachments?.length && !currentSubmission.answers?.length">
                                <span style="color:var(--text-muted);">Submission ini belum memiliki lampiran atau jawaban teks.</span>
                            </template>
                        </div>
                    </div>

                    <div class="grading-form">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:0.75rem;">
                            <div class="panel-title">One-Screen Grading</div>
                            <button type="button" class="action-icon" title="Tutup panel" @click="currentSubmission = null">
                                <span class="material-icons-outlined">close</span>
                            </button>
                        </div>

                        <div class="ai-suggestion" x-show="currentSubmission?.ai && !dismissedAi[currentSubmission.id]">
                            <div>
                                <div style="font-weight:700;">AI Assisted Grading</div>
                                <div style="font-size:12px;" x-text="currentSubmission?.ai?.message + ' - saran, bukan vonis'"></div>
                            </div>
                            <button type="button" class="dismiss-ai" @click="dismissedAi[currentSubmission.id] = true">Dismiss</button>
                        </div>

                        <label style="font-size:12px;font-weight:700;color:var(--text-secondary);">Nilai</label>
                        <input class="grade-input" type="number" min="0" :max="currentSubmission?.classwork.points ?? 100"
                            x-model="gradeForm.points" placeholder="Masukkan nilai">

                        <label style="font-size:12px;font-weight:700;color:var(--text-secondary);">Umpan balik</label>
                        <textarea class="feedback-input" x-model="gradeForm.feedback" placeholder="Tulis feedback untuk siswa"></textarea>

                        <button type="button" class="db-btn primary" style="width:100%;justify-content:center;"
                            :disabled="saving" @click="saveGrade('{{ csrf_token() }}')">
                            <span class="material-icons-outlined">save</span>
                            <span x-text="saving ? 'Menyimpan...' : 'Simpan Nilai'"></span>
                        </button>
                    </div>
                </div>

                <div class="guru-legend">
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#D5EDDF;border:1.5px solid #3B6D40;"></div> Selesai
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#F0D5CF;border:1.5px solid #8B2010;"></div> Belum
                        Dikerjakan
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#EEE0C5;border:1.5px solid #8A6020;"></div>
                        Terlambat
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot"
                            style="background:var(--bg-surface);border:1.5px solid var(--bg-deep);"></div> Di luar kelas
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#FFF3CC;border:1.5px solid #D7A629;"></div> Saran AI
                    </div>
                </div>

                <script>
                    function teacherDashboard(missingStudentIds, submissions) {
                        return {
                            selectedStudents: [],
                            allStudentIds: @js(collect($guruMatrix)->pluck('student.id')->unique()->values()),
                            missingStudentIds,
                            submissions,
                            currentSubmission: null,
                            gradeForm: { points: null, feedback: '' },
                            dismissedAi: {},
                            sending: false,
                            saving: false,

                            get allRowsSelected() {
                                return this.allStudentIds.length > 0 && this.selectedStudents.length === this.allStudentIds.length;
                            },

                            selectMissing() {
                                this.selectedStudents = [...this.missingStudentIds];
                            },

                            openGrading(submissionId) {
                                if (!submissionId) return;
                                const submission = this.submissions.find((item) => item.id === submissionId);
                                if (!submission) return;

                                this.currentSubmission = submission;
                                this.gradeForm = {
                                    points: submission.grade?.points ?? null,
                                    feedback: submission.grade?.feedback ?? '',
                                };
                            },

                            async sendReminder(url, csrf) {
                                if (this.selectedStudents.length === 0 || this.sending) return;
                                this.sending = true;

                                try {
                                    const response = await fetch(url, {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                                        body: JSON.stringify({ student_ids: this.selectedStudents })
                                    });

                                    if (!response.ok) throw new Error();
                                    Toastify({ text: 'Pengingat berhasil dikirim ke ' + this.selectedStudents.length + ' siswa!', duration: 3000, style: { background: '#3B6D40' } }).showToast();
                                    this.selectedStudents = [];
                                } catch (error) {
                                    Toastify({ text: 'Gagal mengirim pengingat', duration: 3000, style: { background: '#8B2010' } }).showToast();
                                } finally {
                                    this.sending = false;
                                }
                            },

                            async saveGrade(csrf) {
                                if (!this.currentSubmission || this.saving) return;
                                this.saving = true;

                                const formData = new FormData();
                                if (this.gradeForm.points !== null && this.gradeForm.points !== '') {
                                    formData.append('points', this.gradeForm.points);
                                }
                                if (this.gradeForm.feedback) {
                                    formData.append('feedback', this.gradeForm.feedback);
                                }

                                try {
                                    const response = await fetch(this.currentSubmission.classwork.route, {
                                        method: 'POST',
                                        body: formData,
                                        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                                    });
                                    const data = await response.json();

                                    if (!data.success) throw new Error(data.message || 'Gagal menyimpan nilai');
                                    this.currentSubmission.grade = { ...this.gradeForm };
                                    Toastify({ text: 'Nilai berhasil disimpan', duration: 3000, style: { background: '#3B6D40' } }).showToast();
                                } catch (error) {
                                    Toastify({ text: error.message || 'Gagal menyimpan nilai', duration: 3000, style: { background: '#8B2010' } }).showToast();
                                } finally {
                                    this.saving = false;
                                }
                            },
                        };
                    }
                </script>

            </div>
        @endif

        {{-- ═══════════════════════════════ MODE KELOMPOK ═══════════════════════════════ --}}
        @if (isset($groupClasses) && $groupClasses->count() > 0)
        <div x-show="currentMode === 'kelompok'" x-transition.opacity id="group-mode-root">
            <div class="guru-header">
                <div class="guru-title">Mode Kelompok</div>
            </div>

            <div id="group-class-list" class="group-fade is-active">
                <div class="table-wrap" style="padding: 1.5rem;">
                    <div class="group-grid">
                        @foreach($groupClasses as $classroom)
                            @php
                                $classSubtasks = $classroom->groups_for_dashboard->flatMap(fn ($group) => $group->subtasks);
                                $classTotal = $classSubtasks->count();
                                $classDone = $classSubtasks->where('is_completed', true)->count();
                                $classProgress = $classTotal > 0 ? round(($classDone / $classTotal) * 100) : 0;
                            @endphp
                            <button type="button" class="db-card group-class-card" data-open-class="{{ $classroom->id }}">
                                <div style="display:flex;align-items:center;gap:0.65rem;margin-bottom:0.8rem;">
                                    <span class="material-icons-outlined" style="color:var(--accent);">groups</span>
                                    <div style="min-width:0;">
                                        <h3 style="font-size:15px;font-weight:700;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $classroom->name }}</h3>
                                        <p style="font-size:12px;color:var(--text-muted);margin-top:2px;">{{ $classroom->groups_for_dashboard->count() }} kelompok</p>
                                    </div>
                                </div>
                                <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-secondary);margin-bottom:0.45rem;">
                                    <span>Progress kelas</span>
                                    <strong style="color:var(--accent);">{{ $classProgress }}%</strong>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill" style="width:{{ $classProgress }}%;"></div>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            @foreach($groupClasses as $classroom)
                <div class="group-class-detail group-fade" data-class-detail="{{ $classroom->id }}">
                    <div class="group-topbar">
                        <button type="button" class="db-btn group-back-btn" data-group-back>
                            <span class="material-icons-outlined">arrow_back</span>
                            Kembali
                        </button>
                        <div style="flex:1;min-width:180px;">
                            <div class="guru-title">{{ $classroom->name }}</div>
                            <div style="font-size:12px;color:var(--text-muted);margin-top:2px;">{{ $classroom->groups_for_dashboard->count() }} kelompok aktif</div>
                        </div>
                        @if($classroom->can_manage_groups)
                            <button type="button" class="db-btn" data-toggle-create-group="{{ $classroom->id }}">
                                <span class="material-icons-outlined">add</span>
                                Buat Kelompok
                            </button>
                        @endif
                    </div>

                    @if($classroom->can_manage_groups)
                        <div class="group-panel" data-create-group-panel="{{ $classroom->id }}" style="display:none;">
                            @if($classroom->group_students->count() > 0 && $classroom->group_classworks->count() > 0)
                                <form method="POST" action="{{ route('groups.store') }}">
                                    @csrf
                                    <input type="hidden" name="class_id" value="{{ $classroom->id }}">
                                    <div class="group-form-grid">
                                        <input class="group-input" type="text" name="name" placeholder="Nama kelompok" required>
                                        <select class="group-select" name="classwork_id" required>
                                            <option value="">Pilih tugas</option>
                                            @foreach($classroom->group_classworks as $classwork)
                                                <option value="{{ $classwork->id }}">{{ $classwork->title }}</option>
                                            @endforeach
                                        </select>
                                        <select class="group-select" name="leader_id" required>
                                            <option value="">Pilih ketua kelompok</option>
                                            @foreach($classroom->group_students as $student)
                                                <option value="{{ $student->user_id }}">{{ $student->user->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div data-member-list="{{ $classroom->id }}" style="margin-top:0.35rem;">
                                        <div class="member-row">
                                            <select class="group-select" name="member_ids[]">
                                                <option value="">Pilih anggota</option>
                                                @foreach($classroom->group_students as $student)
                                                    <option value="{{ $student->user_id }}">{{ $student->user->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div style="display:flex;gap:0.5rem;margin-top:0.75rem;flex-wrap:wrap;">
                                        <button type="button" class="db-btn" data-add-member="{{ $classroom->id }}">
                                            <span class="material-icons-outlined">add</span>
                                            Tambah Anggota
                                        </button>
                                        <button type="submit" class="db-btn">
                                            <span class="material-icons-outlined">save</span>
                                            Simpan Kelompok
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="empty-state" style="padding:1rem;">Butuh siswa dan tugas published sebelum membuat kelompok.</div>
                            @endif
                        </div>
                    @endif

                    <div class="group-grid">
                        @foreach($classroom->groups_for_dashboard as $group)
                            @php
                                $totalSubtasks = $group->subtasks->count();
                                $completedSubtasks = $group->subtasks->where('is_completed', true)->count();
                                $groupProgress = $totalSubtasks > 0 ? round(($completedSubtasks / $totalSubtasks) * 100) : 0;
                            @endphp
                            <div class="db-card">
                                <div style="display:flex;justify-content:space-between;gap:0.75rem;align-items:flex-start;margin-bottom:0.75rem;">
                                    <div style="min-width:0;">
                                        <h3 style="font-weight:700;color:var(--text-primary);font-size:15px;">{{ $group->name }}</h3>
                                        <p style="font-size:12px;color:var(--text-muted);margin-top:2px;">{{ $group->classwork->title }}</p>
                                    </div>
                                    @if($group->is_leader)
                                        <form method="POST" action="{{ route('groups.nudge-all', $group) }}" class="no-ajax" data-group-nudge-form>
                                            @csrf
                                            <button type="submit" class="db-btn nudge-btn" title="Kirim pengingat ke semua anggota">
                                                <span class="material-icons-outlined">notifications_active</span>
                                                Ingatkan Semua
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-secondary);margin-bottom:0.45rem;">
                                    <span>Progress kelompok</span>
                                    <strong style="color:var(--accent);">{{ $groupProgress }}%</strong>
                                </div>
                                <div class="progress-track" style="margin-bottom:1rem;">
                                    <div class="progress-fill" style="width:{{ $groupProgress }}%;"></div>
                                </div>

                                @foreach($group->members as $member)
                                    @php
                                        $memberSubtasks = $group->subtasks->filter(fn ($st) => $st->assigned_to_id === $member->user_id || $st->completed_by_id === $member->user_id);
                                        $memberTotal = $memberSubtasks->count();
                                        $memberDone = $memberSubtasks->where('is_completed', true)->count();
                                        $memberProgress = $memberTotal > 0 ? round(($memberDone / $memberTotal) * 100) : 0;
                                    @endphp
                                    <div class="group-member-card">
                                        <div style="display:flex;justify-content:space-between;gap:0.75rem;align-items:center;margin-bottom:0.45rem;">
                                            <div style="min-width:0;">
                                                <div class="contrib-name">
                                                    {{ $member->user->name }}
                                                    @if($member->is_leader)
                                                        <span style="color:var(--text-muted);font-weight:500;">(Ketua)</span>
                                                    @endif
                                                </div>
                                                <div class="contrib-meta">{{ $memberDone }}/{{ $memberTotal }} sub-task selesai</div>
                                            </div>
                                            <strong style="font-size:12px;color:var(--accent);">{{ $memberProgress }}%</strong>
                                        </div>
                                        <div class="progress-track">
                                            <div class="progress-fill" style="width:{{ $memberProgress }}%;"></div>
                                        </div>
                                        <div style="margin-top:0.45rem;">
                                            @forelse($memberSubtasks as $st)
                                                <div class="subtask-chip">
                                                    <span style="{{ $st->is_completed ? 'color:var(--text-muted);text-decoration:line-through;' : '' }}">{{ $st->title }}</span>
                                                    @if(!$st->is_completed && $st->assigned_to_id === auth()->id())
                                                        <form method="POST" action="{{ route('groups.subtasks.toggle', $st) }}">
                                                            @csrf
                                                            <button type="submit" class="db-btn" style="padding:0.25rem 0.5rem;font-size:11px;">Selesai</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            @empty
                                                <div class="contrib-meta" style="margin-top:0.45rem;">Belum ada sub-task.</div>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach

                                @php $openSubtasks = $group->subtasks->whereNull('assigned_to_id')->where('is_completed', false); @endphp
                                @if($openSubtasks->count() > 0)
                                    <div class="group-section">
                                        <div class="group-section-title">
                                            <span class="material-icons-outlined">task_alt</span>
                                            Sub-task tersedia
                                        </div>
                                        @foreach($openSubtasks as $st)
                                            <div class="subtask-chip">
                                                <span>{{ $st->title }}</span>
                                                <form method="POST" action="{{ route('groups.subtasks.take', $st) }}">
                                                    @csrf
                                                    <button type="submit" class="db-btn" style="padding:0.25rem 0.5rem;font-size:11px;">Ambil</button>
                                                </form>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                @if($group->is_leader)
                                    <form method="POST" action="{{ route('groups.subtasks.store', $group) }}" style="display:flex;gap:0.5rem;margin-top:1rem;">
                                        @csrf
                                        <input class="group-input" type="text" name="title" placeholder="Tambah sub-task baru..." required>
                                        <button type="submit" class="db-btn" style="padding:0.55rem;">
                                            <span class="material-icons-outlined">add</span>
                                        </button>
                                    </form>
                                @endif

                                <div class="group-section">
                                    <div class="group-section-title">
                                        <span class="material-icons-outlined">inventory_2</span>
                                        Shared Sandbox
                                    </div>
                                    <div class="sandbox-list">
                                        @forelse($group->shared_sandbox_files as $file)
                                            <div class="sandbox-item">
                                                <div class="sandbox-file-icon">
                                                    <span class="material-icons-outlined">description</span>
                                                </div>
                                                <div style="min-width:0;flex:1;">
                                                    <div class="sandbox-title">{{ $file->title ?? 'File tanpa nama' }}</div>
                                                    <div class="sandbox-meta">
                                                        {{ $file->contributor?->name ?? 'Anggota' }}
                                                        @if($file->humanFileSize())
                                                            - {{ $file->humanFileSize() }}
                                                        @endif
                                                    </div>
                                                </div>
                                                @if($file->url)
                                                    <a href="{{ $file->url }}" download="{{ $file->title }}" class="sandbox-download" title="Download">
                                                        <span class="material-icons-outlined">download</span>
                                                    </a>
                                                @endif
                                            </div>
                                        @empty
                                            <div class="empty-state" style="padding:1.25rem 0.75rem;">
                                                <span class="material-icons-outlined">folder_open</span>
                                                Belum ada file yang terkumpul.
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        @endif

    </div>

    <script>
        (() => {
            if (window.groupModeEventsBound) return;
            window.groupModeEventsBound = true;

            const showPanel = (panel) => {
                panel.style.display = 'block';
                requestAnimationFrame(() => panel.classList.add('is-active'));
            };

            const hidePanel = (panel) => {
                panel.classList.remove('is-active');
                window.setTimeout(() => {
                    if (!panel.classList.contains('is-active')) {
                        panel.style.display = 'none';
                    }
                }, 210);
            };

            document.addEventListener('click', (event) => {
                const openButton = event.target.closest('[data-open-class]');
                if (openButton) {
                    const classList = document.getElementById('group-class-list');
                    const details = document.querySelectorAll('[data-class-detail]');
                    const target = document.querySelector(`[data-class-detail="${openButton.dataset.openClass}"]`);

                    if (!classList || !target) return;

                    hidePanel(classList);
                    details.forEach((detail) => hidePanel(detail));
                    window.setTimeout(() => showPanel(target), 210);
                    return;
                }

                if (event.target.closest('[data-group-back]')) {
                    const classList = document.getElementById('group-class-list');
                    const details = document.querySelectorAll('[data-class-detail]');

                    details.forEach((detail) => hidePanel(detail));
                    if (classList) {
                        window.setTimeout(() => showPanel(classList), 210);
                    }
                    return;
                }

                const toggleButton = event.target.closest('[data-toggle-create-group]');
                if (toggleButton) {
                    const panel = document.querySelector(`[data-create-group-panel="${toggleButton.dataset.toggleCreateGroup}"]`);
                    if (!panel) return;

                    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
                    return;
                }

                const addButton = event.target.closest('[data-add-member]');
                if (addButton) {
                    const list = document.querySelector(`[data-member-list="${addButton.dataset.addMember}"]`);
                    const firstRow = list?.querySelector('.member-row');

                    if (!list || !firstRow) return;

                    const row = firstRow.cloneNode(true);
                    const select = row.querySelector('select');
                    if (select) select.value = '';
                    list.appendChild(row);
                }
            });

            document.addEventListener('submit', async (event) => {
                const form = event.target.closest('[data-group-nudge-form]');
                if (!form) return;

                event.preventDefault();

                const button = form.querySelector('button[type="submit"]');
                const originalHtml = button?.innerHTML;

                if (button) {
                    button.disabled = true;
                    button.innerHTML = '<span class="material-icons-outlined">hourglass_top</span> Mengirim';
                }

                try {
                    const response = await fetch(form.action, {
                        method: form.method || 'POST',
                        body: new FormData(form),
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        credentials: 'same-origin',
                    });

                    const data = await response.json().catch(() => ({}));

                    if (!response.ok) {
                        throw new Error(data.message || 'Gagal mengirim pengingat');
                    }

                    Toastify({
                        text: data.message || 'Pengingat berhasil dikirim',
                        duration: 3000,
                        gravity: 'top',
                        position: 'right',
                        style: { background: '#3B6D40', borderRadius: '10px' }
                    }).showToast();
                } catch (error) {
                    Toastify({
                        text: error.message || 'Gagal mengirim pengingat',
                        duration: 3500,
                        gravity: 'top',
                        position: 'right',
                        style: { background: '#8B2010', borderRadius: '10px' }
                    }).showToast();
                } finally {
                    if (button) {
                        button.disabled = false;
                        button.innerHTML = originalHtml;
                    }
                }
            });
        })();
    </script>
</x-layouts.app>
