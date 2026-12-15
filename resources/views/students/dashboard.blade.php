@extends('students.app')

@section('title', 'Dashboard')

@section('content')
<style>
    :root {
        --primary: #1e40af;
        --primary-light: #3b82f6;
        --primary-dark: #1e3a8a;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --info: #0ea5e9;
        --text-primary: #1e293b;
        --text-secondary: #64748b;
        --text-muted: #94a3b8;
        --bg-card: #ffffff;
        --bg-hover: #f8fafc;
        --border-color: #e2e8f0;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --radius-md: 8px;
        --radius-lg: 12px;
    }

    .attendance-overview {
        position: relative;
        overflow: hidden;
        margin: 0 0 1.5rem;
        padding: 1.5rem;
        border-radius: 18px;
        background: linear-gradient(120deg, #10243d 0%, #173b60 66%, #1c5474 100%);
        color: #fff;
        box-shadow: 0 15px 34px rgba(16, 36, 61, .16);
        animation: attendanceRise .55s cubic-bezier(.22, 1, .36, 1) both;
    }

    .attendance-overview::after {
        position: absolute;
        top: -95px;
        right: 20%;
        width: 220px;
        height: 220px;
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .attendance-main {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding-bottom: 20px;
    }

    .attendance-copy { min-width: 0; }
    .attendance-eyebrow {
        margin: 0 0 .45rem;
        color: #8ed8ee;
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .attendance-title {
        margin: 0;
        color: #fff;
        font-family: Georgia, 'Times New Roman', serif;
        font-size: clamp(1.35rem, 3vw, 1.8rem);
    }

    .attendance-description {
        max-width: 480px;
        margin: .45rem 0 1rem;
        color: #c3d2e1;
        font-size: .84rem;
    }

    .attendance-open-button {
        display: inline-flex;
        align-items: center;
        gap: .55rem;
        min-height: 42px;
        padding: .65rem .95rem;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 10px;
        background: rgba(255,255,255,.1);
        color: #fff;
        font-size: .78rem;
        font-weight: 750;
        transition: background .2s ease, transform .2s ease;
    }

    .attendance-open-button:hover {
        transform: translateY(-2px);
        background: rgba(255,255,255,.18);
        color: #fff;
    }

    .attendance-meter {
        display: grid;
        width: 112px;
        height: 112px;
        flex: 0 0 112px;
        place-items: center;
        border-radius: 50%;
        background: conic-gradient(#67d0c0 var(--attendance-value), rgba(255,255,255,.16) 0);
        box-shadow: 0 0 0 8px rgba(255,255,255,.04);
        animation: attendanceMeter .85s .15s ease-out both;
    }

    .attendance-meter-inner {
        display: grid;
        width: 92px;
        height: 92px;
        align-content: center;
        justify-items: center;
        border-radius: 50%;
        background: #173b60;
    }

    .attendance-meter strong { font-size: 1.35rem; line-height: 1.1; }
    .attendance-meter span { margin-top: 4px; color: #c3d2e1; font-size: .65rem; }

    .attendance-stats {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
    }

    .attendance-stat {
        min-width: 0;
        padding: .75rem .85rem;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 11px;
        background: rgba(255,255,255,.07);
        animation: attendanceRise .45s ease-out both;
    }

    .attendance-stat:nth-child(2) { animation-delay: .06s; }
    .attendance-stat:nth-child(3) { animation-delay: .12s; }
    .attendance-stat:nth-child(4) { animation-delay: .18s; }
    .attendance-stat span,
    .attendance-stat strong { display: block; }
    .attendance-stat span { overflow: hidden; color: #c3d2e1; font-size: .68rem; text-overflow: ellipsis; white-space: nowrap; }
    .attendance-stat strong { margin-top: .2rem; color: #fff; font-size: 1.1rem; }

    .attendance-modal-content {
        overflow: hidden;
        border: 0;
        border-radius: 18px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .24);
    }

    .attendance-modal-header {
        padding: 1.15rem 1.35rem;
        border: 0;
        background: #132b47;
        color: #fff;
    }

    .attendance-modal-header .modal-title {
        font-family: Georgia, 'Times New Roman', serif;
        font-size: 1.35rem;
    }

    .attendance-modal-header .btn-close { filter: invert(1); }
    .attendance-modal-content .modal-body { padding: 1.15rem; background: #f7f9fc; }
    .attendance-modal-note {
        margin: 0 0 1rem;
        padding: .75rem .85rem;
        border: 1px solid #dce8f5;
        border-radius: 10px;
        background: #eff6fd;
        color: #49627c;
        font-size: .78rem;
        line-height: 1.5;
    }

    .attendance-records { display: grid; gap: .7rem; }
    .attendance-record {
        display: grid;
        grid-template-columns: 76px minmax(0, 1fr) auto;
        align-items: center;
        gap: .85rem;
        padding: .85rem;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        background: #fff;
        animation: attendanceRise .4s ease-out both;
    }

    .attendance-record:nth-child(2) { animation-delay: .04s; }
    .attendance-record:nth-child(3) { animation-delay: .08s; }
    .attendance-record:nth-child(4) { animation-delay: .12s; }
    .attendance-date {
        display: grid;
        min-height: 58px;
        align-content: center;
        justify-items: center;
        border-radius: 10px;
        background: #eff4fa;
        color: #334e6b;
        font-size: .68rem;
        font-weight: 800;
        text-align: center;
    }

    .attendance-date i { margin-bottom: 3px; color: #4774a3; font-size: 1rem; }
    .attendance-record-copy { min-width: 0; }
    .attendance-record-copy strong {
        display: block;
        overflow-wrap: anywhere;
        color: #1d2939;
        font-size: .84rem;
    }
    .attendance-record-copy small { color: #7d8795; font-size: .7rem; }
    .attendance-record-state { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 6px; }
    .attendance-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: .28rem .5rem;
        border-radius: 999px;
        font-size: .64rem;
        font-weight: 800;
        white-space: nowrap;
    }
    .attendance-pill.present,
    .attendance-pill.approved { background: #dcf5e9; color: #16885e; }
    .attendance-pill.late,
    .attendance-pill.pending { background: #fff3d6; color: #93670c; }
    .attendance-pill.absent { background: #feeeee; color: #b42318; }
    .attendance-pill.other { background: #eef1f5; color: #667085; }
    .attendance-record-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 5px; }
    .attendance-record-actions .btn { font-size: .69rem; }
    .attendance-empty {
        padding: 2rem 1rem;
        border: 1px dashed #d4dde8;
        border-radius: 12px;
        color: #748093;
        text-align: center;
    }
    .attendance-empty i { display: block; margin-bottom: .45rem; color: #9aa8b9; font-size: 1.6rem; }

    @keyframes attendanceRise {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes attendanceMeter {
        from { transform: scale(.85); opacity: .4; }
        to { transform: scale(1); opacity: 1; }
    }

    @media (prefers-reduced-motion: reduce) {
        .attendance-overview, .attendance-meter, .attendance-stat, .attendance-record { animation: none; }
        .attendance-open-button { transition: none; }
    }

    /* Welcome Section */
    .welcome-header {
        margin-bottom: 1rem;
    }

    .welcome-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.375rem;
        line-height: 1.3;
    }

    .welcome-subtitle {
        font-size: 0.9375rem;
        color: var(--text-secondary);
        margin: 0;
    }

    .quick-access-section {
        margin-bottom: 1.75rem;
    }

    .quick-access-heading {
        margin-bottom: 0.85rem;
        color: var(--text-primary);
        font-size: 1rem;
        font-weight: 700;
    }

    .quick-access-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.9rem;
    }

    .quick-access-card {
        display: flex;
        min-width: 0;
        min-height: 96px;
        align-items: center;
        gap: 0.85rem;
        padding: 1rem;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        background: var(--bg-card);
        box-shadow: var(--shadow-sm);
        color: var(--text-primary);
        text-decoration: none;
        transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease;
    }

    .quick-access-card:hover {
        transform: translateY(-2px);
        border-color: #93b4f7;
        box-shadow: var(--shadow-md);
        color: var(--text-primary);
    }

    .quick-access-card:focus-visible {
        outline: 3px solid rgba(59, 130, 246, .35);
        outline-offset: 2px;
    }

    .quick-access-icon {
        display: grid;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        place-items: center;
        border-radius: 12px;
        background: #eff6ff;
        color: var(--primary);
        font-size: 1.2rem;
    }

    .quick-access-copy {
        min-width: 0;
        flex: 1;
    }

    .quick-access-copy strong,
    .quick-access-copy span {
        display: block;
    }

    .quick-access-copy strong {
        margin-bottom: 0.2rem;
        font-size: 0.9rem;
        font-weight: 700;
    }

    .quick-access-copy span {
        color: var(--text-secondary);
        font-size: 0.76rem;
        line-height: 1.4;
    }

    .quick-access-arrow {
        flex: 0 0 auto;
        color: var(--text-muted);
    }

    .profile-reminder-modal .modal-content {
        overflow: hidden;
        border: 0;
        border-radius: 18px;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .24);
    }

    .profile-reminder-modal .modal-header {
        align-items: flex-start;
        padding: 1.5rem 1.5rem 0;
        border: 0;
    }

    .profile-reminder-icon {
        display: grid;
        width: 48px;
        height: 48px;
        place-items: center;
        border-radius: 14px;
        background: #fff7e6;
        color: #b7791f;
        font-size: 1.25rem;
    }

    .profile-reminder-modal .modal-body {
        padding: 1rem 1.5rem 1.5rem;
    }

    .profile-reminder-eyebrow {
        margin: 0 0 .45rem;
        color: #b7791f;
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .profile-reminder-title {
        margin: 0 0 .6rem;
        color: var(--text-primary);
        font-size: 1.45rem;
        font-weight: 750;
        letter-spacing: -.03em;
    }

    .profile-reminder-copy {
        margin: 0;
        color: var(--text-secondary);
        line-height: 1.65;
    }

    .profile-deadline {
        display: flex;
        align-items: flex-start;
        gap: .7rem;
        margin-top: 1rem;
        padding: .8rem .9rem;
        border: 1px solid #f2d69a;
        border-radius: 10px;
        background: #fffaf0;
        color: #805a18;
        font-size: .86rem;
        font-weight: 700;
    }

    .profile-missing-fields {
        margin-top: 1rem;
        color: var(--text-secondary);
        font-size: .84rem;
    }

    .profile-missing-fields ul {
        display: flex;
        flex-wrap: wrap;
        gap: .4rem;
        margin: .55rem 0 0;
        padding: 0;
        list-style: none;
    }

    .profile-missing-fields li {
        padding: .3rem .55rem;
        border-radius: 99px;
        background: #f1f5f9;
        color: #475569;
    }

    .profile-countdown-label {
        display: block;
        margin: 1.15rem 0 .55rem;
        color: #64748b;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .profile-countdown {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .55rem;
    }

    .profile-countdown-unit {
        padding: .65rem .35rem;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        text-align: center;
    }

    .profile-countdown-unit strong,
    .profile-countdown-unit span {
        display: block;
    }

    .profile-countdown-unit strong {
        color: #0f172a;
        font-size: 1.2rem;
        font-variant-numeric: tabular-nums;
        line-height: 1.2;
    }

    .profile-countdown-unit span {
        margin-top: .2rem;
        color: #64748b;
        font-size: .64rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .profile-gate {
        display: grid;
        min-height: min(68vh, 640px);
        place-items: center;
        padding: clamp(1rem, 4vw, 3rem);
        border: 1px solid #dbe4ef;
        border-radius: 22px;
        background:
            radial-gradient(ellipse at 12% 0%, rgba(245, 158, 11, .13), transparent 38%),
            linear-gradient(145deg, #f8fafc, #edf3fa);
    }

    .profile-gate-card {
        width: min(100%, 700px);
        padding: clamp(1.5rem, 5vw, 3.25rem);
        border: 1px solid rgba(255, 255, 255, .9);
        border-radius: 20px;
        background: rgba(255, 255, 255, .94);
        box-shadow: 0 24px 70px rgba(15, 23, 42, .12);
    }

    .profile-gate-icon {
        display: grid;
        width: 54px;
        height: 54px;
        margin-bottom: 1.4rem;
        place-items: center;
        border-radius: 16px;
        background: #fff3d6;
        color: #a16207;
        font-size: 1.45rem;
    }

    .profile-gate-title {
        margin: 0 0 .65rem;
        color: #0f172a;
        font-size: clamp(1.5rem, 4vw, 2rem);
        font-weight: 800;
        letter-spacing: -.04em;
    }

    .profile-gate-copy {
        max-width: 560px;
        margin-bottom: 1.25rem;
        color: #475569;
        line-height: 1.7;
    }

    .profile-gate-card .profile-missing-fields {
        margin-bottom: 1.5rem;
    }

    .profile-reminder-modal .modal-footer {
        gap: .5rem;
        padding: 0 1.5rem 1.5rem;
        border: 0;
    }

    .profile-reminder-modal .modal-footer .btn {
        margin: 0;
    }

    @media (max-width: 991.98px) {
        .quick-access-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-title i {
        color: var(--primary);
    }

    /* Info Cards */
    .info-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        height: 100%;
    }

    .info-card-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--bg-hover);
    }

    .info-card-header h4 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-card-header h4 i {
        color: var(--primary);
    }

    .info-card-body {
        padding: 1.25rem;
    }

    /* Token Balance Display */
    .token-overview {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border-radius: var(--radius-md);
        padding: 1.25rem;
        color: #fff;
    }

    .token-balance-display {
        margin-bottom: 1rem;
    }

    .balance-amount {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.75rem;
    }

    .balance-amount .token-icon {
        font-size: 2rem;
        opacity: 0.9;
    }

    .balance-amount .balance-number {
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1;
    }

    .balance-amount .balance-label {
        font-size: 0.875rem;
        opacity: 0.9;
    }

    .balance-details {
        display: flex;
        gap: 1.5rem;
        font-size: 0.875rem;
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .token-actions .btn {
        margin-bottom: 0.5rem;
        min-height: 40px;
    }

    /* Subscription Cards */
    .subscription-card {
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 1.25rem;
        background: var(--bg-card);
        transition: all 0.2s ease;
        height: 100%;
    }

    .subscription-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .subscription-card.recommended {
        border-color: var(--primary);
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
    }

    .recommended-badge {
        background: linear-gradient(135deg, var(--warning), #d97706);
        color: #fff;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        margin-bottom: 0.75rem;
    }

    .subscription-header h5 {
        font-size: 1.125rem;
        font-weight: 600;
        margin-bottom: 0.375rem;
    }

    .subscription-price {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary);
    }

    .subscription-price .price-period {
        font-size: 0.875rem;
        font-weight: 400;
        color: var(--text-secondary);
    }

    .subscription-tokens {
        font-size: 0.9375rem;
        color: var(--text-secondary);
        margin-bottom: 0.75rem;
    }

    .subscription-tokens i {
        color: var(--warning);
    }

    .feature-item {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin-bottom: 0.375rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Live Class Alert */
    .live-class-alert {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        color: #fff;
    }

    .live-class-icon {
        font-size: 2rem;
        opacity: 0.9;
    }

    .live-class-content {
        flex: 1;
    }

    .live-class-content h5 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .live-class-content p {
        font-size: 0.875rem;
        margin-bottom: 0.25rem;
        opacity: 0.9;
    }

    .live-class-content small {
        font-size: 0.75rem;
        opacity: 0.8;
    }

    .btn-join {
        background: #fff;
        color: var(--primary);
        border: none;
        padding: 0.5rem 1rem;
        border-radius: var(--radius-md);
        font-weight: 600;
        font-size: 0.875rem;
        min-height: 40px;
    }

    .btn-join:hover {
        background: var(--bg-hover);
    }

    /* Announcement Items */
    .announcement-item {
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .announcement-item:last-child {
        border-bottom: none;
    }

    .announcement-content h6 {
        font-size: 0.9375rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--text-primary);
    }

    .announcement-body {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin-bottom: 0.75rem;
        line-height: 1.5;
        max-height: 100px;
        overflow-y: auto;
    }

    .announcement-meta {
        font-size: 0.75rem;
        color: var(--text-muted);
    }

    /* Exam Items */
    .exam-item {
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .exam-item:last-child {
        border-bottom: none;
    }

    .exam-content h6 {
        font-size: 0.9375rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .exam-date {
        font-size: 0.8125rem;
        color: var(--text-secondary);
        margin-bottom: 0.25rem;
    }

    .exam-tokens {
        font-size: 0.8125rem;
        color: var(--text-muted);
    }

    .status-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-weight: 500;
    }

    .status-badge.completed {
        background: #dcfce7;
        color: #166534;
    }

    .status-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-badge.insufficient-tokens {
        background: #fee2e2;
        color: #991b1b;
    }

    /* Resource Cards */
    .alx-card {
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        overflow: hidden;
        background: var(--bg-card);
        transition: all 0.2s ease;
        height: 100%;
    }

    .alx-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
    }

    .alx-card-header {
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
        position: relative;
    }

    .alx-card-header.resources {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
    }

    .alx-share-btn {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid var(--border-color);
        border-radius: 4px;
        padding: 0.375rem;
        color: var(--text-secondary);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .alx-share-btn:hover {
        background: #fff;
        color: var(--primary);
    }

    .alx-card-title {
        font-size: 0.9375rem;
        font-weight: 600;
        margin-bottom: 0.375rem;
        color: var(--text-primary);
        padding-right: 2rem;
    }

    .alx-card-subtitle {
        font-size: 0.8125rem;
        color: var(--text-secondary);
    }

    .alx-card-body {
        padding: 1rem;
    }

    .alx-meta-info {
        display: flex;
        gap: 1rem;
        margin-bottom: 0.75rem;
    }

    .alx-meta-item {
        font-size: 0.8125rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .alx-type-badges {
        display: flex;
        gap: 0.375rem;
        flex-wrap: wrap;
        margin-bottom: 0.75rem;
    }

    .alx-type-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-weight: 500;
    }

    .alx-card-price {
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
    }

    .alx-card-price.free {
        color: var(--success);
    }

    .alx-card-price.paid {
        color: var(--primary);
    }

    .alx-card-actions {
        display: flex;
        gap: 0.5rem;
    }

    .alx-btn {
        flex: 1;
        padding: 0.5rem;
        border-radius: var(--radius-md);
        font-size: 0.8125rem;
        font-weight: 500;
        text-align: center;
        text-decoration: none;
        min-height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.375rem;
    }

    .alx-btn-secondary {
        background: var(--bg-hover);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
    }

    .alx-btn-secondary:hover {
        background: var(--border-color);
    }

    .alx-btn-success {
        background: var(--success);
        color: #fff;
        border: none;
    }

    .alx-btn-success:hover {
        background: #059669;
    }

    /* Countdown Timer */
    .countdown-timer {
        text-align: center;
    }

    .countdown-display {
        display: flex;
        justify-content: center;
        gap: 0.75rem;
        margin: 1.5rem 0;
        flex-wrap: wrap;
    }

    .countdown-segment {
        background: var(--bg-hover);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 0.75rem 1rem;
        min-width: 70px;
    }

    .countdown-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary);
        line-height: 1;
        margin-bottom: 0.25rem;
    }

    .countdown-label {
        font-size: 0.6875rem;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* Payment Modal */
    .payment-modal-dialog {
        max-width: 470px;
    }

    .modal.fade .payment-modal-dialog {
        transform: translateY(18px) scale(.985);
        transition: transform .28s cubic-bezier(.2, .75, .25, 1);
    }

    .modal.show .payment-modal-dialog {
        transform: translateY(0) scale(1);
    }

    .payment-modal {
        overflow: hidden;
        border: 1px solid rgba(18, 38, 63, .08);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 28px 80px rgba(13, 30, 52, .28);
        animation: paymentModalIn .38s cubic-bezier(.2, .75, .25, 1) both;
    }

    .payment-modal__header {
        display: flex;
        align-items: center;
        gap: .9rem;
        padding: 1.15rem 1.35rem;
        border: 0;
        background: linear-gradient(118deg, #10243d, #174d63);
        color: #fff;
    }

    .payment-modal__icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 13px;
        background: rgba(255, 255, 255, .12);
        color: #b7eee0;
        font-size: 1.1rem;
    }

    .payment-modal__heading {
        min-width: 0;
        flex: 1;
    }

    .payment-modal__eyebrow {
        display: block;
        margin-bottom: .12rem;
        color: #a4d8d2;
        font-size: .64rem;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .payment-modal__header .modal-title {
        margin: 0;
        color: #fff;
        font-size: 1.08rem;
        font-weight: 750;
        letter-spacing: -.02em;
    }

    .payment-modal__header .btn-close {
        filter: invert(1);
        opacity: .75;
    }

    .payment-modal__header .btn-close:hover {
        opacity: 1;
    }

    .payment-modal__body {
        padding: 1.3rem 1.35rem 1.15rem;
        background: #f7f9fb;
    }

    .payment-modal__summary {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-bottom: 1.2rem;
    }

    .payment-modal__summary span {
        display: inline-flex;
        align-items: center;
        min-height: 28px;
        padding: .3rem .6rem;
        border: 1px solid #e3eaf0;
        border-radius: 999px;
        background: #fff;
        color: #536478;
        font-size: .7rem;
        font-weight: 650;
    }

    .payment-modal__summary span::before {
        width: 6px;
        height: 6px;
        margin-right: .4rem;
        border-radius: 50%;
        background: #3a9d8f;
        content: "";
    }

    @keyframes paymentModalIn {
        from { opacity: .7; }
        to { opacity: 1; }
    }

    .payment-modal__amount-label {
        display: block;
        margin-bottom: .5rem;
        color: #25364b;
        font-size: .8rem;
        font-weight: 750;
    }

    .payment-modal__amount-wrap {
        position: relative;
    }

    .payment-modal__amount-wrap .form-control {
        min-height: 52px;
        padding: .7rem 4.2rem .7rem .95rem;
        border: 1px solid #d6e0e8;
        border-radius: 12px;
        background: #fff;
        color: #142a40;
        font-size: 1.16rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        box-shadow: 0 2px 6px rgba(18, 38, 63, .035);
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .payment-modal__amount-wrap .form-control:focus {
        border-color: #3a9d8f;
        box-shadow: 0 0 0 4px rgba(58, 157, 143, .14);
    }

    .payment-modal__currency {
        position: absolute;
        top: 50%;
        right: .9rem;
        color: #718094;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .04em;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .payment-modal__help {
        display: block;
        margin-top: .55rem;
        color: #758398;
        font-size: .72rem;
    }

    .payment-modal__error {
        display: flex;
        align-items: flex-start;
        gap: .55rem;
        margin: 1rem 0 0;
        padding: .75rem .85rem;
        border: 1px solid #f1c7c5;
        border-radius: 11px;
        background: #fff1f0;
        color: #9c3430;
        font-size: .78rem;
        line-height: 1.45;
    }

    .payment-modal__footer {
        display: flex;
        align-items: center;
        gap: .55rem;
        padding: 1rem 1.35rem;
        border-top: 1px solid #e9edf1;
        background: #fff;
    }

    .payment-modal__secure-note {
        display: flex;
        align-items: center;
        gap: .4rem;
        margin-right: auto;
        color: #78869a;
        font-size: .67rem;
    }

    .payment-modal__secure-note i {
        color: #388d81;
    }

    .payment-modal__submit {
        min-height: 42px;
        padding-inline: 1rem;
        border: 0;
        border-radius: 10px;
        background: #176f68;
        font-size: .78rem;
        font-weight: 750;
        transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
    }

    .payment-modal__submit:hover:not(:disabled) {
        transform: translateY(-1px);
        background: #125b56;
        box-shadow: 0 7px 16px rgba(23, 111, 104, .2);
    }

    .payment-modal__submit:disabled {
        cursor: wait;
        opacity: .78;
    }

    .payment-form label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-primary);
    }

    @media (max-width: 575px) {
        .payment-modal-dialog { margin: .75rem; }
        .payment-modal__header,
        .payment-modal__body { padding-inline: 1rem; }
        .payment-modal__footer {
            align-items: stretch;
            flex-direction: column-reverse;
            padding: 1rem;
        }
        .payment-modal__secure-note { margin: 0; justify-content: center; }
        .payment-modal__footer .btn { width: 100%; }
    }

    @media (prefers-reduced-motion: reduce) {
        .modal.fade .payment-modal-dialog,
        .payment-modal,
        .payment-modal__amount-wrap .form-control,
        .payment-modal__submit {
            animation: none;
            transition: none;
        }
    }

    /* Responsive Styles */
    @media (max-width: 1024px) {
        .welcome-title {
            font-size: 1.375rem;
        }

        .balance-amount .balance-number {
            font-size: 2.25rem;
        }
    }

    @media (max-width: 768px) {
        .welcome-header {
            margin-bottom: 1.25rem;
        }

        .welcome-title {
            font-size: 1.25rem;
        }

        .welcome-subtitle {
            font-size: 0.875rem;
        }

        .section-title {
            font-size: 1rem;
        }

        .info-card-header {
            padding: 0.875rem 1rem;
        }

        .info-card-header h4 {
            font-size: 0.9375rem;
        }

        .info-card-body {
            padding: 1rem;
        }

        .token-overview {
            padding: 1rem;
        }

        .balance-amount .balance-number {
            font-size: 2rem;
        }

        .balance-details {
            flex-direction: column;
            gap: 0.5rem;
        }

        .countdown-display {
            gap: 0.5rem;
        }

        .countdown-segment {
            min-width: 55px;
            padding: 0.5rem 0.75rem;
        }

        .countdown-value {
            font-size: 1.25rem;
        }

        .countdown-label {
            font-size: 0.625rem;
        }

        .live-class-alert {
            flex-direction: column;
            text-align: center;
        }

        .live-class-icon {
            font-size: 1.5rem;
        }

        .btn-join {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .welcome-title {
            font-size: 1.125rem;
        }

        .welcome-subtitle {
            font-size: 0.8125rem;
        }

        .section-title {
            font-size: 0.9375rem;
        }

        .info-card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .info-card-header .btn {
            width: 100%;
        }

        .token-actions .btn {
            width: 100%;
        }

        .subscription-card {
            padding: 1rem;
        }

        .alx-card-actions {
            flex-direction: column;
        }

        .alx-btn {
            width: 100%;
        }
    }

    @media (max-width: 575.98px) {
        .attendance-overview { padding: 1.1rem; border-radius: 14px; }
        .attendance-main { align-items: flex-start; gap: 12px; }
        .attendance-description { font-size: .77rem; }
        .attendance-meter { width: 84px; height: 84px; flex-basis: 84px; }
        .attendance-meter-inner { width: 68px; height: 68px; }
        .attendance-meter strong { font-size: 1.05rem; }
        .attendance-meter span { font-size: .58rem; }
        .attendance-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 7px; }
        .attendance-stat { padding: .6rem .65rem; }
        .attendance-stat span { font-size: .62rem; }
        .attendance-modal-content .modal-body { padding: .85rem; }
        .attendance-modal-header { padding: .9rem 1rem; }
        .attendance-record { grid-template-columns: 54px minmax(0, 1fr); align-items: start; gap: .65rem; padding: .7rem; }
        .attendance-date { min-height: 52px; font-size: .62rem; }
        .attendance-record-actions { grid-column: 2; justify-content: flex-start; }
        .attendance-record-actions .btn { flex: 1 1 auto; }
        .quick-access-grid {
            grid-template-columns: 1fr;
            gap: .65rem;
        }

        .quick-access-card {
            min-height: 82px;
            padding: .8rem;
        }

        .profile-reminder-modal .modal-header {
            padding: 1.1rem 1.1rem 0;
        }

        .profile-reminder-modal .modal-body {
            padding: .9rem 1.1rem 1.1rem;
        }

        .profile-reminder-modal .modal-footer {
            padding: 0 1.1rem 1.1rem;
        }

        .profile-reminder-title {
            font-size: 1.25rem;
        }
    }

    @media (max-width: 360px) {
        .attendance-main { flex-direction: column-reverse; }
        .attendance-meter { position: absolute; top: 0; right: 0; }
        .attendance-copy { padding-right: 88px; }
        .attendance-title { font-size: 1.25rem; }
        .attendance-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .attendance-stat span { white-space: normal; }
        .countdown-display {
            gap: 0.375rem;
        }

        .countdown-segment {
            min-width: 45px;
            padding: 0.375rem 0.5rem;
        }

        .countdown-value {
            font-size: 1.125rem;
        }
    }
</style>

<div class="container-fluid p-0">
    @if($activeStudentCardActionNotice)
        <div class="modal fade" id="studentCardActionModal" tabindex="-1"
             aria-labelledby="studentCardActionTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                    <div class="modal-header border-0 px-4 py-4 text-white"
                         style="background: linear-gradient(125deg, #14233a, #1b5359);">
                        <div>
                            <span class="d-block mb-1 text-uppercase fw-bold" style="font-size: .68rem; letter-spacing: .14em; color: #b7d8d1;">
                                Student records
                            </span>
                            <h2 class="modal-title fs-5 fw-bold" id="studentCardActionTitle">Action needed for your student card</h2>
                        </div>
                        <button type="button" class="btn-close btn-close-white ms-3" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-4 py-4">
                        <p class="mb-3 text-secondary">Your card is not ready to be issued yet. Please complete the outstanding item(s) below.</p>

                        @if($activeStudentCardActionNotice->missing_profile_fields)
                            <section class="mb-3 rounded-3 border p-3" style="border-color: #f0d7b4 !important; background: #fffaf2;">
                                <h3 class="h6 mb-2 fw-bold" style="color: #815323;">Complete your profile</h3>
                                <ul class="mb-3 ps-3">
                                    @foreach($activeStudentCardActionNotice->missing_profile_fields as $field)
                                        <li class="mb-1">{{ $field }}</li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('students.profile') }}" class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-person-vcard me-1" aria-hidden="true"></i>Review profile
                                </a>
                            </section>
                        @endif

                        @if((float) $activeStudentCardActionNotice->amount_due > 0)
                            <section class="rounded-3 border p-3" style="border-color: #c9e2dd !important; background: #f2faf8;">
                                <h3 class="h6 mb-2 fw-bold" style="color: #205f62;">Pay the remaining card fee</h3>
                                <p class="mb-3 text-secondary">
                                    Outstanding balance:
                                    <strong class="text-dark">{{ number_format((float) $activeStudentCardActionNotice->amount_due, 0) }} RWF</strong>
                                </p>
                                <a href="{{ route('student.payment') }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-credit-card me-1" aria-hidden="true"></i>Open payments
                                </a>
                            </section>
                        @endif
                    </div>
                    <div class="modal-footer border-0 bg-light px-4 py-3">
                        <span class="me-auto small text-secondary">This reminder will close when your card requirements are complete.</span>
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Got it</button>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var cardActionModal = document.getElementById('studentCardActionModal');
                if (cardActionModal && window.bootstrap && window.bootstrap.Modal) {
                    window.bootstrap.Modal.getOrCreateInstance(cardActionModal).show();
                }
            });
        </script>
    @endif

    @if($profileAccessRestricted)
        <section class="profile-gate" aria-labelledby="profileGateTitle">
            <div class="profile-gate-card">
                <div class="profile-gate-icon" aria-hidden="true">
                    <i class="bi bi-person-lock"></i>
                </div>
                <p class="profile-reminder-eyebrow">Profile completion required</p>
                <h1 class="profile-gate-title" id="profileGateTitle">Complete your profile to continue</h1>
                <p class="profile-gate-copy">
                    The profile deadline has passed. Until your details are complete, access to the student portal is paused.
                    Update your profile to restore access to your courses, test skills, and other student services.
                </p>
                @if(count($profileMissingFields))
                    <div class="profile-missing-fields">
                        <strong>Still needed</strong>
                        <ul>
                            @foreach($profileMissingFields as $field)
                                <li>{{ $field }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <a href="{{ route('students.profile') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-pencil-square me-2" aria-hidden="true"></i>Complete your profile
                </a>
            </div>
        </section>
    @else
    <!-- Welcome Header -->
    <div class="welcome-header">
        <h1 class="welcome-title">Welcome back, {{ $student->full_name ?? 'Student' }}!</h1>
        <p class="welcome-subtitle">Track your academic progress and manage your fees</p>
    </div>

    @if($showProfileReminder)
        <div class="modal fade profile-reminder-modal" id="profileReminderModal" tabindex="-1"
             aria-labelledby="profileReminderTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="profile-reminder-icon" aria-hidden="true">
                            <i class="bi bi-person-vcard"></i>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="profile-reminder-eyebrow">Student profile update</p>
                        <h2 class="profile-reminder-title" id="profileReminderTitle">Please complete your profile</h2>
                        <p class="profile-reminder-copy">
                            Update your personal, contact, and identification information so the school has your correct details.
                        </p>
                        <div class="profile-deadline">
                            <i class="bi bi-clock-history" aria-hidden="true"></i>
                            <span>Please complete this before {{ $profileDeadline->format('l, F j, Y \a\t g:i A') }} (Kigali time).</span>
                        </div>
                        <span class="profile-countdown-label">Time remaining</span>
                        <div class="profile-countdown" id="profileDeadlineCountdown"
                             data-deadline="{{ $profileDeadline->toIso8601String() }}"
                             role="timer" aria-label="Time remaining to complete your profile">
                            <div class="profile-countdown-unit"><strong data-countdown-days>--</strong><span>Days</span></div>
                            <div class="profile-countdown-unit"><strong data-countdown-hours>--</strong><span>Hours</span></div>
                            <div class="profile-countdown-unit"><strong data-countdown-minutes>--</strong><span>Minutes</span></div>
                            <div class="profile-countdown-unit"><strong data-countdown-seconds>--</strong><span>Seconds</span></div>
                        </div>
                        @if(count($profileMissingFields))
                            <div class="profile-missing-fields">
                                <strong>Still needed</strong>
                                <ul>
                                    @foreach($profileMissingFields as $field)
                                        <li>{{ $field }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Remind me later</button>
                        <a href="{{ route('students.profile') }}" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-1" aria-hidden="true"></i>Complete profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var cardActionModal = document.getElementById('studentCardActionModal');
                var reminderModal = document.getElementById('profileReminderModal');
                if (!cardActionModal && reminderModal && window.bootstrap && window.bootstrap.Modal) {
                    window.bootstrap.Modal.getOrCreateInstance(reminderModal).show();
                }

                var countdown = document.getElementById('profileDeadlineCountdown');
                if (!countdown) {
                    return;
                }

                var deadline = new Date(countdown.dataset.deadline).getTime();
                function updateCountdown() {
                    var remainingSeconds = Math.ceil((deadline - Date.now()) / 1000);
                    if (remainingSeconds <= 0) {
                        window.location.reload();
                        return;
                    }

                    var values = {
                        days: Math.floor(remainingSeconds / 86400),
                        hours: Math.floor((remainingSeconds % 86400) / 3600),
                        minutes: Math.floor((remainingSeconds % 3600) / 60),
                        seconds: remainingSeconds % 60
                    };

                    Object.keys(values).forEach(function (unit) {
                        var element = countdown.querySelector('[data-countdown-' + unit + ']');
                        if (element) {
                            element.textContent = String(values[unit]).padStart(2, '0');
                        }
                    });
                }

                updateCountdown();
                window.setInterval(updateCountdown, 1000);
            });
        </script>
    @endif

    <section class="quick-access-section" aria-labelledby="quickAccessTitle">
        <h2 class="quick-access-heading" id="quickAccessTitle">Quick access</h2>
        <div class="quick-access-grid">
            <a class="quick-access-card" href="{{ route('student.courses') }}">
                <span class="quick-access-icon" aria-hidden="true"><i class="bi bi-journal-text"></i></span>
                <span class="quick-access-copy"><strong>My courses</strong><span>Course materials and details</span></span>
                <i class="bi bi-arrow-up-right quick-access-arrow" aria-hidden="true"></i>
            </a>
            <a class="quick-access-card" href="{{ route('student.timetables.index') }}">
                <span class="quick-access-icon" aria-hidden="true"><i class="bi bi-calendar2-week"></i></span>
                <span class="quick-access-copy"><strong>Timetable</strong><span>See your weekly schedule</span></span>
                <i class="bi bi-arrow-up-right quick-access-arrow" aria-hidden="true"></i>
            </a>
            <a class="quick-access-card" href="{{ route('student.exams') }}">
                <span class="quick-access-icon" aria-hidden="true"><i class="bi bi-patch-question"></i></span>
                <span class="quick-access-copy"><strong>Test Skills</strong><span>Check what you have learned</span></span>
                <i class="bi bi-arrow-up-right quick-access-arrow" aria-hidden="true"></i>
            </a>
            <a class="quick-access-card" href="{{ route('student.assignments.index') }}">
                <span class="quick-access-icon" aria-hidden="true"><i class="bi bi-journal-check"></i></span>
                <span class="quick-access-copy"><strong>Assignments</strong><span>Check deadlines and submit your work</span></span>
                <i class="bi bi-arrow-up-right quick-access-arrow" aria-hidden="true"></i>
            </a>
            <a class="quick-access-card" href="{{ route('student.report-cards.index') }}">
                <span class="quick-access-icon" aria-hidden="true"><i class="bi bi-award"></i></span>
                <span class="quick-access-copy"><strong>Report cards</strong><span>View your academic results</span></span>
                <i class="bi bi-arrow-up-right quick-access-arrow" aria-hidden="true"></i>
            </a>
            <a class="quick-access-card" href="{{ route('student.resources.index') }}">
                <span class="quick-access-icon" aria-hidden="true"><i class="bi bi-collection"></i></span>
                <span class="quick-access-copy"><strong>Study references</strong><span>Open your learning resources</span></span>
                <i class="bi bi-arrow-up-right quick-access-arrow" aria-hidden="true"></i>
            </a>
            <a class="quick-access-card" href="{{ route('student.payment-schedule') }}">
                <span class="quick-access-icon" aria-hidden="true"><i class="bi bi-credit-card"></i></span>
                <span class="quick-access-copy"><strong>Payments</strong><span>Check your payment schedule</span></span>
                <i class="bi bi-arrow-up-right quick-access-arrow" aria-hidden="true"></i>
            </a>
        </div>
    </section>

    <!-- Attendance Details Modal -->
    <div class="modal fade" id="attendanceDetailsModal" tabindex="-1" aria-labelledby="attendanceDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content attendance-modal-content">
                <div class="modal-header attendance-modal-header">
                    <h5 class="modal-title" id="attendanceDetailsModalLabel">
                        <i class="bi bi-calendar2-check me-2"></i>Attendance history
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="attendance-modal-note">
                        <i class="bi bi-info-circle me-1"></i>
                        Attendance is shown as soon as your teacher records it. Pending records are not included in your percentage until approved.
                    </p>
                    <div class="attendance-records">
                        @forelse($attendanceRecords as $recordIndex => $attendance)
                            @php
                                $statusCode = strtoupper((string) $attendance->status);
                                if (in_array($statusCode, ['P', 'PRESENT'], true)) {
                                    $attendanceLabel = 'Present';
                                    $attendanceClass = 'present';
                                    $attendanceIcon = 'bi-check-circle-fill';
                                } elseif (in_array($statusCode, ['L', 'LATE'], true)) {
                                    $attendanceLabel = 'Late';
                                    $attendanceClass = 'late';
                                    $attendanceIcon = 'bi-clock-fill';
                                } elseif ($statusCode === 'AR') {
                                    $attendanceLabel = 'Absent with reason';
                                    $attendanceClass = 'absent';
                                    $attendanceIcon = 'bi-person-exclamation';
                                } elseif (in_array($statusCode, ['A', 'ABSENT'], true)) {
                                    $attendanceLabel = 'Absent';
                                    $attendanceClass = 'absent';
                                    $attendanceIcon = 'bi-person-x-fill';
                                } else {
                                    $attendanceLabel = ucfirst(strtolower($attendance->status));
                                    $attendanceClass = 'other';
                                    $attendanceIcon = 'bi-question-circle';
                                }
                            @endphp
                            <article class="attendance-record" style="animation-delay: {{ min($recordIndex, 8) * 35 }}ms">
                                <div class="attendance-date">
                                    <i class="bi bi-calendar-event"></i>
                                    {{ $attendance->date ? $attendance->date->format('d M Y') : '-' }}
                                </div>
                                <div class="attendance-record-copy">
                                    <strong>{{ $attendance->lesson->title ?? 'Class session' }}</strong>
                                    <small>
                                        Marked by {{ $attendance->marker_name ?? 'Not recorded' }}
                                        {{ $attendance->marked_at ? ' · ' . $attendance->marked_at->format('H:i') : '' }}
                                    </small>
                                    <div class="attendance-record-state">
                                        <span class="attendance-pill {{ $attendanceClass }}"><i class="bi {{ $attendanceIcon }}"></i>{{ $attendanceLabel }}</span>
                                        @if($attendance->approved)
                                            <span class="attendance-pill approved"><i class="bi bi-patch-check-fill"></i>Approved</span>
                                        @else
                                            <span class="attendance-pill pending"><i class="bi bi-hourglass-split"></i>Pending review</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="attendance-record-actions">
                                    @if(in_array($statusCode, ['P', 'L', 'PRESENT', 'LATE'], true))
                                        <a href="{{ route('lesson.show', $attendance->lesson_id) }}" class="btn btn-sm btn-outline-primary">View lesson</a>
                                    @else
                                        @if($attendance->lesson && $attendance->lesson->quiz_link)
                                            <a href="{{ $attendance->lesson->quiz_link }}" class="btn btn-sm btn-outline-warning" target="_blank" rel="noopener noreferrer">Class quiz</a>
                                        @endif
                                        @if($attendance->lesson && $attendance->lesson->marking_guide_link)
                                            <a href="{{ $attendance->lesson->marking_guide_link }}" class="btn btn-sm btn-outline-info" target="_blank" rel="noopener noreferrer">Marking guide</a>
                                        @endif
                                    @endif
                                </div>
                            </article>
                        @empty
                            <div class="attendance-empty">
                                <i class="bi bi-calendar2-x"></i>
                                No attendance has been recorded yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $hasStudentCard    = \App\Models\StudentCard::where('student_id', $student->id)->exists();
        $hasPaidStudentCard = \App\Models\StudentTransaction::where('student_id', $student->id)
            ->where('type', 'student_card')
            ->whereIn('status', ['successful', 'paid'])
            ->exists();
    @endphp

    <!-- Student Card Notifications -->
    @if($hasStudentCard)
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-start gap-3">
                <i class="bi bi-check-circle-fill fs-4 flex-shrink-0"></i>
                <div class="flex-grow-1">
                    <h6 class="alert-heading mb-1">Your Student Card is Ready!</h6>
                    <p class="mb-2 small">Your student card has been generated and is ready for pickup at the administration office.</p>
                    <small class="text-muted">Visit the administration office during business hours with a valid ID for verification.</small>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif($hasPaidStudentCard)
        <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-start gap-3">
                <i class="bi bi-info-circle-fill fs-4 flex-shrink-0"></i>
                <div class="flex-grow-1">
                    <h6 class="alert-heading mb-1">Student Card Payment Received</h6>
                    <p class="mb-0 small">Your student card payment has been recorded. The card will be generated soon and you'll be notified when it's ready.</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @php
        $dashboardAttendance = $approvedAttendances ?? collect();
        $dashboardPresentCount = $dashboardAttendance->filter(fn ($record) =>
            in_array(strtoupper((string) $record->status), ['P', 'L', 'PRESENT', 'LATE'], true)
        )->count();
        $dashboardAbsentCount = $dashboardAttendance->filter(fn ($record) =>
            in_array(strtoupper((string) $record->status), ['A', 'ABSENT', 'AR'], true)
        )->count();
        $dashboardPendingCount = $attendanceRecords->where('approved', false)->count();
    @endphp
    <section class="attendance-overview" aria-labelledby="attendanceOverviewTitle">
        <div class="attendance-main">
            <div class="attendance-copy">
                <p class="attendance-eyebrow">Class engagement</p>
                <h2 class="attendance-title" id="attendanceOverviewTitle">Your attendance</h2>
                <p class="attendance-description">Keep track of the classes you attend and stay up to date with your learning.</p>
                <button type="button" class="attendance-open-button" data-bs-toggle="modal" data-bs-target="#attendanceDetailsModal">
                    <i class="bi bi-clock-history"></i>Explore attendance history
                </button>
            </div>
            <div class="attendance-meter" style="--attendance-value: {{ min(max((float) $attendancePercent, 0), 100) }}%">
                <div class="attendance-meter-inner">
                    <strong>{{ $attendancePercent }}%</strong>
                    <span>Attendance</span>
                </div>
            </div>
        </div>
        <div class="attendance-stats" aria-label="Attendance statistics">
            <div class="attendance-stat"><span>Approved sessions</span><strong>{{ $totalDays }}</strong></div>
            <div class="attendance-stat"><span>Attended</span><strong>{{ $dashboardPresentCount }}</strong></div>
            <div class="attendance-stat"><span>Absent</span><strong>{{ $dashboardAbsentCount }}</strong></div>
            <div class="attendance-stat"><span>Pending review</span><strong>{{ $dashboardPendingCount }}</strong></div>
        </div>
    </section>

    <!-- Student Information -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="section-title">
                <i class="bi bi-person-circle"></i>Your Information
            </h3>
        </div>
        <div class="col-12">
            <div class="info-card">
                <div class="info-card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong>Full Name:</strong> {{ $student->full_name }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Registration Number:</strong> {{ $student->reg_number }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Course:</strong> {{ $student->course->course_name ?? 'N/A' }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Branch:</strong> {{ $student->branch->name ?? 'N/A' }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Academic Year:</strong> {{ $student->academicYear->year ?? 'N/A' }}
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Shift:</strong> <span class="badge bg-info">{{ ucfirst($student->shift ?? 'Day') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Modules and Lessons -->
    @if(isset($courseModules) && $courseModules->isNotEmpty())
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="section-title">
                <i class="bi bi-journal-text"></i>Course Modules & Lessons
            </h3>
        </div>
        <div class="col-12">
            <div class="info-card">
                <div class="info-card-body">
                    <div class="accordion" id="modulesAccordion">
                        @foreach($courseModules as $module)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="module-{{ $module->id }}">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-module-{{ $module->id }}" aria-expanded="false" aria-controls="collapse-module-{{ $module->id }}">
                                        <i class="bi bi-folder me-2"></i>
                                        {{ $module->name }}
                                        <span class="badge bg-primary rounded-pill ms-auto">{{ $module->lessons->count() }} lessons</span>
                                    </button>
                                </h2>
                                <div id="collapse-module-{{ $module->id }}" class="accordion-collapse collapse" data-bs-parent="#modulesAccordion">
                                    <div class="accordion-body">
                                        @if($module->lessons->isNotEmpty())
                                            <div class="list-group">
                                                @foreach($module->lessons as $lesson)
                                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <strong>{{ $lesson->title }}</strong>
                                                            @if($lesson->teacher)
                                                                <div class="small text-muted">
                                                                    Teacher: {{ $lesson->teacher->teacher_name ?? 'N/A' }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <a href="{{ route('lesson.show', $lesson->id) }}" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i> View
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-muted mb-0">No lessons assigned to this module yet.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Timetable Quick Access -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="section-title">
                <i class="bi bi-calendar3"></i>Your Timetable
            </h3>
        </div>
        <div class="col-12">
            <div class="info-card">
                <div class="info-card-body">
                    <div class="text-center py-4">
                        <i class="bi bi-calendar-check display-4 text-primary mb-3"></i>
                        <h5>View Your Class Schedule</h5>
                        <p class="text-muted mb-3">Access your weekly timetable, see class times, rooms, and teacher assignments.</p>
                        <a href="{{ route('student.timetables.index') }}" class="btn btn-primary">
                            <i class="bi bi-calendar3 me-2"></i>Go to Timetables
                        </a>
                    </div>
                    @if(isset($scheduledTests) && $scheduledTests->isNotEmpty())
                        <div class="border-top px-3 pt-3 pb-2">
                            <h5 class="mb-3"><i class="bi bi-shield-check me-2"></i>Scheduled tests &amp; fee eligibility</h5>
                            <div class="list-group">
                                @foreach($scheduledTests as $testSession)
                                    <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                                        <div>
                                            <strong>{{ $testSession->lesson->title ?? 'Scheduled test' }}</strong>
                                            <div class="small text-muted">
                                                {{ $testSession->timetable_title }} · {{ $testSession->term_name }} ·
                                                {{ ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$testSession->day_of_week] ?? 'Day to be confirmed' }} ·
                                                {{ \Carbon\Carbon::parse($testSession->start_time)->format('H:i') }}–{{ \Carbon\Carbon::parse($testSession->end_time)->format('H:i') }}
                                            </div>
                                        </div>
                                        @if($testSession->test_eligibility['eligible'])
                                            <span class="badge bg-success">Eligible · {{ number_format($testSession->test_eligibility['paid'], 1) }}% paid</span>
                                        @else
                                            <div class="text-end">
                                                <span class="badge bg-danger">Not eligible · {{ number_format($testSession->test_eligibility['paid'], 1) }}% paid</span>
                                                <div class="small text-danger mt-1">{{ $testSession->test_eligibility['reason'] }} Required: {{ number_format($testSession->test_eligibility['minimum'], 1) }}%.</div>
                                                <a class="small" href="{{ route('student.payment-schedule') }}">View fees and pay the remaining balance</a>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Fee Overview Cards - Term Based -->
    <div class="row mb-4">
        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h3 class="section-title mb-0">
                <i class="bi bi-credit-card-2-front"></i>Term-Based Fee Overview
            </h3>
            <a href="{{ route('student.payment-transcript') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-printer me-1"></i> View & print payment transcript
            </a>
        </div>

        @if(empty($termFeesData))
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    <strong>All Fees Paid!</strong> You have no outstanding fees. Congratulations!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @else
            @foreach($termFeesData as $termData)
                <div class="col-12 mb-4">
                    <div class="card border-primary shadow-sm mb-3">
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <h5 class="mb-1">
                                        <i class="fas fa-calendar-alt me-2"></i>
                                        {{ $termData['term']->name }}
                                    </h5>
                                    <small class="d-block">
                                        {{ $termData['term']->start_date->format('M d, Y') }} -
                                        {{ $termData['term']->end_date->format('M d, Y') }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    <div class="h5 mb-0">{{ number_format($termData['total_fees'], 0) }} RWF</div>
                                    <small>Total Fees</small>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Payment Progress</span>
                                    <span class="badge bg-info">{{ $termData['payment_percentage'] }}%</span>
                                </div>
                                <div class="progress" style="height: 25px;">
                                    <div class="progress-bar bg-success" role="progressbar"
                                         style="width: {{ $termData['payment_percentage'] }}%"
                                         aria-valuenow="{{ $termData['payment_percentage'] }}"
                                         aria-valuemin="0" aria-valuemax="100">
                                        <small class="text-white fw-bold">
                                            {{ number_format($termData['total_paid'], 0) }} RWF Paid
                                        </small>
                                    </div>
                                </div>
                                <small class="text-muted">Remaining: {{ number_format($termData['total_remaining'], 0) }} RWF</small>
                            </div>

                            <div class="row">
                                @foreach($termData['fees'] as $fee)
                                <div class="col-lg-6 col-md-12 mb-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="mb-0">{{ $fee['name'] }}</h6>
                                                <span class="badge bg-secondary">{{ $fee['type'] }}</span>
                                            </div>

                                            <div class="mb-2">
                                                <span class="text-muted small">Fee Amount:</span>
                                                <strong> {{ number_format($fee['total'], 0) }} RWF</strong>
                                            </div>
                                            <div class="mb-2 text-success">
                                                <span class="small">Paid:</span>
                                                <strong> {{ number_format($fee['paid'], 0) }} RWF</strong>
                                            </div>
                                            <div class="mb-2 text-danger">
                                                <span class="small">Remaining:</span>
                                                <strong> {{ number_format($fee['remaining'], 0) }} RWF</strong>
                                            </div>

                                            <div class="progress mt-2" style="height: 18px;">
                                                <div class="progress-bar" role="progressbar"
                                                     style="width: {{ $fee['total'] > 0 ? (($fee['paid'] / $fee['total']) * 100) : 0 }}%"
                                                     aria-valuenow="{{ $fee['total'] > 0 ? (($fee['paid'] / $fee['total']) * 100) : 0 }}"
                                                     aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>

                                            @if($fee['remaining'] > 0)
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary mt-2 w-100"
                                                    onclick="try { selectTermAndFee({{ $termData['term']->id }}, '{{ $fee['type'] }}', {{ $fee['remaining'] }}); } catch(e) { console.error('Payment selection error:', e); alert('Unable to select payment. Please try again.'); }">
                                                <i class="fas fa-money-bill-wave me-1"></i>Pay {{ number_format($fee['remaining'], 0) }} RWF
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    <script>
    function selectTermAndFee(termId, feeType, remaining) {
        const feeTypeInput = document.getElementById('feeTypeInput');
        const termIdInput = document.getElementById('termIdInput');
        const selectedFeeLabel = document.getElementById('selectedFeeLabel');
        const selectedTermLabel = document.getElementById('selectedTermLabel');
        const payAmountInput = document.getElementById('payAmountInput');

        if (feeTypeInput) {
            feeTypeInput.value = feeType;
        }
        if (termIdInput) {
            termIdInput.value = termId;
        }
        if (payAmountInput) {
            payAmountInput.value = remaining;
            payAmountInput.max = remaining;
        }

        if (selectedFeeLabel) {
            selectedFeeLabel.textContent = formatFeeType(feeType);
        }

        if (selectedTermLabel) {
            selectedTermLabel.textContent = getTermName(termId) || 'Selected term';
        }

        const errorDiv = document.getElementById('payFeeError');
        const errorMessage = document.getElementById('payFeeErrorMessage');
        if (errorMessage) errorMessage.textContent = '';
        if (errorDiv) errorDiv.classList.add('d-none');

        const modalElement = document.getElementById('payFeeModal');
        if (modalElement) {
            try {
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                } else {
                    modalElement.classList.add('show');
                    modalElement.style.display = 'block';
                    document.body.classList.add('modal-open');
                    const backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    document.body.appendChild(backdrop);
                }
            } catch (error) {
                console.error('Error showing payment modal:', error);
                alert('Error opening payment modal. Please try again.');
            }
        }
    }

    function formatFeeType(feeType) {
        switch (feeType) {
            case 'registration_fee': return 'Registration Fee';
            case 'school_fee': return 'Tuition Fee';
            case 'practical_fee': return 'Practical Fee';
            case 'trip_fee': return 'Trip Fee';
            case 'student_card': return 'Student Card Fee';
            default: return feeType.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        }
    }

    function getTermName(termId) {
        const termElement = document.querySelector('[data-term-id="' + termId + '"]');
        return termElement ? termElement.textContent.trim() : null;
    }
    </script>

    <!-- Token Management Section -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="section-title">
                <i class="bi bi-coin"></i>Token Management
            </h3>
        </div>
        <div class="col-12">
            <div class="info-card">
                <div class="info-card-header">
                    <h4>
                        <i class="bi bi-wallet2"></i>Your Token Balance
                    </h4>
                    <a href="{{ route('subscriptions.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-gear"></i> Manage Tokens
                    </a>
                </div>
                <div class="info-card-body">
                    @if(!empty($activeSubscription))
                        <div class="alert alert-success mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-crown-fill fs-4"></i>
                                <div>
                                    <h6 class="alert-heading mb-1">Active Subscription</h6>
                                    <p class="mb-1 small">
                                        <strong>{{ $activeSubscription->subscription->name }}</strong> —
                                        {{ $activeSubscription->days_remaining }} days remaining
                                    </p>
                                    <small class="text-muted">Valid until: {{ $activeSubscription->ends_at->format('d M Y') }}</small>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="token-overview">
                        <div class="token-balance-display">
                            <div class="balance-amount">
                                <span class="token-icon"><i class="bi bi-coin"></i></span>
                                <span class="balance-number">{{ $student->token_balance ?? 0 }}</span>
                                <span class="balance-label">tokens</span>
                            </div>
                            <div class="balance-details">
                                <div class="detail-item">
                                    <i class="bi bi-arrow-down-circle"></i>
                                    <span>Total Earned: {{ $student->token ? $student->token->total_earned : 0 }}</span>
                                </div>
                                <div class="detail-item">
                                    <i class="bi bi-arrow-up-circle"></i>
                                    <span>Total Spent: {{ $student->token ? $student->token->total_spent : 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="token-actions">
                            @if(empty($activeSubscription))
                                <a href="{{ route('subscriptions.index') }}" class="btn btn-light w-100">
                                    <i class="bi bi-star me-2"></i>Get Subscription
                                </a>
                            @endif
                            <a href="{{ route('subscriptions.index') }}" class="btn btn-outline-light w-100">
                                <i class="bi bi-coins me-1"></i>Buy Individual Tokens
                            </a>
                            <a href="{{ route('tokens.dashboard') }}" class="btn btn-outline-light w-100">
                                <i class="bi bi-clock-history me-2"></i>View History
                            </a>
                        </div>
                    </div>

                    @if(($student->token_balance ?? 0) < 10 && empty($activeSubscription))
                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Low Token Balance!</strong>
                            You have less than 10 tokens. Consider purchasing a subscription for better value.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Report Card Countdown Section -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="section-title">
                <i class="bi bi-file-earmark-text"></i>Report Card Access
            </h3>
        </div>
        <div class="col-12">
            <div class="info-card">
                <div class="info-card-header">
                    <h4><i class="bi bi-clock-history"></i>Report Card Availability</h4>
                    <a href="{{ route('student.report-cards.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> View Report Cards
                    </a>
                </div>
                <div class="info-card-body">
                    <div id="report-card-status">
                        <div class="d-flex align-items-center gap-2">
                            <div class="spinner-border spinner-border-sm" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span class="small">Checking report card access status...</span>
                        </div>
                    </div>

                    <div id="countdown-container" style="display: none;">
                        <div class="countdown-timer">
                            <h5 class="mb-3">Time Until Report Cards Available</h5>
                            <div class="countdown-display">
                                <div class="countdown-segment">
                                    <div class="countdown-value" id="months">0</div>
                                    <div class="countdown-label">Months</div>
                                </div>
                                <div class="countdown-segment">
                                    <div class="countdown-value" id="weeks">0</div>
                                    <div class="countdown-label">Weeks</div>
                                </div>
                                <div class="countdown-segment">
                                    <div class="countdown-value" id="days">0</div>
                                    <div class="countdown-label">Days</div>
                                </div>
                                <div class="countdown-segment">
                                    <div class="countdown-value" id="hours">0</div>
                                    <div class="countdown-label">Hours</div>
                                </div>
                                <div class="countdown-segment">
                                    <div class="countdown-value" id="minutes">0</div>
                                    <div class="countdown-label">Minutes</div>
                                </div>
                                <div class="countdown-segment">
                                    <div class="countdown-value" id="seconds">0</div>
                                    <div class="countdown-label">Seconds</div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small class="text-muted" id="available-date"></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Subscription Plans Section -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="section-title">
                <i class="bi bi-star"></i>Subscription Plans
            </h3>
        </div>
        <div class="col-12">
            <div class="info-card">
                <div class="info-card-header">
                    <h4><i class="bi bi-crown"></i>Get More Tokens with Subscriptions</h4>
                    <a href="{{ route('subscriptions.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> View All Plans
                    </a>
                </div>
                <div class="info-card-body">
                    @if(!empty($activeSubscription))
                        <div class="alert alert-success mb-4">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill fs-4"></i>
                                <div>
                                    <h6 class="alert-heading mb-1">Active Subscription</h6>
                                    <p class="mb-1 small">
                                        <strong>{{ $activeSubscription->subscription->name }}</strong> —
                                        {{ $activeSubscription->days_remaining }} days remaining
                                    </p>
                                    <small class="text-muted">Expires: {{ $activeSubscription->ends_at->format('d M Y') }}</small>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="subscription-preview">
                        <div class="row">
                            @foreach($subscriptions->take(3) as $subscription)
                            <div class="col-md-4 mb-3">
                                <div class="subscription-card {{ $subscription->is_recommended ? 'recommended' : '' }}">
                                    @if($subscription->is_recommended)
                                        <div class="recommended-badge">
                                            <i class="bi bi-star-fill"></i> Recommended
                                        </div>
                                    @endif
                                    <div class="subscription-header">
                                        <h5>{{ $subscription->name }}</h5>
                                        <div class="subscription-price">
                                            <span class="price-amount">{{ number_format($subscription->price, 0) }} RWF</span>
                                            <span class="price-period"> / {{ $subscription->duration_days }} days</span>
                                        </div>
                                    </div>
                                    <div class="subscription-tokens">
                                        <i class="bi bi-coin"></i> {{ $subscription->tokens_included }} Tokens
                                    </div>
                                    <div class="subscription-features">
                                        @if($subscription->features)
                                            @foreach(array_slice($subscription->features, 0, 3) as $feature)
                                                <div class="feature-item">
                                                    <i class="bi bi-check-circle-fill text-success"></i>
                                                    <span>{{ Str::limit($feature, 30) }}</span>
                                                </div>
                                            @endforeach
                                            @if(count($subscription->features) > 3)
                                                <div class="feature-item">
                                                    <small class="text-muted">+{{ count($subscription->features) - 3 }} more features</small>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                    <div class="subscription-action">
                                        @if(!empty($activeSubscription))
                                            <button class="btn btn-outline-secondary w-100" disabled>
                                                <i class="bi bi-check-circle me-1"></i>Already Active
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-primary w-100"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#subscriptionModal"
                                                    data-subscription-id="{{ $subscription->id }}"
                                                    data-subscription-name="{{ $subscription->name }}"
                                                    data-subscription-price="{{ $subscription->price }}"
                                                    data-subscription-tokens="{{ $subscription->tokens_included }}">
                                                <i class="bi bi-cart-plus me-1"></i>Choose Plan
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-3">
                            <a href="{{ route('subscriptions.index') }}" class="btn btn-outline-primary">
                                <i class="bi bi-grid me-1"></i>View All Subscription Plans
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Class Alert -->
    @if($liveClass)
        <div class="row mb-4">
            <div class="col-12">
                <div class="live-class-alert">
                    <div class="live-class-icon"><i class="bi bi-camera-video"></i></div>
                    <div class="live-class-content">
                        <h5>Upcoming Live Class</h5>
                        <p>{{ $liveClass->title }}</p>
                        <small>Starts at: {{ \Carbon\Carbon::parse($liveClass->start_time)->format('d M Y H:i') }}</small>
                    </div>
                    <div class="live-class-action">
                        <button class="btn-join">
                            <i class="bi bi-play-circle me-1"></i>Join Class
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Live Classes Section -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="section-title"><i class="bi bi-broadcast"></i>Live Classes</h3>
        </div>
        <div class="col-12">
            <div class="info-card">
                <div class="info-card-header">
                    <h4><i class="bi bi-camera-video"></i>Available Live Classes</h4>
                    <a href="{{ route('student.live-classes.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> View All
                    </a>
                </div>
                <div class="info-card-body">
                    <div id="live-classes-container">
                        <div class="text-center py-3">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted small">Loading live classes...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Study Reference Section -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="section-title"><i class="bi bi-book"></i>Study Reference</h3>
        </div>
        <div class="col-12">
            <div class="info-card">
                <div class="info-card-header">
                    <h4><i class="bi bi-journal-text"></i>Educational Resources</h4>
                    <a href="{{ route('student.resources.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-grid"></i> View All
                    </a>
                </div>
                <div class="info-card-body">
                    <div class="row">
                        @forelse($resources as $resource)
                            <div class="col-lg-6 col-xl-4 mb-4">
                                <div class="alx-card">
                                    <div class="alx-card-header resources">
                                        <button onclick="try { shareResource({{ $resource->id }}, @json(Str::limit($resource->document_name ?: $resource->video_name ?: 'Resource', 30))); } catch(e) { console.error('Share error:', e); alert('Unable to share resource. Please try again.'); }"
                                                class="alx-share-btn" title="Share this resource">
                                            <i class="fas fa-share-alt"></i>
                                        </button>
                                        <h6 class="alx-card-title">{{ Str::limit($resource->document_name ?: $resource->video_name ?: 'Educational Resource', 40) }}</h6>
                                        <div class="alx-card-subtitle">
                                            <i class="fas fa-graduation-cap mr-2"></i>
                                            {{ $resource->course->course_name ?? 'General Course' }}
                                        </div>
                                    </div>
                                    <div class="alx-card-body">
                                        <div class="alx-meta-info">
                                            <div class="alx-meta-item">
                                                <i class="fas fa-user-tie text-blue-600"></i>
                                                <span>{{ $resource->teacher->teacher_name ?? 'Expert Teacher' }}</span>
                                            </div>
                                            <div class="alx-meta-item">
                                                <i class="fas fa-map-marker-alt text-blue-600"></i>
                                                <span>{{ $resource->branch->name ?? 'Main Campus' }}</span>
                                            </div>
                                        </div>
                                        <div class="alx-type-badges">
                                            @if($resource->document_blob)
                                                <span class="alx-type-badge bg-blue-100 text-blue-800">
                                                    <i class="fas fa-file-alt mr-1"></i>Document
                                                </span>
                                            @endif
                                            @if($resource->video_blob)
                                                <span class="alx-type-badge bg-red-100 text-red-800">
                                                    <i class="fas fa-video mr-1"></i>Video
                                                </span>
                                            @endif
                                            @if($resource->youtube_link)
                                                <span class="alx-type-badge bg-red-100 text-red-800">
                                                    <i class="fab fa-youtube mr-1"></i>YouTube
                                                </span>
                                            @endif
                                        </div>
                                        <div class="alx-card-price {{ $resource->is_free ? 'free' : 'paid' }}">
                                            @if($resource->is_free)
                                                <i class="fas fa-gift mr-2"></i>FREE
                                            @else
                                                <i class="fas fa-tag mr-2"></i>RWF {{ number_format($resource->price, 0) }}
                                            @endif
                                        </div>
                                        <div class="alx-card-actions">
                                            <a href="{{ route('student.resources.show', $resource->id) }}" class="alx-btn alx-btn-secondary">
                                                <i class="fas fa-eye"></i>View Details
                                            </a>
                                            @if($resource->document_blob || $resource->video_blob)
                                                <a href="{{ $resource->is_free ? route('student.resources.download', $resource->id) : route('student.resources.payment', $resource->id) }}"
                                                   class="alx-btn alx-btn-success">
                                                    <i class="fas fa-{{ $resource->is_free ? 'download' : 'shopping-cart' }} mr-2"></i>
                                                    {{ $resource->is_free ? 'Download Now' : 'Purchase Access' }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4">
                                <i class="fas fa-book text-muted fs-1"></i>
                                <p class="text-muted mt-2">No study resources available at the moment. Check back soon!</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Test Skills Section -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="section-title"><i class="bi bi-patch-question"></i>Test Skills</h3>
        </div>
        <div class="col-12">
            <div class="info-card">
                <div class="info-card-header">
                    <h4>
                        <i class="bi bi-journal-check"></i>Upcoming Tests
                        <span class="badge bg-warning text-dark ms-2">{{ $scheduledTests->count() }}</span>
                    </h4>
                    <span class="visually-hidden">{{ $scheduledTests->count() }} scheduled tests for this student</span>
                    <a href="{{ route('student.exams') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-list"></i> View All
                    </a>
                </div>
                <div class="info-card-body">
                    <div class="exam-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Practice and assessment</h6>
                                <p class="text-muted mb-0 small">Check upcoming tests and review your results</p>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-warning text-dark">Upcoming</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- NESA Registration Section -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="section-title"><i class="bi bi-shield-check"></i>NESA Registration</h3>
        </div>
        <div class="col-12">
            <div class="info-card">
                <div class="info-card-header">
                    <h4><i class="bi bi-award"></i>Registration Status</h4>
                    <button class="btn btn-sm btn-info" onclick="try { showNesaModal(); } catch(e) { console.error('NESA modal error:', e); alert('Unable to open NESA status. Please try again.'); }">
                        <i class="bi bi-info-circle"></i> Check Status
                    </button>
                </div>
                <div class="info-card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="mb-1">National Examination and Assessment Authority</h6>
                            <p class="text-muted mb-0 small">Check your NESA registration status and download forms</p>
                        </div>
                        <div>
                            @if($student->nesa_registered)
                                <span id="nesa-status-badge" class="badge bg-success">Registered</span>
                            @else
                                <span id="nesa-status-badge" class="badge bg-warning text-dark">Not Registered</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Announcements -->
        @if($announcements->count())
            <div class="col-lg-6 mb-4">
                <div class="info-card">
                    <div class="info-card-header">
                        <h4><i class="bi bi-megaphone"></i>Latest Announcements</h4>
                    </div>
                    <div class="info-card-body p-0">
                        @foreach($announcements as $announcement)
                            <div class="announcement-item">
                                <div class="announcement-content">
                                    <h6>{{ $announcement->title }}</h6>
                                    <div class="announcement-body">{!! $announcement->content !!}</div>
                                    @if($announcement->attachment)
                                        <div class="mt-2">
                                            <a class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($announcement->attachment) }}">
                                                <i class="bi bi-paperclip me-1"></i>View attachment
                                            </a>
                                        </div>
                                    @endif
                                    @foreach($announcement->attachments as $attachment)
                                        <div class="mt-2">
                                            <a class="btn btn-sm btn-outline-primary" target="_blank" rel="noopener"
                                               href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($attachment->path) }}">
                                                <i class="bi bi-paperclip me-1"></i>{{ $attachment->original_name }}
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="announcement-meta">
                                    <span>
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ \Carbon\Carbon::parse($announcement->created_at)->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Test Skills & Results -->
        @if($exams->count())
            <div class="col-lg-6 mb-4">
                <div class="info-card">
                    <div class="info-card-header">
                        <h4><i class="bi bi-clipboard-check"></i>Test Skills & Results</h4>
                    </div>
                    <div class="info-card-body p-0">
                        @foreach($exams as $exam)
                            <div class="exam-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="exam-content">
                                            <h6>{{ $exam->title }}</h6>
                                            <p class="exam-date">
                                                <i class="bi bi-calendar-event me-1"></i>
                                                {{ \Carbon\Carbon::parse($exam->class_date)->format('d M Y') }}
                                            </p>
                                            @if($exam->requiresTokens())
                                                <p class="exam-tokens">
                                                    <i class="bi bi-coins me-1"></i>
                                                    {{ $exam->formatted_token_cost }}
                                                    @if(auth('student')->user()->token)
                                                        | Your balance: {{ auth('student')->user()->token->balance }} tokens
                                                    @endif
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="exam-status ms-3">
                                        @if(\Carbon\Carbon::parse($exam->class_date)->isPast())
                                            @if(isset($marks[$exam->id]))
                                                <span class="status-badge completed">
                                                    <i class="bi bi-check-circle me-1"></i>Mark: {{ $marks[$exam->id] }}
                                                </span>
                                            @else
                                                <span class="status-badge pending">
                                                    <i class="bi bi-clock me-1"></i>No mark yet
                                                </span>
                                            @endif
                                        @else
                                            @if($exam->requiresTokens() && (!auth('student')->user()->token || !auth('student')->user()->token->canAfford($exam->getCalculatedTokenCost())))
                                                <span class="status-badge insufficient-tokens">
                                                    <i class="bi bi-exclamation-triangle me-1"></i>Insufficient tokens
                                                </span>
                                            @else
                                                <a href="{{ route('student.exams.take', $exam->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-play-circle me-1"></i>Start test
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="payFeeModal" tabindex="-1" aria-labelledby="payFeeModalLabel" aria-describedby="payFeeModalMeta payFeeHelp" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered payment-modal-dialog">
            <div class="modal-content payment-modal">
                <form id="payFeeForm" action="{{ route('student.fees.pay.process') }}" method="POST">
                    @csrf
                    <input type="hidden" name="fee_type" id="feeTypeInput">
                    <input type="hidden" name="term_id" id="termIdInput">
                    <div class="modal-header payment-modal__header">
                        <span class="payment-modal__icon" aria-hidden="true"><i class="bi bi-credit-card"></i></span>
                        <div class="payment-modal__heading">
                            <span class="payment-modal__eyebrow">Secure checkout</span>
                            <h5 class="modal-title" id="payFeeModalLabel">Pay your fee</h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body payment-modal__body">
                        <div class="payment-modal__summary" id="payFeeModalMeta">
                            <span id="selectedFeeLabel">Select a fee</span>
                            <span id="selectedTermLabel">Selected term</span>
                        </div>
                        <div class="payment-form">
                            <div class="mb-3">
                                <label for="payAmountInput" class="payment-modal__amount-label">Amount to pay</label>
                                <div class="payment-modal__amount-wrap">
                                    <input type="number" class="form-control" id="payAmountInput" name="pay_amount" min="1" step="1" inputmode="numeric" required>
                                    <span class="payment-modal__currency">RWF</span>
                                </div>
                                <small class="payment-modal__help" id="payFeeHelp">You will complete payment on Flutterwave's secure checkout.</small>
                            </div>
                            <div id="payFeeError" class="payment-modal__error d-none" role="alert" aria-live="polite">
                                <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                                <span id="payFeeErrorMessage"></span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer payment-modal__footer">
                        <span class="payment-modal__secure-note"><i class="bi bi-shield-lock" aria-hidden="true"></i>Encrypted payment via Flutterwave</span>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary payment-modal__submit">
                            <i class="bi bi-arrow-up-right-circle me-1" aria-hidden="true"></i>Continue to pay
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
@if(!$profileAccessRestricted)
<script>
function showPaymentModal(button) {
    const feeTypeInput = document.getElementById('feeTypeInput');
    const termIdInput  = document.getElementById('termIdInput');
    const amountInput  = document.getElementById('payAmountInput');
    const feeType = button.getAttribute('data-feetype');
    const termId = button.getAttribute('data-termid');
    const amount = button.getAttribute('data-amount');
    if (feeTypeInput) feeTypeInput.value = feeType;
    if (termIdInput) termIdInput.value = termId || '';
    if (amountInput) {
        amountInput.value = amount;
        amountInput.max = amount;
    }

    const selectedFeeLabel = document.getElementById('selectedFeeLabel');
    const selectedTermLabel = document.getElementById('selectedTermLabel');
    if (selectedFeeLabel) selectedFeeLabel.textContent = formatFeeType(feeType);
    if (selectedTermLabel) selectedTermLabel.textContent = button.getAttribute('data-term-label') || 'Selected term';

    const modalElement = document.getElementById('payFeeModal');
    if (modalElement) {
        try {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalElement).show();
            } else {
                modalElement.classList.add('show');
                modalElement.style.display = 'block';
                document.body.classList.add('modal-open');
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
            }
        } catch (error) {
            alert('Error showing payment modal: ' + error.message);
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {

    // Load optional fees popup
    fetch('{{ route('student.optional-fees.pending') }}')
        .then(response => response.json())
        .then(data => {
            if (data.pending && data.fees && data.fees.length > 0) {
                showOptionalFeesModal(data.fees);
            }
        })
        .catch(error => {
            console.error('Error loading optional fees:', error);
        });

    document.querySelectorAll('.pay-fee-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            showPaymentModal(btn);
        });
    });

    document.getElementById('payFeeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var form      = this;
        var errorDiv  = document.getElementById('payFeeError');
        var errorMessage = document.getElementById('payFeeErrorMessage');
        var submitBtn = form.querySelector('button[type="submit"]');

        submitBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i>Connecting to Flutterwave...';
        submitBtn.disabled  = true;
        errorDiv.classList.add('d-none');
        errorMessage.textContent = '';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN':  form.querySelector('[name=_token]').value,
                'Accept':        'application/json',
                'Content-Type':  'application/json'
            },
            body: JSON.stringify({
                student_id: {{ auth('student')->user()->id }},
                fee_type:   document.getElementById('feeTypeInput').value,
                pay_amount: document.getElementById('payAmountInput').value,
                term_id:    document.getElementById('termIdInput').value || null
            })
        })
        .then(async response => {
            let data;
            try {
                data = await response.json();
            } catch (error) {
                throw new Error('The payment service returned an unreadable response. Please try again.');
            }

            if (!response.ok) {
                throw new Error(data.message || `Payment could not be started (HTTP ${response.status}).`);
            }

            if (data.payment_link) {
                window.location.href = data.payment_link;
                return;
            }
            throw new Error(data.message || 'Payment could not be started. Please try again.');
        })
        .catch(error => {
            errorMessage.textContent = error.message || 'Payment failed. Please try again.';
            errorDiv.classList.remove('d-none');
        })
        .finally(() => {
            submitBtn.innerHTML = '<i class="bi bi-arrow-up-right-circle me-1" aria-hidden="true"></i>Continue to pay';
            submitBtn.disabled  = false;
        });
    });

    // Subscription modal population
    document.querySelectorAll('[data-bs-target="#subscriptionModal"]').forEach(function(button) {
        button.addEventListener('click', function() {
            const id     = this.getAttribute('data-subscription-id');
            const name   = this.getAttribute('data-subscription-name');
            const price  = this.getAttribute('data-subscription-price');
            const tokens = this.getAttribute('data-subscription-tokens');
            const idEl   = document.getElementById('modalSubscriptionId');
            if (idEl) idEl.value = id;
            const nameEl = document.getElementById('modalPlanName');
            if (nameEl) nameEl.textContent = name + ' Plan';
            const priceEl = document.getElementById('modalPlanPrice');
            if (priceEl) priceEl.textContent = parseFloat(price).toLocaleString();
            const tokensEl = document.getElementById('modalPlanTokens');
            if (tokensEl) tokensEl.textContent = tokens + ' Tokens Included';
            const summaryEl = document.getElementById('summaryPrice');
            if (summaryEl) summaryEl.textContent = parseFloat(price).toLocaleString() + ' RWF';
            const totalEl = document.getElementById('summaryTotal');
            if (totalEl) totalEl.textContent = parseFloat(price).toLocaleString() + ' RWF';
        });
    });

    const subscriptionForm = document.getElementById('subscriptionForm');
    if (subscriptionForm) {
        subscriptionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const errorDiv  = document.getElementById('subscriptionError');
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i>Processing...';
            submitBtn.disabled  = true;
            if (errorDiv) { errorDiv.classList.add('d-none'); errorDiv.innerHTML = ''; }

            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.querySelector('[name=_token]').value,
                    'Accept':       'application/json',
                    'Content-Type':  'application/json'
                },
                body: JSON.stringify({ subscription_id: document.getElementById('modalSubscriptionId').value })
            })
            .then(r => r.json())
            .then(data => {
                if (data.payment_link) {
                    window.location.href = data.payment_link;
                } else if (errorDiv) {
                    errorDiv.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i>' + (data.message || 'Payment failed.');
                    errorDiv.classList.remove('d-none');
                }
            })
            .catch(() => {
                if (errorDiv) {
                    errorDiv.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i>Payment failed. Please try again.';
                    errorDiv.classList.remove('d-none');
                }
            })
            .finally(() => {
                submitBtn.innerHTML = '<i class="bi bi-shield-check me-1"></i>Complete Purchase';
                submitBtn.disabled  = false;
            });
        });
    }

    loadLiveClasses();
});

function showNesaModal() {
    const modal = new bootstrap.Modal(document.getElementById('nesaModal'));
    modal.show();
    setTimeout(() => {
        const nesaContent = document.getElementById('nesa-content');
        const nesaLoading = document.getElementById('nesa-loading');
        const nesaFooter  = document.getElementById('nesa-modal-footer');
        const nesaBadge   = document.getElementById('nesa-status-badge');

        const isRegistered = @json($student->nesa_registered);
        const regNumber = @json($student->nesa_reg_number ?? 'N/A');
        const sdmsCode = @json($student->nesa_sdms_code ?? 'N/A');
        const regDate = @json($student->nesa_registration_date ? $student->nesa_registration_date->format('M d, Y') : 'N/A');
        const remarks = @json($student->nesa_remarks ?? 'N/A');

        if (isRegistered) {
            nesaContent.innerHTML = `
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <strong>NESA Registration Complete</strong><br>
                    <small class="d-block mt-1">You are registered for the current academic year.</small>
                </div>
                <div class="mt-3">
                    <h6>Registration Details:</h6>
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Registration Number:</strong></td>
                            <td>${regNumber}</td>
                        </tr>
                        <tr>
                            <td><strong>SDMS Code:</strong></td>
                            <td>${sdmsCode}</td>
                        </tr>
                        <tr>
                            <td><strong>Registration Date:</strong></td>
                            <td>${regDate}</td>
                        </tr>
                        <tr>
                            <td><strong>Remarks:</strong></td>
                            <td>${remarks}</td>
                        </tr>
                    </table>
                </div>
            `;
            if (nesaFooter) nesaFooter.innerHTML = `<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="button" class="btn btn-success" onclick="window.print()"><i class="bi bi-printer me-1"></i> Print Certificate</button>`;
            if (nesaBadge) { nesaBadge.className = 'badge bg-success'; nesaBadge.textContent = 'Registered'; }
        } else {
            nesaContent.innerHTML = `
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>NESA Registration Required</strong><br>
                    <small class="d-block mt-1">You are not currently registered for this academic year. Please complete your NESA registration.</small>
                </div>
                <div class="mt-3">
                    <h6>Registration Requirements:</h6>
                    <ul class="small mb-0">
                        <li>Complete student identification form</li>
                        <li>Submit required documents (ID, passport photo)</li>
                        <li>Pay registration fees</li>
                        <li>Receive NESA registration number</li>
                    </ul>
                </div>
            `;
            if (nesaFooter) nesaFooter.innerHTML = `<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="button" class="btn btn-warning"><i class="bi bi-envelope me-1"></i> Contact Support</button>`;
            if (nesaBadge) { nesaBadge.className = 'badge bg-warning text-dark'; nesaBadge.textContent = 'Not Registered'; }
        }
        if (nesaLoading) nesaLoading.classList.add('d-none');
        if (nesaContent) nesaContent.classList.remove('d-none');
    }, 1500);
}

function loadLiveClasses() {
    fetch('/api/live-classes/homepage')
        .then(r => r.json())
        .then(data => {
            const container = document.getElementById('live-classes-container');
            if (data.liveClasses && data.liveClasses.length > 0) {
                container.innerHTML = data.liveClasses.map(lc => `
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <h6 class="mb-1">${lc.title}</h6>
                            <p class="text-muted mb-0 small"><i class="bi bi-calendar me-1"></i>${new Date(lc.start_time).toLocaleString()}</p>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-success">Active</span><br>
                            <button class="btn btn-sm btn-primary mt-1" onclick="try { joinLiveClass(${lc.id}); } catch(e) { console.error('Live class join error:', e); alert('Unable to join live class. Please try again.'); }">
                                <i class="bi bi-camera-video me-1"></i>Join
                            </button>
                        </div>
                    </div>`).join('');
            } else {
                container.innerHTML = `<div class="text-center py-3"><i class="bi bi-camera-video-off fs-1 text-muted"></i><p class="text-muted mt-2 small">No live classes available right now</p></div>`;
            }
        })
        .catch(() => {
            document.getElementById('live-classes-container').innerHTML = `<div class="text-center py-3"><p class="text-danger small">Error loading live classes</p></div>`;
        });
}

function joinLiveClass(classId) {
    window.location.href = `/student/live-classes/${classId}/join`;
}

function shareResource(resourceId, resourceName) {
    const url = `${window.location.origin}/student/resources/${resourceId}`;
    if (navigator.share) {
        navigator.share({ title: 'Educational Resource', text: `Check out: ${resourceName}`, url });
    } else {
        navigator.clipboard.writeText(url).then(() => alert('Resource link copied to clipboard!'));
    }
}

// Report Card Countdown Functionality
let countdownInterval;
let targetDate;
let serverTimeOffset = 0;

function updateReportCardStatus() {
    fetch('{{ route("student.report-cards.countdown") }}')
        .then(response => response.json())
        .then(data => {
            const statusDiv = document.getElementById('report-card-status');
            const countdownContainer = document.getElementById('countdown-container');

            if (data.server_time) {
                serverTimeOffset = new Date(data.server_time).getTime() - Date.now();
            }

            if (data.can_access) {
                statusDiv.innerHTML = `
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <strong>Report Cards Available!</strong><br>
                        <small class="text-muted">You can now download and view your report cards.</small>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('student.report-cards.index') }}" class="btn btn-success">
                            <i class="bi bi-download me-2"></i>Download Report Cards
                        </a>
                    </div>
                `;
                countdownContainer.style.display = 'none';
                if (countdownInterval) {
                    clearInterval(countdownInterval);
                }
            } else {
                statusDiv.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="bi bi-clock me-2"></i>
                        <strong>Report Cards Not Yet Available</strong><br>
                        <small class="text-muted">${data.reason}</small>
                    </div>
                `;

                if (data.countdown_data && data.countdown_data.total_seconds > 0) {
                    targetDate = new Date(data.countdown_data.target_date);
                    countdownContainer.style.display = 'block';
                    startCountdown(data.countdown_data);

                    const availableDateElement = document.getElementById('available-date');
                    if (availableDateElement && data.available_date) {
                        const date = new Date(data.available_date);
                        availableDateElement.textContent = `Available on: ${date.toLocaleDateString('en-US', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        })}`;
                    }
                } else {
                    countdownContainer.style.display = 'none';
                }
            }
        })
        .catch(error => {
            console.error('Error fetching report card status:', error);
            const statusDiv = document.getElementById('report-card-status');
            statusDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Error</strong><br>
                    <small class="text-muted">Unable to check report card status. Please refresh the page.</small>
                </div>
            `;
        });
}

function startCountdown(initialData) {
    if (countdownInterval) {
        clearInterval(countdownInterval);
    }

    function updateCountdownDisplay() {
        const now = new Date(Date.now() + serverTimeOffset);
        const difference = targetDate - now;

        if (difference <= 0) {
            updateReportCardStatus();
            return;
        }

        const months = Math.floor(difference / (1000 * 60 * 60 * 24 * 30));
        const weeks = Math.floor((difference % (1000 * 60 * 60 * 24 * 30)) / (1000 * 60 * 60 * 24 * 7));
        const days = Math.floor((difference % (1000 * 60 * 60 * 24 * 7)) / (1000 * 60 * 60 * 24));
        const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((difference % (1000 * 60)) / 1000);

        updateCountdownSegment('months', months);
        updateCountdownSegment('weeks', weeks);
        updateCountdownSegment('days', days);
        updateCountdownSegment('hours', hours);
        updateCountdownSegment('minutes', minutes);
        updateCountdownSegment('seconds', seconds);
    }

    function updateCountdownSegment(id, value) {
        const element = document.getElementById(id);
        if (element && element.textContent !== value.toString()) {
            element.textContent = value;
            if (id === 'seconds') {
                element.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    element.style.transform = 'scale(1)';
                }, 100);
            }
        }
    }

    updateCountdownDisplay();
    countdownInterval = setInterval(updateCountdownDisplay, 1000);
}

function showOptionalFeesModal(fees) {
    if (!Array.isArray(fees) || fees.length === 0 || document.getElementById('optionalFeesModal')) {
        return;
    }

    const hasMandatory = fees.some(fee => fee.mandatory);
    const hasOptional = fees.some(fee => !fee.mandatory);
    const feeTypes = [...new Set(fees.map(fee => fee.type))];
    const feeTypeNames = { practical: 'Practical', trip: 'Trip' };
    const feeTypeHeading = feeTypes.map(type => feeTypeNames[type] || 'Student').join(' and ');
    const allFeesMandatory = fees.every(fee => fee.mandatory);
    const feeTypeDescription = feeTypes.map(type => type === 'trip'
        ? 'Trip fees are for student trips.'
        : 'Practical fees are for hands-on class activities.'
    ).join(' ');
    const modalTitle = feeTypes.length === 1
        ? `${feeTypeHeading} fee ${hasOptional ? 'approval' : 'notice'}`
        : hasOptional
            ? `${feeTypeHeading} fee decisions`
            : `${feeTypeHeading} fee notices`;
    const modalIntroduction = allFeesMandatory
        ? `These mandatory ${feeTypeHeading.toLowerCase()} fees have been added to your account. No approval is required; please arrange payment by the due date.`
        : hasMandatory
            ? `${feeTypeDescription} Mandatory fees are already on your account. For each fee awaiting a decision, approve it to add the amount to your balance or reject it if you do not wish to take part.`
            : `${feeTypeDescription} Approving a fee adds its amount to your student balance; reject it if you do not wish to take part.`;
    const formatAmount = amount => Number(amount || 0).toLocaleString(undefined, {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    });

    const modalHtml = `
        <style>
            @keyframes esaFeeBackdrop { from { opacity: 0; } to { opacity: 1; } }
            @keyframes esaFeeEnter { from { opacity: 0; transform: translateY(18px) scale(.96); } to { opacity: 1; transform: translateY(0) scale(1); } }
            @keyframes esaFeeCard { from { opacity: 0; transform: translateX(-10px); } to { opacity: 1; transform: translateX(0); } }
            #optionalFeesModal.fee-modal-professional.show .modal-backdrop { animation: esaFeeBackdrop .25s ease-out; }
            #optionalFeesModal .modal-dialog { animation: esaFeeEnter .38s cubic-bezier(.22,1,.36,1); }
            .fee-modal-professional .modal-content {
                overflow: hidden;
                border: 0;
                border-radius: 22px;
                box-shadow: 0 28px 80px rgba(15, 35, 70, .28);
            }
            .fee-modal-professional .fee-modal-header {
                min-height: 118px;
                display: flex;
                align-items: center;
                gap: 16px;
                padding: 24px 28px;
                border: 0;
                background: ${hasMandatory ? 'linear-gradient(135deg, #172a4a 0%, #263e63 100%)' : 'linear-gradient(135deg, #12345a 0%, #1d5f86 100%)'};
                color: #fff;
            }
            .fee-modal-professional .fee-modal-icon {
                width: 54px;
                height: 54px;
                display: grid;
                flex: 0 0 54px;
                place-items: center;
                border: 1px solid rgba(255,255,255,.18);
                border-radius: 16px;
                background: rgba(255,255,255,.12);
                color: ${hasMandatory ? '#ffd166' : '#87dff3'};
                font-size: 1.35rem;
            }
            .fee-modal-professional .fee-modal-header p {
                margin: 0 0 4px;
                color: rgba(255,255,255,.66);
                font-size: .68rem;
                font-weight: 800;
                letter-spacing: .14em;
                text-transform: uppercase;
            }
            .fee-modal-professional .fee-modal-header h5 {
                margin: 0;
                font-family: Georgia, 'Times New Roman', serif;
                font-size: 1.48rem;
            }
            .fee-modal-professional .btn-close { filter: invert(1); opacity: .78; }
            .fee-modal-professional .modal-body {
                padding: 22px 28px 10px;
                background: #f7f9fc;
            }
            .fee-modal-professional .fee-introduction {
                margin: 0 0 16px;
                color: #667085;
                font-size: .86rem;
                line-height: 1.55;
            }
            .fee-modal-professional .fee-item {
                display: grid;
                grid-template-columns: 42px minmax(0, 1fr) auto;
                align-items: center;
                gap: 14px;
                margin-bottom: 10px;
                padding: 16px;
                border: 1px solid #e5eaf1;
                border-radius: 14px;
                background: #fff;
                animation: esaFeeCard .42s ease-out backwards;
            }
            .fee-modal-professional .fee-item:nth-child(2) { animation-delay: .06s; }
            .fee-modal-professional .fee-item:nth-child(3) { animation-delay: .12s; }
            .fee-item-icon {
                width: 42px;
                height: 42px;
                display: grid;
                place-items: center;
                border-radius: 12px;
                background: #edf4ff;
                color: #315f9a;
            }
            .fee-item.is-mandatory .fee-item-icon {
                background: #fff4d6;
                color: #9a6a11;
            }
            .fee-item-name {
                display: block;
                color: #1d2939;
                font-size: .92rem;
                font-weight: 800;
            }
            .fee-item-type {
                display: inline-flex;
                margin-bottom: 4px;
                color: #667085;
                font-size: .62rem;
                font-weight: 850;
                letter-spacing: .08em;
                text-transform: uppercase;
            }
            .fee-item-amount {
                display: block;
                margin-top: 3px;
                color: #344054;
                font-family: Georgia, 'Times New Roman', serif;
                font-size: 1.05rem;
                font-weight: 700;
            }
            .fee-item-meta {
                display: block;
                margin-top: 3px;
                color: #98a2b3;
                font-size: .72rem;
            }
            .fee-status {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 7px 9px;
                border-radius: 999px;
                background: #fff3cd;
                color: #805b13;
                font-size: .68rem;
                font-weight: 800;
                white-space: nowrap;
            }
            .fee-actions {
                display: flex;
                gap: 7px;
            }
            .fee-action {
                min-width: 94px;
                border: 0;
                border-radius: 9px;
                padding: 9px 12px;
                font-size: .76rem;
                font-weight: 800;
                transition: transform .16s ease, box-shadow .16s ease;
            }
            .fee-action:hover { transform: translateY(-2px); }
            .fee-action.approve { background: #158765; color: #fff; box-shadow: 0 6px 14px rgba(21,135,101,.18); }
            .fee-action.reject { background: #fff0f0; color: #b42318; }
            .fee-modal-professional .modal-footer {
                justify-content: space-between;
                padding: 12px 28px 22px;
                border: 0;
                background: #f7f9fc;
            }
            .fee-modal-professional .fee-footer-note {
                color: #98a2b3;
                font-size: .72rem;
            }
            @media (max-width: 575.98px) {
                .fee-modal-professional .modal-dialog { margin: .75rem; }
                .fee-modal-professional .fee-modal-header { min-height: 104px; padding: 20px; }
                .fee-modal-professional .modal-body { padding: 18px 16px 8px; }
                .fee-modal-professional .fee-item { grid-template-columns: 38px minmax(0,1fr); }
                .fee-item-icon { width: 38px; height: 38px; }
                .fee-actions, .fee-status { grid-column: 2; }
                .fee-action { flex: 1; }
                .fee-modal-professional .modal-footer { padding: 12px 16px 18px; }
            }
        </style>
        <div class="modal fade fee-modal-professional" id="optionalFeesModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header fee-modal-header">
                        <div class="fee-modal-icon"><i class="bi ${hasMandatory ? 'bi-exclamation-triangle-fill' : 'bi-receipt-cutoff'}"></i></div>
                        <div>
                            <p>Student account update</p>
                            <h5>${modalTitle}</h5>
                        </div>
                        ${hasOptional ? '<button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>' : ''}
                    </div>
                    <div class="modal-body">
                        <p class="fee-introduction">${modalIntroduction}</p>
                        ${fees.map(fee => {
                            const typeName = feeTypeNames[fee.type] || 'Student';
                            const purpose = fee.type === 'trip'
                                ? 'For the student trip'
                                : 'For hands-on class activities';

                            return `
                            <div class="fee-item ${fee.mandatory ? 'is-mandatory' : ''}">
                                <div class="fee-item-icon"><i class="bi ${fee.type === 'trip' ? 'bi-bus-front' : 'bi-flask'}"></i></div>
                                <div>
                                    <span class="fee-item-type">${typeName} fee</span>
                                    <span class="fee-item-amount">RWF ${formatAmount(fee.amount)}</span>
                                    <span class="fee-item-meta">${purpose}</span>
                                    ${fee.due_date ? `<span class="fee-item-meta">Due ${fee.due_date}</span>` : ''}
                                </div>
                                ${fee.mandatory
                                    ? `<span class="fee-status"><i class="bi bi-lock-fill"></i> Mandatory</span>`
                                    : `<div class="fee-actions">
                                        <button type="button" class="fee-action approve" onclick="respondToFee(${fee.fee_id}, '${fee.type}', 'accepted', this)">
                                            <i class="bi bi-check2-circle me-1"></i>Approve
                                        </button>
                                        <button type="button" class="fee-action reject" onclick="respondToFee(${fee.fee_id}, '${fee.type}', 'declined', this)">
                                            <i class="bi bi-x-circle me-1"></i>Reject
                                        </button>
                                    </div>`}
                            </div>
                        `;
                        }).join('')}
                    </div>
                    <div class="modal-footer">
                        <span class="fee-footer-note"><i class="bi bi-shield-check me-1"></i> ESA student account</span>
                        ${!hasOptional
                            ? `<button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">I understand</button>`
                            : `<button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Decide later</button>`}
                    </div>
                </div>
            </div>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', modalHtml);
    const modalElement = document.getElementById('optionalFeesModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
    modal.show();
}

function respondToFee(feeId, feeType, response, button) {
    const actionGroup = button?.closest('.fee-actions');
    if (actionGroup) actionGroup.querySelectorAll('button').forEach(item => item.disabled = true);
    if (button) button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving';

    fetch('{{ route('student.optional-fees.respond') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            course_term_branch_fee_id: feeId,
            fee_type: feeType,
            response: response
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const modalElement = document.getElementById('optionalFeesModal');
            const modal = bootstrap.Modal.getInstance(modalElement);
            if (modal) modal.hide();
            setTimeout(() => window.location.reload(), 260);
        } else {
            alert('Error: ' + data.message);
            if (actionGroup) actionGroup.querySelectorAll('button').forEach(item => item.disabled = false);
            if (button) button.innerHTML = response === 'accepted'
                ? '<i class="bi bi-check2-circle me-1"></i>Approve'
                : '<i class="bi bi-x-circle me-1"></i>Reject';
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
        if (actionGroup) actionGroup.querySelectorAll('button').forEach(item => item.disabled = false);
    });
}

document.addEventListener('DOMContentLoaded', function() {
    updateReportCardStatus();
    setInterval(updateReportCardStatus, 30000);

});

function showMandatoryFeeNotifications(fees) {
    fees.forEach(fee => {
        const modalHtml = `
            <div class="modal fade fee-modal" id="fee-modal-${fee.id}" tabindex="-1" data-bs-backdrop="static">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title">
                                <i class="bi bi-exclamation-triangle me-2"></i> Mandatory ${fee.fee_type === 'practical' ? 'Practical' : 'Trip'} Fee
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-warning">
                                <i class="bi bi-info-circle me-2"></i>
                                You have a mandatory ${fee.fee_type === 'practical' ? 'practical' : 'trip'} fee to pay.
                            </div>
                            <div class="mb-3">
                                <strong>Course:</strong> ${fee.course_name}
                            </div>
                            <div class="mb-3">
                                <strong>Term:</strong> ${fee.term_name}
                            </div>
                            <div class="mb-3">
                                <strong>Amount:</strong> RWF ${fee.amount.toLocaleString()}
                            </div>
                            ${fee.due_date ? `
                                <div class="mb-3">
                                    <strong>Due Date:</strong> ${fee.due_date}
                                </div>
                            ` : ''}
                            <div class="text-muted small">
                                Please contact the finance department to arrange payment.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="bi bi-x-circle me-1"></i> Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHtml);
        const modal = new bootstrap.Modal(document.getElementById(`fee-modal-${fee.id}`));
        modal.show();
    });
}

</script>
@endif
@endsection
