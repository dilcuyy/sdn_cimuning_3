<?= $this->extend('layout/main') ?>

<?= $this->section('page_css') ?>
<style>
    .loans-container {
        padding: 3rem 0;
        background: radial-gradient(circle at top left, #f8fafc 0%, #eff6ff 100%);
        min-height: calc(100vh - var(--navbar-height));
    }

    .loans-header {
        text-align: center;
        margin-bottom: 0;
    }

    .loans-header h1 {
        font-family: var(--font-heading);
        font-size: 2rem;
        font-weight: 800;
        color: var(--dark-color);
        margin-bottom: 0.25rem;
    }

    .loans-header p {
        color: var(--text-color);
        font-size: 0.95rem;
        margin: 0;
    }

    .premium-blacklist-card {
        background: #fef2f2;
        border: 1px solid #fee2e2;
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.02);
        display: flex;
        align-items: flex-start;
        gap: 1.25rem;
        text-align: left;
        position: relative;
    }

    .premium-blacklist-card .badge-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        flex-shrink: 0;
    }

    .premium-blacklist-card .status-pill {
        background-color: #fee2e2;
        color: #991b1b;
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        padding: 0.25rem 0.6rem;
        border-radius: 50px;
        letter-spacing: 0.05em;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        border: 1px solid #fecaca;
    }

    .premium-blacklist-card .status-dot {
        width: 6px;
        height: 6px;
        background-color: #ef4444;
        border-radius: 50%;
        display: inline-block;
    }

    .premium-blacklist-card .icon-wrapper {
        width: 48px;
        height: 48px;
        background-color: #fee2e2;
        color: #ef4444;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .premium-blacklist-card .content-wrapper {
        flex-grow: 1;
    }

    .premium-blacklist-card h4 {
        margin: 0 0 0.4rem 0;
        font-family: var(--font-heading);
        font-size: 1.15rem;
        font-weight: 800;
        color: #991b1b;
        letter-spacing: -0.02em;
    }

    .premium-blacklist-card p {
        margin: 0 0 0.85rem 0;
        font-size: 0.88rem;
        color: #7f1d1d;
        line-height: 1.5;
        opacity: 0.85;
    }

    .premium-blacklist-card .policy-details {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        border-top: 1px dashed #fca5a5;
        padding-top: 0.85rem;
    }

    .premium-blacklist-card .policy-item {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.78rem;
        color: #7f1d1d;
        font-weight: 700;
    }

    .premium-blacklist-card .policy-item i {
        color: #ef4444;
        font-size: 0.85rem;
    }

    /* Minimalist Row List (Inbox/Playlist Style) */
    .loan-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.25rem;
    }

    /* Modern Grid Layout for loan item row to prevent vertical stretching and whitespace */
    .loan-item-row {
        background: #ffffff;
        border-radius: 16px;
        padding: 1.25rem;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
        border: 1px solid #e2e8f0;
        box-sizing: border-box;
        text-align: left;
        transition: border-color 0.2s, box-shadow 0.2s;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        height: 100%;
        justify-content: flex-start;
        align-items: flex-start;
    }

    .loan-item-row:hover {
        box-shadow: 0 6px 22px rgba(15, 23, 42, 0.05);
        border-color: #cbd5e1;
    }

    .loan-item-cover-box {
        width: 75px;
        height: 105px;
        border-radius: 8px;
        overflow: hidden;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(0,0,0,0.06);
    }

    .loan-item-cover-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .loan-item-info-group {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
        flex-grow: 1;
    }

    .loan-item-info-box {
        text-align: left;
    }

    .loan-item-title {
        font-family: var(--font-heading);
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--dark-color);
        margin: 0 0 0.15rem 0;
        line-height: 1.3;
    }

    .loan-item-author {
        font-size: 0.8rem;
        color: var(--text-color);
        margin: 0;
    }

    .loan-item-dates-box {
        display: flex;
        gap: 0.75rem;
        align-items: center;
        font-size: 0.8rem;
        color: #64748b;
        margin-top: 0.15rem;
        flex-wrap: wrap;
    }

    .date-item {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .date-label {
        font-weight: 600;
        color: #64748b;
    }

    .date-val {
        font-weight: 700;
        color: var(--dark-color);
    }

    .date-sep {
        color: #cbd5e1;
    }

    .overdue-color {
        color: #e11d48;
    }

    /* Status Column (Column 3) styling */
    .loan-item-status-group {
        display: flex;
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
        border-top: 1px dashed #cbd5e1;
        padding-top: 0.75rem;
        margin-top: 0.25rem;
        width: 100%;
        box-sizing: border-box;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.3rem 0.75rem;
        border-radius: 50px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-pending { background-color: #fffbeb; color: #d97706; border: 1px solid #fcd34d; }
    .status-borrowed { background-color: #eff6ff; color: #1e3a8a; border: 1px solid #93c5fd; }
    .status-returned { background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
    .status-lost { background-color: #fef2f2; color: #ef4444; border: 1px solid #fca5a5; }
    .status-late { background-color: #fff1f2; color: #e11d48; border: 1px solid #fecdd3; }

    .loan-item-fine {
        font-size: 0.9rem;
        color: #e11d48;
        font-weight: 800;
    }

    /* Actions Column (Column 4) styling */
    .loan-item-actions-group {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0.5rem;
        box-sizing: border-box;
    }

    /* Tooltip styles for return date warnings */
    .loan-warning-tooltip-container {
        position: relative;
        display: inline-block;
        margin-left: 0.35rem;
        cursor: help;
        vertical-align: middle;
    }

    .loan-warning-tooltip {
        visibility: hidden;
        width: 220px;
        background-color: #1f2937;
        color: #ffffff;
        text-align: center;
        border-radius: 6px;
        padding: 0.5rem;
        position: absolute;
        z-index: 100;
        bottom: 125%;
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        transition: opacity 0.2s, visibility 0.2s;
        font-size: 0.72rem;
        font-weight: 500;
        line-height: 1.4;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        pointer-events: none;
    }

    .loan-warning-tooltip-container:hover .loan-warning-tooltip {
        visibility: visible;
        opacity: 1;
    }

    .loan-warning-tooltip .tooltip-arrow {
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: #1f2937 transparent transparent transparent;
    }

    /* ==========================================
       HERO HEADER BANNER STYLES
       ========================================== */
    .loans-header {
        background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), url('<?= base_url('assets/picture/carousel_bg_perpustakaan.png') ?>') center/cover;
        text-align: center;
        color: var(--white);
        padding: 6rem 0 5rem;
    }

    .loans-header h1 {
        color: var(--white);
        font-family: var(--font-heading);
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 8px rgba(15, 23, 42, 0.5);
    }

    .loans-header p {
        font-size: 1.1rem;
        color: var(--white);
        opacity: 0.95;
        margin-bottom: 2rem;
        text-shadow: 0 1px 4px rgba(15, 23, 42, 0.5);
        line-height: 1.6;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    .loans-header-actions {
        display: flex;
        justify-content: center;
        gap: 1rem;
    }

    /* ==========================================
       CATEGORY FILTER TABS STYLES
       ========================================== */
    .loans-tabs-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #e2e8f0;
        margin-bottom: 1.75rem;
        position: relative;
    }

    .loans-tabs {
        display: flex;
        gap: 1.5rem;
    }

    .loan-tab-btn {
        padding: 0.75rem 0.5rem;
        background: none;
        border: none;
        font-family: var(--font-heading);
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--text-color);
        cursor: pointer;
        position: relative;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .loan-tab-btn:hover {
        color: var(--primary-color);
    }

    .loan-tab-btn.active {
        color: var(--primary-color);
    }

    .loan-tab-btn::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 3px;
        background-color: var(--primary-color);
        border-radius: 3px;
        transform: scaleX(0);
        transition: transform 0.25s ease;
    }

    .loan-tab-btn.active::after {
        transform: scaleX(1);
    }

    .tab-badge {
        font-size: 0.68rem;
        font-weight: 800;
        background-color: #f1f5f9;
        color: #64748b;
        padding: 0.15rem 0.45rem;
        border-radius: 20px;
        transition: all 0.2s ease;
    }

    .loan-tab-btn.active .tab-badge {
        background-color: var(--primary-light);
        color: var(--primary-color);
    }

    /* ==========================================
       PAGINATION STYLES
       ========================================== */
    .loans-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.35rem;
        margin-top: 2rem;
    }

    .pagination-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background-color: #ffffff;
        color: var(--dark-color);
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        user-select: none;
    }

    .pagination-btn:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background-color: var(--primary-light);
    }

    .pagination-btn.active {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: #ffffff;
    }

    .pagination-btn.disabled {
        opacity: 0.35;
        cursor: not-allowed;
        pointer-events: none;
    }

    .pagination-ellipsis {
        color: #64748b;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 0 0.15rem;
    }

    .compensation-inline-form {
        background-color: #fffbeb;
        border: 1px solid #fef3c7;
        border-radius: 8px;
        padding: 0.35rem 0.65rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin: 0;
        width: 100%;
        box-sizing: border-box;
    }

    .compensation-inline-title {
        font-size: 0.72rem;
        font-weight: 800;
        color: #b45309;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .bullet-options-inline {
        display: flex;
        gap: 0.5rem;
        font-size: 0.72rem;
    }

    .bullet-option-item {
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.15rem;
        margin: 0;
        font-weight: 600;
        color: #78350f;
    }

    .bullet-option-item input {
        margin: 0;
    }

    .btn-mini-send {
        font-size: 0.68rem;
        padding: 0.15rem 0.45rem;
        border-radius: 4px;
        font-weight: 800;
        border: none;
        cursor: pointer;
        background-color: #d97706;
        color: white;
    }

    .compensation-selected-badge {
        font-size: 0.72rem;
        font-weight: 700;
        color: #15803d;
        background-color: #f0fdf4;
        border: 1px solid #dcfce7;
        padding: 0.35rem 0.65rem;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        width: 100%;
        justify-content: center;
        box-sizing: border-box;
    }

    .loan-item-btns {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        width: 100%;
    }

    .btn-mini-action {
        padding: 0.35rem 0.65rem;
        font-size: 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        cursor: pointer;
        border: 1px solid var(--border-color);
        background: #ffffff;
        transition: background-color 0.2s;
        color: var(--dark-color);
    }

    .btn-mini-action:hover {
        background-color: #f8fafc;
    }

    .btn-mini-return {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 0.4rem 0.85rem;
        font-size: 0.75rem;
        font-weight: 700;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        cursor: pointer;
        transition: all 0.25s ease;
        height: 32px;
        justify-content: center;
        box-sizing: border-box;
        text-decoration: none;
    }

    .btn-mini-return:hover {
        opacity: 0.95;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
    }

    /* Fixed Invoice Button Hover Style - High Contrast */
    .btn-invoice {
        background-color: #ffffff;
        color: var(--primary-color);
        border: 1.5px solid var(--primary-color);
        padding: 0.4rem 0.85rem;
        font-size: 0.75rem;
        font-weight: 700;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        cursor: pointer;
        transition: all 0.25s ease;
        height: 32px;
        text-decoration: none;
        box-sizing: border-box;
        justify-content: center;
    }

    .btn-invoice:hover {
        background-color: var(--primary-color) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 10px rgba(30, 58, 138, 0.15) !important;
        border-color: var(--primary-color) !important;
    }

    .admin-process-badge {
        font-size: 0.72rem;
        color: #dc2626;
        font-weight: 800;
        background-color: #fef2f2;
        border: 1px solid #fee2e2;
        padding: 0.4rem 0.65rem;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        text-align: center;
        justify-content: center;
        width: 100%;
        box-sizing: border-box;
        white-space: nowrap;
    }

    /* Custom Premium File Upload Zone styles */
    .custom-file-upload-wrapper {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        width: 100%;
    }

    .custom-file-upload-zone {
        border: 2px dashed #cbd5e1;
        background-color: #f8fafc;
        border-radius: 8px;
        padding: 0.6rem 0.85rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        user-select: none;
        box-sizing: border-box;
        height: 50px;
        width: 100%;
    }

    .custom-file-upload-zone:hover {
        border-color: var(--primary-color);
        background-color: #eff6ff;
    }

    .custom-file-upload-zone.zone-selected {
        border-color: #10b981;
        background-color: #ecfdf5;
    }

    .upload-zone-icon {
        font-size: 1.35rem;
        color: #64748b;
        transition: color 0.2s;
    }

    .custom-file-upload-zone:hover .upload-zone-icon {
        color: var(--primary-color);
    }

    .custom-file-upload-zone.zone-selected .upload-zone-icon {
        color: #10b981;
    }

    .upload-zone-text {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
    }

    .upload-zone-primary {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--dark-color);
    }

    .upload-zone-secondary {
        font-size: 0.62rem;
        color: #64748b;
    }

    .file-name-display {
        font-size: 0.72rem;
        color: #64748b;
        font-style: italic;
        padding-left: 0.25rem;
        text-overflow: ellipsis;
        overflow: hidden;
        white-space: nowrap;
        max-width: 250px;
    }

    .file-name-display.file-selected {
        color: #059669;
        font-weight: 700;
        font-style: normal;
    }

    /* =========================================================================
       NEW PREMIUM BLACKLIST & PAYMENT PORTAL OVERHAUL
       ========================================================================= */
    .premium-blacklist-card-v2 {
        background: #ffffff;
        border: 1px solid #fee2e2;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(239, 68, 68, 0.04);
        display: grid;
        grid-template-columns: 200px 1fr;
        gap: 2.25rem;
        align-items: start;
        text-align: left;
    }

    .blacklist-left-panel {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 1rem;
        padding-top: 0.5rem;
    }

    .blacklist-icon-glow {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(239, 68, 68, 0.15) 0%, rgba(239, 68, 68, 0.02) 70%);
        border: 1px solid rgba(239, 68, 68, 0.15);
        color: #ef4444;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.25rem;
        box-shadow: 0 8px 24px rgba(239, 68, 68, 0.1);
    }

    .blacklist-status-badge {
        background: #fee2e2;
        color: #991b1b;
        font-size: 0.68rem;
        font-weight: 800;
        padding: 0.35rem 0.75rem;
        border-radius: 30px;
        border: 1px solid #fca5a5;
        letter-spacing: 0.05em;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
    }

    .status-dot-blink {
        width: 8px;
        height: 8px;
        background-color: #ef4444;
        border-radius: 50%;
        animation: blinkAnimation 1.5s infinite;
    }

    @keyframes blinkAnimation {
        0% { opacity: 0.4; }
        50% { opacity: 1; }
        100% { opacity: 0.4; }
    }

    .blacklist-right-panel h3 {
        margin: 0 0 0.5rem 0;
        font-family: var(--font-heading);
        font-size: 1.4rem;
        color: #991b1b;
        font-weight: 800;
    }

    .blacklist-desc {
        font-size: 0.9rem;
        color: #4b5563;
        line-height: 1.6;
        margin: 0 0 1.5rem 0;
    }

    .blacklist-policy-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }

    .policy-card {
        background: #fafafa;
        border: 1px solid #f3f4f6;
        border-radius: 12px;
        padding: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .policy-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
    }

    .policy-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .policy-icon.red {
        background: #fee2e2;
        color: #ef4444;
    }

    .policy-icon.green {
        background: #d1fae5;
        color: #059669;
    }

    .policy-info {
        display: flex;
        flex-direction: column;
        text-align: left;
    }

    .policy-label {
        font-size: 0.6rem;
        color: #9ca3af;
        font-weight: 700;
        letter-spacing: 0.05em;
    }

    .policy-val {
        font-size: 0.8rem;
        color: #374151;
        font-weight: 700;
        margin-top: 1px;
    }

    /* =========================================================================
       NEW PAYMENT PORTAL CARD & VIRTUAL CARD STYLING
       ========================================================================= */
    .payment-portal-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2.5rem;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.03);
    }

    .payment-portal-grid {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 2.5rem;
        align-items: start;
    }

    .modern-bank-card-container {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
    }

    .simple-va-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.25rem;
        width: 100%;
        max-width: 300px;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        text-align: left;
    }

    .va-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .va-bank-badge {
        background: var(--primary-color);
        color: #ffffff;
        font-size: 0.65rem;
        font-weight: 800;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        letter-spacing: 0.05em;
    }

    .va-bank-badge.mandiri {
        background: #f59e0b;
    }

    .va-bank-badge.bni {
        background: #f97316;
    }

    .va-title {
        font-size: 0.65rem;
        color: #64748b;
        font-weight: 700;
        letter-spacing: 0.05em;
    }

    .va-number-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0.5rem 0.75rem;
    }

    .va-number {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        letter-spacing: 1px;
    }

    .va-copy-btn {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #475569;
        padding: 0.25rem 0.55rem;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        transition: all 0.15s ease;
    }

    .va-copy-btn:hover {
        background: var(--primary-color);
        color: #ffffff;
        border-color: var(--primary-color);
    }

    .va-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.75rem;
        border-top: 1px solid #e2e8f0;
        padding-top: 0.65rem;
    }

    .va-label {
        color: #64748b;
        font-weight: 500;
    }

    .va-holder {
        color: #0f172a;
        font-weight: 700;
    }

    /* =========================================================================
       TIMELINE STEPS STYLING
       ========================================================================= */
    .payment-steps-timeline-panel {
        text-align: left;
    }

    .payment-steps-timeline-panel h3 {
        margin: 0 0 0.5rem 0;
        font-family: var(--font-heading);
        color: var(--primary-color);
        font-weight: 800;
        font-size: 1.3rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .payment-panel-intro {
        font-size: 0.9rem;
        color: #4b5563;
        line-height: 1.5;
        margin: 0 0 1.5rem 0;
    }

    .timeline-steps {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        position: relative;
        padding-left: 0.5rem;
    }

    .timeline-step {
        display: flex;
        gap: 1.25rem;
        align-items: flex-start;
        position: relative;
        z-index: 2;
    }

    .timeline-step:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 15px;
        top: 32px;
        bottom: -1.25rem;
        width: 2px;
        background: #e5e7eb;
        z-index: 1;
    }

    .timeline-number-node {
        width: 32px;
        height: 32px;
        background: #ffffff;
        border: 2.5px solid var(--primary-color);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 3px 6px rgba(59, 130, 246, 0.1);
    }

    .timeline-content-block {
        display: flex;
        flex-direction: column;
        text-align: left;
    }

    .step-title-text {
        font-size: 0.9rem;
        font-weight: 800;
        color: var(--dark-color);
        margin-bottom: 0.15rem;
    }

    .step-desc-text {
        font-size: 0.82rem;
        color: #4b5563;
        line-height: 1.5;
        margin: 0;
    }

    .payment-step-text strong {
        color: var(--dark-color);
        font-weight: 700;
    }

    /* Option selector radio cards styling */
    .payment-option-label {
        display: block;
    }

    .payment-option-card {
        border: 2px solid #cbd5e1;
        background-color: #ffffff;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    
    .payment-option-card:hover {
        border-color: #94a3b8;
        background-color: #f8fafc;
    }

    .payment-radio-input:checked + .payment-option-card {
        border-color: var(--primary-color) !important;
        background-color: #eff6ff !important;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.08) !important;
    }

    .payment-radio-input:checked + .payment-option-card .payment-radio-circle {
        border-color: var(--primary-color) !important;
        background-color: var(--primary-color) !important;
    }

    .payment-radio-input:checked + .payment-option-card .payment-radio-circle::after {
        content: '';
        position: absolute;
        width: 4px;
        height: 4px;
        background-color: #ffffff;
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .payment-radio-input:checked + .payment-option-card .payment-card-title {
        color: var(--primary-color) !important;
    }

    .empty-state {
        background-color: #ffffff;
        border-radius: 12px;
        border: 1px dashed var(--border-color);
        padding: 3rem 2rem;
        text-align: center;
    }

    .empty-state-icon {
        width: 54px;
        height: 54px;
        background-color: rgba(59, 130, 246, 0.06);
        color: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 1.5rem;
        margin: 0 auto 1.25rem;
    }

    .empty-state h3 {
        font-family: var(--font-heading);
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--dark-color);
        margin: 0 0 0.5rem 0;
    }

    .empty-state p {
        color: var(--text-color);
        font-size: 0.88rem;
        margin: 0 auto 1.25rem;
        max-width: 350px;
    }

    /* Print friendly Compact Invoice Modal */
    .invoice-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        z-index: 2000;
        align-items: center;
        justify-content: center;
    }

    .invoice-card {
        background-color: white;
        width: 95%;
        max-width: 360px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(15, 23, 42, 0.15);
        padding: 1.25rem;
        position: relative;
        max-height: 95vh;
        overflow-y: auto;
        box-sizing: border-box;
    }

    .invoice-close {
        position: absolute;
        top: 0.6rem;
        right: 0.85rem;
        font-size: 1.15rem;
        font-weight: 700;
        color: #94a3b8;
        cursor: pointer;
        transition: color 0.2s;
        line-height: 1;
    }

    .invoice-close:hover {
        color: #0f172a;
    }

    .invoice-header {
        text-align: center;
        border-bottom: 2px dashed #cbd5e1;
        padding-bottom: 0.5rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    .invoice-header h2 {
        font-family: var(--font-heading);
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--primary-color);
        margin: 0 0 0.1rem 0;
    }

    .invoice-header p {
        margin: 0;
        font-size: 0.72rem;
        color: var(--text-color);
    }

    /* Receipt Detail Rows - Compacted */
    .invoice-details-list {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        border-bottom: 2px dashed #cbd5e1;
        padding-bottom: 0.5rem;
        margin-bottom: 0.5rem;
        text-align: left;
    }

    .invoice-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.78rem;
    }

    .invoice-detail-row.double-col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
    }

    .invoice-detail-sub-col {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    .detail-label {
        color: #64748b;
        font-weight: 500;
    }

    .detail-value {
        color: var(--dark-color);
        text-align: right;
    }

    .invoice-detail-row.total {
        border-top: 1px dashed #cbd5e1;
        padding-top: 0.4rem;
        margin-top: 0.2rem;
    }

    .invoice-footer {
        text-align: center;
        font-size: 0.68rem;
        color: #94a3b8;
        border-top: 1px dashed #cbd5e1;
        padding-top: 0.5rem;
        margin-top: 0.5rem;
    }

    /* Print overrides */
    @media print {
        body * {
            visibility: hidden;
        }
        
        main,
        .loans-container,
        #invoiceModal,
        #invoiceModal * {
            visibility: visible !important;
        }

        header,
        footer,
        #global-skeleton-loader,
        .loans-header,
        .premium-blacklist-card-v2,
        .payment-portal-card,
        .loan-list,
        .invoice-close,
        .btn-print-action {
            display: none !important;
        }

        #invoiceModal {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            height: auto !important;
            background: none !important;
            backdrop-filter: none !important;
            display: block !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .invoice-card {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 auto !important;
            width: 100% !important;
            max-width: 450px !important;
            max-height: none !important;
            overflow: visible !important;
        }
    }

    /* RESPONSIVE DESIGN FOR MOBILE & TABLETS */
    @media (max-width: 768px) {
        .loans-container {
            padding: 1.5rem 0;
        }

        .loan-list {
            grid-template-columns: 1fr;
        }

        .loan-item-row {
            padding: 1rem;
        }

        .premium-blacklist-card-v2 {
            grid-template-columns: 1fr;
            gap: 1.5rem;
            padding: 1.25rem;
        }

        .blacklist-left-panel {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            border-bottom: 1px solid #fee2e2;
            padding-bottom: 1rem;
        }

        .blacklist-icon-glow {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
        }

        .blacklist-policy-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }

        .payment-portal-card {
            padding: 1.25rem;
        }

        .payment-portal-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .simple-va-box {
            max-width: 100%;
        }

        .loans-header {
            padding: 4rem 0 3rem;
        }

        .loans-header h1 {
            font-size: 2rem;
        }

        .loans-header p {
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }

        .loans-tabs {
            gap: 0.75rem;
            width: 100%;
            justify-content: space-between;
        }

        .loan-tab-btn {
            padding: 0.6rem 0.25rem;
            font-size: 0.82rem;
            flex: 1;
            justify-content: center;
        }

        .tab-badge {
            font-size: 0.6rem;
            padding: 0.1rem 0.35rem;
        }
        
        .compensation-inline-form {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
            padding: 0.5rem;
        }
        
        .bullet-options-inline {
            width: 100%;
            justify-content: space-between;
        }
        
        .btn-mini-send {
            width: 100%;
            text-align: center;
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Header Banner (Full Width) -->
<section class="loans-header">
    <div class="container">
        <h1>Peminjaman Saya</h1>
        <p>Kelola riwayat peminjaman buku Anda secara mandiri. Pantau batas waktu pengembalian untuk menghindari denda keterlambatan secara transparan.</p>
        <div class="loans-header-actions">
            <a href="<?= base_url('perpustakaan') ?>" class="btn btn-primary"> Pinjam Buku Baru</a>
        </div>
    </div>
</section>

<section class="loans-container" style="padding-top: 2rem;">
    <div class="container">

        <?php if ($user_is_blacklisted): ?>
            <div class="premium-blacklist-card-v2">
                <div class="blacklist-left-panel">
                    <div class="blacklist-icon-glow">
                        <i class="fa-solid fa-shield-virus"></i>
                    </div>
                    <span class="blacklist-status-badge"><span class="status-dot-blink"></span> DITANGGUHKAN</span>
                </div>
                <div class="blacklist-right-panel">
                    <h3>Akun Anda Diblacklist!</h3>
                    <p class="blacklist-desc">Akun Anda dinonaktifkan sementara karena melewati batas waktu pengembalian buku <strong>(> 7 hari terlambat)</strong>, atau buku hilang tanpa pelunasan ganti rugi. Anda tidak dapat melakukan peminjaman baru sampai menyelesaikan sanksi di perpustakaan sekolah.</p>
                    
                    <div class="blacklist-policy-grid">
                        <div class="policy-card">
                            <div class="policy-icon red"><i class="fa-solid fa-calendar-times"></i></div>
                            <div class="policy-info">
                                <span class="policy-label">BATAS WAKTU</span>
                                <span class="policy-val">Pengembalian > 7 Hari</span>
                            </div>
                        </div>
                        <div class="policy-card">
                            <div class="policy-icon red"><i class="fa-solid fa-ban"></i></div>
                            <div class="policy-info">
                                <span class="policy-label">DAMPAK</span>
                                <span class="policy-val">Blokir Peminjaman Baru</span>
                            </div>
                        </div>
                        <div class="policy-card">
                            <div class="policy-icon green"><i class="fa-solid fa-user-shield"></i></div>
                            <div class="policy-info">
                                <span class="policy-label">SOLUSI</span>
                                <span class="policy-val">Hubungi Petugas Perpustakaan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php
            $show_payment_info = false;
            if (!empty($loans)) {
                foreach ($loans as $l) {
                    $is_late_active = ($l['status'] === 'Borrowed' && $l['late_days'] > 0);
                    $is_lost_unverified = ($l['status'] === 'Lost' && !$l['is_verified']);
                    
                    if ($is_late_active || $is_lost_unverified) {
                        $show_payment_info = true;
                        break;
                    }
                }
            }
        ?>
        <?php if ($show_payment_info): ?>
            <div class="payment-portal-card">
                <div class="payment-portal-grid">
                    <!-- Column 1: Simple VA Boxes (Mandiri & BNI) -->
                    <div class="modern-bank-card-container">
                        <div style="display: flex; flex-direction: column; gap: 0.75rem; width: 100%; max-width: 300px;">
                            <!-- Mandiri VA -->
                            <div class="simple-va-box">
                                <div class="va-header">
                                    <span class="va-bank-badge mandiri">MANDIRI VA</span>
                                    <span class="va-title">REKENING VIRTUAL</span>
                                </div>
                                <div class="va-number-container">
                                    <span class="va-number">88308179131887</span>
                                    <button type="button" class="va-copy-btn" onclick="copyVirtualAccount('88308179131887', this)">
                                        <i class="fa-regular fa-copy"></i> Salin
                                    </button>
                                </div>
                                <div class="va-footer">
                                    <span class="va-label">Atas Nama:</span>
                                    <span class="va-holder">SDN Cimuning 3</span>
                                </div>
                            </div>
                            
                            <!-- BNI VA -->
                            <div class="simple-va-box">
                                <div class="va-header">
                                    <span class="va-bank-badge bni">BNI VA</span>
                                    <span class="va-title">REKENING VIRTUAL</span>
                                </div>
                                <div class="va-number-container">
                                    <span class="va-number">98808179131887</span>
                                    <button type="button" class="va-copy-btn" onclick="copyVirtualAccount('98808179131887', this)">
                                        <i class="fa-regular fa-copy"></i> Salin
                                    </button>
                                </div>
                                <div class="va-footer">
                                    <span class="va-label">Atas Nama:</span>
                                    <span class="va-holder">SDN Cimuning 3</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Column 2: Timeline Steps & Details -->
                    <div class="payment-steps-timeline-panel">
                        <h3><i class="fa-solid fa-receipt"></i> Informasi Pembayaran Denda / Ganti Rugi</h3>
                        <p class="payment-panel-intro">Untuk melakukan pembayaran denda keterlambatan atau ganti rugi buku hilang via uang, silakan transfer ke nomor rekening virtual Bank Mandiri atau BNI sekolah di samping.</p>
                        
                        <div class="timeline-steps">
                            <div class="timeline-step">
                                <div class="timeline-number-node">1</div>
                                <div class="timeline-content-block">
                                    <span class="step-title-text">Nominal Pembayaran</span>
                                    <p class="step-desc-text">Transfer sesuai nominal denda / harga buku yang tertera pada <strong>Invoice</strong> peminjaman Anda.</p>
                                </div>
                            </div>
                            <div class="timeline-step">
                                <div class="timeline-number-node">2</div>
                                <div class="timeline-content-block">
                                    <span class="step-title-text">Verifikasi Rekening</span>
                                    <p class="step-desc-text">Pastikan nama penerima transfer adalah <strong>SDN Cimuning 3</strong>.</p>
                                </div>
                            </div>
                            <div class="timeline-step">
                                <div class="timeline-number-node">3</div>
                                <div class="timeline-content-block">
                                    <span class="step-title-text">Unggah Bukti Transfer</span>
                                    <p class="step-desc-text">Setelah transfer berhasil, unggah foto bukti transfer pada kartu peminjaman buku Anda di bawah ini untuk proses verifikasi oleh Admin.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($loans)): ?>
            <!-- Tabs untuk Kategori Peminjaman -->
            <div class="loans-tabs-container" id="katalog-loans">
                <div class="loans-tabs" style="display: flex; gap: 0.5rem; flex-wrap: wrap; border-bottom: none; width: 100%;">
                    <button class="loan-tab-btn active" data-tab="borrowed">
                        <i class="fa-solid fa-book-open"></i> Dipinjam
                        <span class="tab-badge" id="badge-borrowed">0</span>
                    </button>
                    <button class="loan-tab-btn" data-tab="late">
                        <i class="fa-solid fa-triangle-exclamation"></i> Terlambat
                        <span class="tab-badge" id="badge-late">0</span>
                    </button>
                    <button class="loan-tab-btn" data-tab="lost">
                        <i class="fa-solid fa-circle-xmark"></i> Hilang/Rusak
                        <span class="tab-badge" id="badge-lost">0</span>
                    </button>
                    <button class="loan-tab-btn" data-tab="pending">
                        <i class="fa-solid fa-spinner"></i> Menunggu
                        <span class="tab-badge" id="badge-pending">0</span>
                    </button>
                    <button class="loan-tab-btn" data-tab="returned">
                        <i class="fa-solid fa-circle-check"></i> Selesai
                        <span class="tab-badge" id="badge-returned">0</span>
                    </button>
                </div>
            </div>

            <div class="loan-list">
                <?php foreach ($loans as $loan): ?>
                    <?php 
                        $book_code = 'B-' . str_pad($loan['id_book'], 3, '0', STR_PAD_LEFT);
                        $default_covers = [
                            'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?q=80&w=400',
                            'https://images.unsplash.com/photo-1532012197267-da84d127e765?q=80&w=400',
                            'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?q=80&w=400',
                            'https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=400'
                        ];
                        $cover = $default_covers[$loan['id_book'] % count($default_covers)];
                        if (!empty($loan['book_cover'])) {
                            if (file_exists(FCPATH . $loan['book_cover'])) {
                                $cover = base_url($loan['book_cover']);
                            } elseif (file_exists(FCPATH . 'assets/uploads/' . $loan['book_cover'])) {
                                $cover = base_url('assets/uploads/' . $loan['book_cover']);
                            }
                        }
                        $isLate = ($loan['late_days'] > 0 || $loan['status'] === 'Lost');
                        
                        // Determine tab status category
                        $tabStatus = 'pending';
                        if ($loan['status'] === 'Returned') {
                            $tabStatus = 'returned';
                        } elseif ($loan['status'] === 'Lost') {
                            $tabStatus = 'lost';
                        } elseif ($loan['status'] === 'Borrowed') {
                            if ($loan['late_days'] > 0) {
                                $tabStatus = 'late';
                            } else {
                                $tabStatus = 'borrowed';
                            }
                        }
                    ?>
                    <div class="loan-item-row" data-status="<?= $tabStatus ?>">
                        <!-- Horizontal container for cover image and info -->
                        <div style="display: flex; gap: 1.25rem; align-items: start; width: 100%;">
                            <!-- Column 1: Book Cover Column -->
                            <div class="loan-item-cover-box" style="margin: 0;">
                                <img src="<?= $cover ?>" alt="<?= esc($loan['book_title']) ?>">
                            </div>
                            
                            <!-- Column 2: Book Info & Dates Column -->
                            <div class="loan-item-info-group" style="margin: 0;">
                                <div class="loan-item-info-box">
                                    <h4 class="loan-item-title"><?= esc($loan['book_title']) ?></h4>
                                    <p class="loan-item-author">Penulis: <?= esc($loan['book_author'] ?? 'Anonim') ?></p>
                                </div>
                                
                                <div class="loan-item-dates-box">
                                    <div class="date-item">
                                        <span class="date-label">Pinjam:</span>
                                        <span class="date-val"><?= date('d M Y', strtotime($loan['borrow_date'])) ?></span>
                                    </div>
                                    <span class="date-sep">|</span>
                                    <div class="date-item" style="position: relative;">
                                         <span class="date-label">Batas:</span>
                                         <span class="date-val overdue-color"><?= date('d M Y', strtotime($loan['return_date'])) ?></span>
                                         <?php 
                                             if ($loan['status'] === 'Borrowed') {
                                                 $today = strtotime(date('Y-m-d'));
                                                 $return_time = strtotime($loan['return_date']);
                                                 $diff_seconds = $return_time - $today;
                                                 $remaining_days = floor($diff_seconds / (60 * 60 * 24));
                                                 if ($remaining_days >= 0 && $remaining_days < 3): 
                                         ?>
                                             <span class="loan-warning-tooltip-container">
                                                 <i class="fa-solid fa-circle-exclamation" style="color: #d97706; font-size: 0.85rem;"></i>
                                                 <span class="loan-warning-tooltip">
                                                     Jangan lupa untuk mengembalikan buku sebelum tanggal yang ditentukan.
                                                     <span class="tooltip-arrow"></span>
                                                 </span>
                                             </span>
                                         <?php 
                                                 endif; 
                                             } 
                                         ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Column 3: Status and Fines Column -->
                        <div class="loan-item-status-group" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                            <div class="loan-item-status-row">
                                <span class="status-badge status-<?= $tabStatus ?>">
                                    <?php 
                                        if ($tabStatus === 'pending') {
                                            echo 'Menunggu';
                                        } elseif ($tabStatus === 'returned') {
                                            echo 'Selesai';
                                        } elseif ($tabStatus === 'lost') {
                                            echo 'Hilang/Rusak';
                                        } elseif ($tabStatus === 'late') {
                                            echo 'Terlambat';
                                        } else {
                                            echo 'Dipinjam';
                                        }
                                    ?>
                                </span>
                            </div>
                            
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <?php if ($loan['status'] === 'Returned'): ?>
                                    <?php if ($loan['fine_amount'] > 0): ?>
                                        <span class="loan-item-fine">Rp <?= number_format($loan['fine_amount'], 0, ',', '.') ?></span>
                                    <?php endif; ?>
                                <?php elseif ($isLate): ?>
                                    <span class="loan-item-fine">Rp <?= number_format($loan['calculated_fine'], 0, ',', '.') ?></span>
                                <?php endif; ?>
                                
                                 <?php if ($loan['status'] === 'Pending' || $loan['status'] === 'Returned'): ?>
                                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                                        <button class="btn btn-invoice show-invoice-btn"
                                                data-id="<?= $loan['id_borrowing'] ?>"
                                                data-title="<?= esc($loan['book_title']) ?>"
                                                data-code="<?= $book_code ?>"
                                                data-author="<?= esc($loan['book_author'] ?? 'Anonim') ?>"
                                                data-price="<?= $loan['book_price'] ?>"
                                                data-borrow="<?= date('d M Y', strtotime($loan['borrow_date'])) ?>"
                                                data-return="<?= date('d M Y', strtotime($loan['return_date'])) ?>"
                                                data-actual="<?= $loan['returned_date'] ? date('d M Y', strtotime($loan['returned_date'])) : '-' ?>"
                                                data-status="<?= $loan['status'] ?>"
                                                data-late="<?= $loan['late_days'] ?>"
                                                data-fine="<?= $loan['calculated_fine'] ?>"
                                                style="margin: 0;">
                                            <i class="fa-solid fa-file-invoice-dollar"></i> Invoice
                                        </button>
                                        <?php if ($loan['status'] === 'Pending'): ?>
                                            <form action="<?= base_url('perpustakaan/peminjaman/batalkan/' . $loan['id_borrowing']) ?>" method="POST" style="display: inline-block; margin: 0;">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-mini-return" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; margin: 0; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.15); height: 32px;">
                                                    <i class="fa-solid fa-ban"></i> Batalkan
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Column 4: Actions Column -->
                        <?php if ($loan['status'] === 'Borrowed'): ?>
                            <div class="loan-item-actions-group">
                                <div class="loan-item-btns" style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                    <button class="btn btn-invoice show-invoice-btn"
                                            data-id="<?= $loan['id_borrowing'] ?>"
                                            data-title="<?= esc($loan['book_title']) ?>"
                                            data-code="<?= $book_code ?>"
                                            data-author="<?= esc($loan['book_author'] ?? 'Anonim') ?>"
                                            data-price="<?= $loan['book_price'] ?>"
                                            data-borrow="<?= date('d M Y', strtotime($loan['borrow_date'])) ?>"
                                            data-return="<?= date('d M Y', strtotime($loan['return_date'])) ?>"
                                            data-actual="<?= $loan['returned_date'] ? date('d M Y', strtotime($loan['returned_date'])) : '-' ?>"
                                            data-status="<?= $loan['status'] ?>"
                                            data-late="<?= $loan['late_days'] ?>"
                                            data-fine="<?= $loan['calculated_fine'] ?>">
                                        <i class="fa-solid fa-file-invoice-dollar"></i> Invoice
                                    </button>

                                    <?php if ($loan['late_days'] == 0): ?>
                                        <form action="<?= base_url('perpustakaan/peminjaman/kembalikan/' . $loan['id_borrowing']) ?>" method="POST" style="display: inline-block; margin: 0;">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-mini-return">
                                                <i class="fa-solid fa-arrow-rotate-left"></i> Kembalikan
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <button type="button" class="btn btn-mini-return btn-report-lost" 
                                            data-id="<?= $loan['id_borrowing'] ?>" 
                                            data-title="<?= esc($loan['book_title']) ?>" 
                                            data-price="<?= $loan['book_price'] ?>"
                                            style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; margin: 0; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.15); height: 32px;">
                                        <i class="fa-solid fa-triangle-exclamation"></i> Laporkan Hilang/Rusak
                                    </button>
                                </div>

                                <?php if ($loan['late_days'] > 0): ?>
                                    <span class="admin-process-badge"><i class="fa-solid fa-hand-holding-dollar"></i> Proses via Admin setelah transfer</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- Proof Upload Form / Proof Verification Status (Full-width row) -->
                        <?php if ($isLate && $loan['status'] !== 'Returned'): ?>
                            <?php if (empty($loan['payment_proof'])): ?>
                                <div style="border-top: 1.5px dashed #cbd5e1; padding-top: 1rem; margin-top: auto; width: 100%; display: flex; flex-direction: column;">
                                    <div style="background-color: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 0.85rem 1rem; width: 100%; box-sizing: border-box;">
                                        <form action="<?= base_url('perpustakaan/peminjaman/upload-proof/' . $loan['id_borrowing']) ?>" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 0.75rem; width: 100%; text-align: left;">
                                            <?= csrf_field() ?>
                                            <div style="display: flex; justify-content: space-between; font-weight: 800; color: var(--dark-color); margin-bottom: 0.25rem; border-bottom: 1px dotted #e2e8f0; padding-bottom: 0.25rem;">
                                                <span style="font-size: 0.85rem; font-weight: 700; display: flex; align-items: center; gap: 0.35rem; margin: 0;">
                                                    <i class="fa-solid fa-receipt" style="color: var(--primary-color); margin-right: 0.25rem;"></i>
                                                    <?= ($loan['late_days'] > 7 || $loan['status'] === 'Lost') ? 'Konfirmasi Ganti Rugi Buku (Transfer):' : 'Konfirmasi Pembayaran Denda (Transfer):' ?>
                                                </span>
                                                <span style="color: var(--primary-color);">#<?= $loan['id_borrowing'] ?></span>
                                            </div>
                                            
                                            <div style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-start; width: 100%;">
                                                
                                                <!-- Custom Premium File Upload Input -->
                                                <div style="display: flex; flex-direction: column; gap: 0.3rem; min-width: 220px; flex: 1; text-align: left;">
                                                    <span style="font-size: 0.75rem; font-weight: 600; color: #64748b;">Unggah Gambar Bukti:</span>
                                                    <div class="custom-file-upload-wrapper">
                                                        <div class="custom-file-upload-zone" id="upload_zone_<?= $loan['id_borrowing'] ?>">
                                                            <i class="fa-solid fa-cloud-arrow-up upload-zone-icon"></i>
                                                            <div class="upload-zone-text">
                                                                <span class="upload-zone-primary">Pilih Gambar Bukti</span>
                                                                <span class="upload-zone-secondary">Format: JPG, PNG (Max 2MB)</span>
                                                            </div>
                                                            <input type="file" name="proof_image" id="proof_image_<?= $loan['id_borrowing'] ?>" accept="image/*" required class="real-file-input" style="display: none;">
                                                        </div>
                                                        <div class="file-name-display" id="file_name_<?= $loan['id_borrowing'] ?>">Belum ada file yang dipilih</div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Submit button -->
                                                <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1.25rem; font-size: 0.82rem; font-weight: 700; border-radius: 8px; margin: 0; white-space: nowrap; height: 50px; display: inline-flex; align-items: center; justify-content: center; background-color: var(--primary-color); border-color: var(--primary-color); align-self: flex-start; margin-top: 1.35rem;">Kirim Bukti</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div style="border-top: 1.5px dashed #cbd5e1; padding-top: 1rem; margin-top: auto; width: 100%; display: flex; flex-direction: column;">
                                    <div style="background-color: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 0.85rem 1rem; width: 100%; box-sizing: border-box; display: flex; flex-direction: column; gap: 0.5rem; text-align: left;">
                                        <div style="display: flex; justify-content: space-between; font-weight: 800; color: var(--dark-color); border-bottom: 1px dotted #e2e8f0; padding-bottom: 0.25rem;">
                                            <span><i class="fa-solid fa-receipt" style="color: var(--primary-color); margin-right: 0.25rem;"></i> Bukti Pembayaran</span>
                                            <span style="color: var(--primary-color);">#<?= $loan['id_borrowing'] ?></span>
                                        </div>
                                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.25rem;">
                                            <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                                                <a href="<?= base_url($loan['payment_proof']) ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 0.25rem; font-size: 0.82rem; color: var(--primary-color); font-weight: 700; text-decoration: none;">
                                                    <i class="fa-solid fa-image"></i> Lihat Bukti Saya
                                                </a>
                                            </div>
                                            <?php if (!$loan['is_verified']): ?>
                                                <span style="font-size: 0.78rem; color: #d97706; font-weight: bold; background-color: #fffbeb; border: 1px solid #fcd34d; padding: 0.25rem 0.55rem; border-radius: 6px; display: inline-flex; align-items: center; gap: 0.25rem;"><i class="fa-solid fa-spinner fa-spin"></i> Menunggu Verifikasi</span>
                                            <?php else: ?>
                                                <span style="font-size: 0.78rem; color: #059669; font-weight: bold; background-color: #ecfdf5; border: 1px solid #a7f3d0; padding: 0.25rem 0.55rem; border-radius: 6px; display: inline-flex; align-items: center; gap: 0.25rem;"><i class="fa-solid fa-circle-check"></i> Terverifikasi</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div style="border-top: 1.5px dashed #cbd5e1; padding-top: 1rem; margin-top: auto; width: 100%; display: flex; flex-direction: column;">
                                <div style="background-color: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 0.85rem 1rem; font-size: 0.75rem; color: #475569; width: 100%; display: flex; flex-direction: column; justify-content: center; gap: 0.25rem; box-sizing: border-box;">
                                    <div style="display: flex; justify-content: space-between; font-weight: 800; color: var(--dark-color); margin-bottom: 0.25rem; border-bottom: 1px dotted #e2e8f0; padding-bottom: 0.25rem;">
                                        <span><i class="fa-solid fa-receipt" style="color: var(--primary-color); margin-right: 0.25rem;"></i> Ringkasan Invoice</span>
                                        <span style="color: var(--primary-color);">#<?= $loan['id_borrowing'] ?></span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span style="color: #64748b; font-weight: 500;">Kode Buku:</span>
                                        <span style="font-weight: 700; color: var(--dark-color);"><?= $book_code ?></span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span style="color: #64748b; font-weight: 500;">Harga Buku:</span>
                                        <span style="font-weight: 700; color: var(--dark-color);">Rp <?= number_format($loan['book_price'], 0, ',', '.') ?></span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span style="color: #64748b; font-weight: 500;">Denda Keterlambatan:</span>
                                        <span style="font-weight: 800; color: <?= $loan['calculated_fine'] > 0 ? '#e11d48' : '#059669' ?>;">Rp <?= number_format($loan['calculated_fine'], 0, ',', '.') ?></span>
                                    </div>
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <span style="color: #64748b; font-weight: 500;">Status Peminjaman:</span>
                                        <span style="font-weight: 700; color: <?= $loan['status'] === 'Pending' ? '#d97706' : ($loan['status'] === 'Returned' ? '#059669' : '#1e3a8a') ?>;">
                                            <?= $loan['status'] === 'Pending' ? 'Menunggu Persetujuan' : ($loan['status'] === 'Returned' ? 'Selesai Dikembalikan' : 'Sedang Dipinjam') ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Dynamic JS Empty States -->
            <div class="empty-state" id="empty-state-active" style="display: none;">
                <div class="empty-state-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <h3>Tidak Ada Peminjaman Aktif</h3>
                <p>Anda belum mengajukan peminjaman buku apa pun, atau peminjaman Anda sebelumnya telah selesai dikembalikan.</p>
                <a href="<?= base_url('perpustakaan') ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; border-radius: 8px;">Cari Buku Sekarang <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <div class="empty-state" id="empty-state-completed" style="display: none;">
                <div class="empty-state-icon">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <h3>Belum Ada Riwayat Selesai</h3>
                <p>Riwayat peminjaman buku yang telah selesai dikembalikan akan muncul di sini.</p>
                <a href="<?= base_url('perpustakaan') ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; border-radius: 8px;">Pinjam Buku Baru <i class="fa-solid fa-arrow-right"></i></a>
            </div>

            <!-- Pagination container -->
            <div class="loans-pagination" id="loans-pagination"></div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <h3>Tidak Ada Peminjaman Aktif</h3>
                <p>Anda belum mengajukan peminjaman buku apa pun, atau peminjaman Anda sebelumnya telah selesai dikembalikan.</p>
                <a href="<?= base_url('perpustakaan') ?>" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; border-radius: 8px;">Cari Buku Sekarang <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Invoice View Modal (Receipt Format) -->
<div id="invoiceModal" class="invoice-overlay">
    <div class="invoice-card">
        <span class="invoice-close" id="closeInvoiceBtn">&times;</span>
        
        <div class="invoice-print-area" id="invoicePrintArea">
            <div class="invoice-header">
                <h2>BUKTI PEMINJAMAN</h2>
                <p>SDN Cimuning 3 E-Library</p>
                <div style="font-size: 0.72rem; color: #94a3b8; margin-top: 0.25rem;">
                    ID TRANS: #<span id="inv-trans-id"></span> | Cetak: <?= date('d M Y') ?>
                </div>
            </div>

            <div class="invoice-details-list">
                <div class="invoice-detail-row">
                    <span class="detail-label">Siswa</span>
                    <span class="detail-value"><strong><?= esc(session()->get('name')) ?></strong> (Kelas <?= esc(session()->get('class')) ?>)</span>
                </div>
                <div class="invoice-detail-row">
                    <span class="detail-label">Buku</span>
                    <span class="detail-value"><strong><span id="inv-book-title"></span></strong></span>
                </div>
                <div class="invoice-detail-row" style="display: none;">
                    <span id="inv-book-author"></span>
                </div>
                
                <div class="invoice-detail-row double-col">
                    <div class="invoice-detail-sub-col">
                        <span class="detail-label">Kode</span>
                        <span class="detail-value" id="inv-book-code"></span>
                    </div>
                    <div class="invoice-detail-sub-col" style="border-left: 1px solid #e2e8f0; padding-left: 0.75rem;">
                        <span class="detail-label">Harga</span>
                        <span class="detail-value">Rp <span id="inv-book-price"></span></span>
                    </div>
                </div>
                
                <div class="invoice-detail-row double-col">
                    <div class="invoice-detail-sub-col">
                        <span class="detail-label">Pinjam</span>
                        <span class="detail-value" id="inv-borrow-date"></span>
                    </div>
                    <div class="invoice-detail-sub-col" style="border-left: 1px solid #e2e8f0; padding-left: 0.75rem;">
                        <span class="detail-label">Batas</span>
                        <span class="detail-value" id="inv-return-date" style="font-weight: 700; color: #e11d48;"></span>
                    </div>
                </div>
                
                <div class="invoice-detail-row double-col">
                    <div class="invoice-detail-sub-col">
                        <span class="detail-label">Status</span>
                        <span class="detail-value" id="inv-status" style="font-weight: 700;"></span>
                    </div>
                    <div class="invoice-detail-sub-col" style="border-left: 1px solid #e2e8f0; padding-left: 0.75rem;">
                        <span class="detail-label">Telat</span>
                        <span class="detail-value" id="inv-late-days" style="font-weight: 700;"></span>
                    </div>
                </div>
                
                <div class="invoice-detail-row double-col" id="inv-row-extra-details">
                    <div class="invoice-detail-sub-col" id="inv-col-actual" style="display: none;">
                        <span class="detail-label">Kembali</span>
                        <span class="detail-value" id="inv-actual-date" style="font-weight: 700; color: #059669;"></span>
                    </div>
                    <div class="invoice-detail-sub-col" id="inv-col-option" style="display: none; border-left: 1px solid #e2e8f0; padding-left: 0.75rem;">
                        <span class="detail-label">Opsi</span>
                        <span class="detail-value" id="inv-compensation-option" style="font-weight: 700; color: #b45309;"></span>
                    </div>
                </div>
                
                <div class="invoice-detail-row total">
                    <span class="detail-label" style="font-size: 0.85rem; font-weight: 800; color: var(--primary-color);">Total Denda</span>
                    <span class="detail-value" style="font-size: 1.05rem; font-weight: 800; color: var(--primary-color);"><span id="inv-total-fine"></span></span>
                </div>
                
                <div id="inv-row-payment-details" style="display: none; border-top: 1px dashed #cbd5e1; padding-top: 0.5rem; margin-top: 0.5rem; text-align: left;">
                    <span style="font-size: 0.68rem; color: #64748b; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 0.15rem;"><i class="fa-solid fa-credit-card"></i> Transfer Rekening Sekolah:</span>
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 0.4rem 0.5rem; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; font-size: 0.75rem; flex-wrap: wrap;">
                        <strong style="color: #1e3a8a; font-family: monospace;">BJB: 0123-4567-89-100</strong>
                        <span style="color: #1e3a8a; font-weight: 700; font-size: 0.7rem;">a.n. SDN Cimuning 3</span>
                    </div>
                </div>
            </div>

            <div class="invoice-footer">
                <p style="margin: 0;">Harap jaga buku tetap rapi. Terima kasih.</p>
            </div>
        </div>

        <div class="btn-print-action" style="display: flex; justify-content: center; gap: 0.5rem; margin-top: 1rem; border-top: 1px solid #f1f5f9; padding-top: 0.75rem;">
            <button class="btn btn-outline" id="cancelInvoiceBtn" style="padding: 0.35rem 0.85rem; font-size: 0.8rem; border-radius: 6px;">Tutup</button>
            <button class="btn btn-primary" onclick="window.print()" style="padding: 0.35rem 0.85rem; font-size: 0.8rem; border-radius: 6px; display: flex; align-items: center; gap: 0.35rem;"><i class="fa-solid fa-print"></i> Cetak</button>
        </div>
    </div>
</div>

<!-- Custom Cancel Confirmation Modal -->
<div id="customCancelModal" class="custom-modal-overlay" style="display: none;">
    <div class="custom-modal-card">
        <div style="width: 60px; height: 60px; border-radius: 50%; background-color: #fee2e2; color: #ef4444; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; font-size: 1.75rem;">
            <i class="fa-solid fa-circle-exclamation"></i>
        </div>
        <h3 class="custom-modal-title">Batalkan Peminjaman</h3>
        <p class="custom-modal-message">Apakah Anda yakin ingin membatalkan permohonan peminjaman buku ini?</p>
        <div class="custom-modal-buttons">
            <button class="btn btn-outline" id="cancel-modal-close-btn">Batal</button>
            <button class="btn btn-primary" id="cancel-modal-confirm-btn" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);">Ya, Batalkan</button>
        </div>
    </div>
</div>

<!-- Custom Report Lost & Payment Modal -->
<div id="reportLostModal" class="custom-modal-overlay" style="display: none; align-items: center; justify-content: center; z-index: 1050;">
    <div class="custom-modal-card" style="max-width: 550px; text-align: center;">
        <span class="custom-modal-close" onclick="closeReportLostModal()">&times;</span>
        <div style="width: 60px; height: 60px; border-radius: 50%; background-color: #fee2e2; color: #ef4444; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; font-size: 1.75rem;">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 class="custom-modal-title" style="color: #ef4444;">Laporkan Hilang/Rusak</h3>
        <div style="text-align: left; margin: 1rem 0;">
            <p style="font-size: 0.88rem; color: #475569; margin-bottom: 1rem; line-height: 1.5;">
                Anda akan melaporkan bahwa buku berikut hilang atau rusak. Berdasarkan peraturan perpustakaan, Anda berkewajiban membayar biaya ganti rugi sebesar harga buku.
            </p>
            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1rem; margin-bottom: 1.25rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 0.85rem;">
                    <span style="color: #64748b; font-weight: 600;">Judul Buku:</span>
                    <span id="modal-book-title" style="font-weight: 750; color: #0f172a; max-width: 70%; text-align: right;"></span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem;">
                    <span style="color: #64748b; font-weight: 600;">Biaya Ganti Rugi:</span>
                    <span id="modal-book-price" style="font-weight: 800; color: #ef4444;"></span>
                </div>
            </div>
            
            <h4 style="font-size: 0.82rem; font-weight: 800; color: #1e3a8a; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.75rem;">Metode Pembayaran Transfer</h4>
            <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1.25rem;">
                <div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 0.75rem 1rem; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong style="color: #0f172a; font-size: 0.85rem; display: block;">Bank Mandiri VA</strong>
                        <span style="font-size: 0.8rem; color: #64748b; font-family: monospace;">88308179131887</span>
                    </div>
                    <button class="btn" onclick="copyVirtualAccount('88308179131887', this)" style="padding: 0.35rem 0.75rem; font-size: 0.75rem; font-weight: 700; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff;">Salin</button>
                </div>
                <div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 0.75rem 1rem; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong style="color: #0f172a; font-size: 0.85rem; display: block;">Bank BNI VA</strong>
                        <span style="font-size: 0.8rem; color: #64748b; font-family: monospace;">98808179131887</span>
                    </div>
                    <button class="btn" onclick="copyVirtualAccount('98808179131887', this)" style="padding: 0.35rem 0.75rem; font-size: 0.75rem; font-weight: 700; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff;">Salin</button>
                </div>
            </div>
            <p style="font-size: 0.78rem; color: #d97706; font-weight: 600; line-height: 1.4; margin: 0;"><i class="fa-solid fa-circle-info"></i> Setelah melaporkan, silakan unggah bukti transfer pembayaran denda pada tab <strong>"Hilang/Rusak"</strong> agar segera diverifikasi oleh petugas.</p>
        </div>
        <form id="report-lost-form" method="POST" action="">
            <?= csrf_field() ?>
            <div class="custom-modal-buttons">
                <button type="button" class="btn btn-outline" onclick="closeReportLostModal()">Batal</button>
                <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);">Ya, Laporkan Hilang</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('page_js') ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('invoiceModal');
        const closeBtn = document.getElementById('closeInvoiceBtn');
        const cancelBtn = document.getElementById('cancelInvoiceBtn');

        // Fields
        const invTransId = document.getElementById('inv-trans-id');
        const invBookTitle = document.getElementById('inv-book-title');
        const invBookAuthor = document.getElementById('inv-book-author');
        const invBookCode = document.getElementById('inv-book-code');
        const invBorrowDate = document.getElementById('inv-borrow-date');
        const invReturnDate = document.getElementById('inv-return-date');
        const invBookPrice = document.getElementById('inv-book-price');
        const invStatus = document.getElementById('inv-status');
        const invActualDate = document.getElementById('inv-actual-date');
        const invLateDays = document.getElementById('inv-late-days');
        const invCompensationOption = document.getElementById('inv-compensation-option');
        const invTotalFine = document.getElementById('inv-total-fine');

        const colActual = document.getElementById('inv-col-actual');
        const colOption = document.getElementById('inv-col-option');
        const rowExtra = document.getElementById('inv-row-extra-details');

        document.querySelectorAll('.show-invoice-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.getAttribute('data-id');
                const title = btn.getAttribute('data-title');
                const author = btn.getAttribute('data-author');
                const code = btn.getAttribute('data-code');
                const price = parseInt(btn.getAttribute('data-price')) || 0;
                const borrow = btn.getAttribute('data-borrow');
                const ret = btn.getAttribute('data-return');
                const act = btn.getAttribute('data-actual');
                const status = btn.getAttribute('data-status');
                const late = parseInt(btn.getAttribute('data-late')) || 0;
                const option = btn.getAttribute('data-option');
                const fine = parseInt(btn.getAttribute('data-fine')) || 0;

                invTransId.textContent = id;
                invBookTitle.textContent = title;
                invBookAuthor.textContent = author;
                invBookCode.textContent = code;
                invBorrowDate.textContent = borrow;
                invReturnDate.textContent = ret;
                invBookPrice.textContent = price.toLocaleString('id-ID');
                
                // Status translate
                let statusText = 'Dipinjam';
                if (status === 'Pending') statusText = 'Menunggu Persetujuan';
                else if (status === 'Returned') statusText = 'Sudah Dikembalikan';
                else if (status === 'Lost') statusText = 'Buku Hilang';
                invStatus.textContent = statusText;

                let showExtraRow = false;

                // Actual return date
                if (status === 'Returned' && act !== '-') {
                    colActual.style.display = 'flex';
                    invActualDate.textContent = act;
                    showExtraRow = true;
                } else {
                    colActual.style.display = 'none';
                }

                // Late display
                invLateDays.textContent = late > 0 ? late + ' Hari' : 'Tidak';

                // Option compensation display
                colOption.style.display = 'none';

                rowExtra.style.display = showExtraRow ? 'grid' : 'none';

                // Total fine
                invTotalFine.textContent = 'Rp ' + fine.toLocaleString('id-ID');

                // Show/hide BJB payment instructions in invoice
                const paymentDetailsRow = document.getElementById('inv-row-payment-details');
                if (fine > 0 || status === 'Lost') {
                    paymentDetailsRow.style.display = 'block';
                } else {
                    paymentDetailsRow.style.display = 'none';
                }

                modal.style.display = 'flex';
            });
        });

        // Premium custom file upload zone interactivity
        document.querySelectorAll('.real-file-input').forEach(input => {
            input.addEventListener('change', (e) => {
                const loanId = input.id.split('_').pop();
                const fileDisplay = document.getElementById('file_name_' + loanId);
                const uploadZone = document.getElementById('upload_zone_' + loanId);
                if (input.files && input.files.length > 0) {
                    fileDisplay.textContent = input.files[0].name;
                    fileDisplay.classList.add('file-selected');
                    uploadZone.classList.add('zone-selected');
                } else {
                    fileDisplay.textContent = 'Belum ada file yang dipilih';
                    fileDisplay.classList.remove('file-selected');
                    uploadZone.classList.remove('zone-selected');
                }
            });
        });

        document.querySelectorAll('.custom-file-upload-zone').forEach(zone => {
            zone.addEventListener('click', () => {
                const loanId = zone.id.split('_').pop();
                const inputId = 'proof_image_' + loanId;
                document.getElementById(inputId).click();
            });
        });

        const closeModal = () => {
            modal.style.display = 'none';
        };

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
        window.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });

        // Custom Cancel Modal Handling
        const cancelModal = document.getElementById('customCancelModal');
        const cancelCloseBtn = document.getElementById('cancel-modal-close-btn');
        const cancelConfirmBtn = document.getElementById('cancel-modal-confirm-btn');
        let formToSubmit = null;

        if (cancelModal) {
            document.addEventListener('submit', (e) => {
                const form = e.target.closest('form[action*="/perpustakaan/peminjaman/batalkan/"]');
                if (form) {
                    e.preventDefault();
                    formToSubmit = form;
                    cancelModal.style.display = 'flex';
                }
            });

            const hideCancelModal = () => {
                cancelModal.style.display = 'none';
                formToSubmit = null;
            };

            if (cancelCloseBtn) cancelCloseBtn.addEventListener('click', hideCancelModal);
            cancelModal.addEventListener('click', (e) => {
                if (e.target === cancelModal) hideCancelModal();
            });

            if (cancelConfirmBtn) {
                cancelConfirmBtn.addEventListener('click', () => {
                    if (formToSubmit) {
                        formToSubmit.submit();
                    }
                });
            }
        }



        // ==========================================
        // CATEGORY TABS & CLIENT-SIDE PAGINATION LOGIC
        // ==========================================
        const tabButtons = document.querySelectorAll('.loan-tab-btn');
        const loanRows = document.querySelectorAll('.loan-list .loan-item-row');
        const emptyActive = document.getElementById('empty-state-active');
        const paginationContainer = document.getElementById('loans-pagination');
        const blacklistWarning = document.querySelector('.premium-blacklist-card');
        const paymentCard = document.querySelector('.premium-payment-widget');

        if (tabButtons.length > 0) {
            let currentTab = 'borrowed';
            let currentPage = 1;
            const itemsPerPage = 10;

            // Calculate item counts for badges
            let counts = {
                borrowed: 0,
                late: 0,
                lost: 0,
                pending: 0,
                returned: 0
            };

            loanRows.forEach(row => {
                const status = row.getAttribute('data-status');
                if (counts[status] !== undefined) {
                    counts[status]++;
                }
            });

            if (document.getElementById('badge-borrowed')) document.getElementById('badge-borrowed').textContent = counts.borrowed;
            if (document.getElementById('badge-late')) document.getElementById('badge-late').textContent = counts.late;
            if (document.getElementById('badge-lost')) document.getElementById('badge-lost').textContent = counts.lost;
            if (document.getElementById('badge-pending')) document.getElementById('badge-pending').textContent = counts.pending;
            if (document.getElementById('badge-returned')) document.getElementById('badge-returned').textContent = counts.returned;

            // Determine initially active tab: first tab in order that has items, default to borrowed
            const tabsOrder = ['borrowed', 'late', 'lost', 'pending', 'returned'];
            for (let t of tabsOrder) {
                if (counts[t] > 0) {
                    currentTab = t;
                    break;
                }
            }

            // Set tab buttons active visually
            tabButtons.forEach(btn => {
                btn.classList.remove('active');
                if (btn.getAttribute('data-tab') === currentTab) {
                    btn.classList.add('active');
                }
            });

            const renderList = () => {
                // Show/Hide warning and payment cards
                if (currentTab === 'late' || currentTab === 'lost') {
                    if (blacklistWarning) blacklistWarning.style.display = 'flex';
                    if (paymentCard) paymentCard.style.display = 'grid';
                } else {
                    if (blacklistWarning) blacklistWarning.style.display = 'none';
                    if (paymentCard) paymentCard.style.display = 'none';
                }

                // Filter list elements
                const filtered = Array.from(loanRows).filter(row => {
                    return row.getAttribute('data-status') === currentTab;
                });

                // Toggle empty state container
                if (filtered.length === 0) {
                    const loanListContainer = document.querySelector('.loan-list');
                    if (loanListContainer) loanListContainer.style.display = 'none';
                    
                    if (emptyActive) {
                        emptyActive.style.display = 'block';
                        const emptyTitle = emptyActive.querySelector('h3');
                        const emptyDesc = emptyActive.querySelector('p');
                        
                        if (currentTab === 'borrowed') {
                            emptyTitle.textContent = 'Tidak Ada Peminjaman Aktif';
                            emptyDesc.textContent = 'Anda belum memiliki peminjaman buku yang sedang berjalan saat ini.';
                        } else if (currentTab === 'late') {
                            emptyTitle.textContent = 'Tidak Ada Buku Terlambat';
                            emptyDesc.textContent = 'Bagus sekali! Semua buku yang Anda pinjam masih dalam batas waktu yang aman.';
                        } else if (currentTab === 'lost') {
                            emptyTitle.textContent = 'Tidak Ada Kasus Buku Hilang';
                            emptyDesc.textContent = 'Semua peminjaman Anda aman. Tidak ada buku yang berstatus rusak atau hilang.';
                        } else if (currentTab === 'pending') {
                            emptyTitle.textContent = 'Tidak Ada Permohonan Menunggu';
                            emptyDesc.textContent = 'Tidak ada pengajuan peminjaman baru yang sedang menunggu persetujuan.';
                        } else {
                            emptyTitle.textContent = 'Belum Ada Riwayat Selesai';
                            emptyDesc.textContent = 'Riwayat pengembalian buku yang telah selesai akan muncul di sini.';
                        }
                    }
                    if (paginationContainer) paginationContainer.innerHTML = '';
                    return;
                }

                const loanListContainer = document.querySelector('.loan-list');
                if (loanListContainer) loanListContainer.style.display = 'grid';
                if (emptyActive) emptyActive.style.display = 'none';

                // Calculate pagination
                const totalPages = Math.ceil(filtered.length / itemsPerPage);
                if (currentPage > totalPages) currentPage = totalPages;
                if (currentPage < 1) currentPage = 1;

                const startIdx = (currentPage - 1) * itemsPerPage;
                const endIdx = currentPage * itemsPerPage;

                filtered.forEach((row, index) => {
                    if (index >= startIdx && index < endIdx) {
                        row.style.display = 'flex';
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Hide rows belonging to other status
                loanRows.forEach(row => {
                    if (row.getAttribute('data-status') !== currentTab) {
                        row.style.display = 'none';
                    }
                });

                renderPaginationControls(totalPages);
            };

            const renderPaginationControls = (totalPages) => {
                if (!paginationContainer) return;
                if (totalPages <= 1) {
                    paginationContainer.innerHTML = '';
                    return;
                }

                let html = '';
                html += `<button class="pagination-btn ${currentPage === 1 ? 'disabled' : ''}" data-page="${currentPage - 1}" aria-label="Previous Page"><i class="fa-solid fa-chevron-left"></i></button>`;

                for (let i = 1; i <= totalPages; i++) {
                    if (i === 1 || i === totalPages || (i >= currentPage - 1 && i <= currentPage + 1)) {
                        html += `<button class="pagination-btn ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</button>`;
                    } else if (i === currentPage - 2 || i === currentPage + 2) {
                        html += `<span class="pagination-ellipsis">...</span>`;
                    }
                }

                html += `<button class="pagination-btn ${currentPage === totalPages ? 'disabled' : ''}" data-page="${currentPage + 1}" aria-label="Next Page"><i class="fa-solid fa-chevron-right"></i></button>`;

                paginationContainer.innerHTML = html;

                paginationContainer.querySelectorAll('.pagination-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const targetPage = parseInt(btn.getAttribute('data-page'));
                        if (targetPage && targetPage !== currentPage && targetPage >= 1 && targetPage <= totalPages) {
                            currentPage = targetPage;
                            renderList();
                            
                            const tabsElem = document.getElementById('katalog-loans');
                            if (tabsElem) {
                                tabsElem.scrollIntoView({ behavior: 'smooth' });
                            }
                        }
                    });
                });
            };

            // Tab click events
            tabButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    const tab = btn.getAttribute('data-tab');
                    if (tab !== currentTab) {
                        tabButtons.forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        currentTab = tab;
                        currentPage = 1;
                        renderList();
                    }
                });
            });

            // Initial render
            renderList();
        }
    });

    function copyVirtualAccount(number, button) {
        navigator.clipboard.writeText(number).then(() => {
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fa-solid fa-check"></i> Tersalin';
            button.style.backgroundColor = '#10b981';
            button.style.borderColor = '#10b981';
            button.style.color = '#ffffff';
            setTimeout(() => {
                button.innerHTML = originalText;
                button.style.backgroundColor = '';
                button.style.borderColor = '';
                button.style.color = '';
            }, 2000);
        }).catch(err => {
            console.error('Gagal menyalin text: ', err);
        });
    }

    function openReportLostModal(id, title, price) {
        try {
            console.log("openReportLostModal called", {id, title, price});
            const titleEl = document.getElementById('modal-book-title');
            if (titleEl) {
                titleEl.textContent = title;
            } else {
                console.error("modal-book-title not found!");
            }
            
            const formattedPrice = 'Rp ' + parseInt(price).toLocaleString('id-ID');
            const priceEl = document.getElementById('modal-book-price');
            if (priceEl) {
                priceEl.textContent = formattedPrice;
            } else {
                console.error("modal-book-price not found!");
            }
            
            const form = document.getElementById('report-lost-form');
            if (form) {
                form.action = SITE_BASE_URL + '/perpustakaan/peminjaman/laporkan-hilang/' + id;
                console.log("Form action set to:", form.action);
            } else {
                console.error("report-lost-form not found!");
            }
            
            const modal = document.getElementById('reportLostModal');
            if (modal) {
                modal.style.setProperty('display', 'flex', 'important');
                console.log("Modal display set to flex !important");
            } else {
                console.error("reportLostModal element not found!");
            }
        } catch (err) {
            console.error("Error in openReportLostModal:", err);
            alert("Error: " + err.message);
        }
    }

    function closeReportLostModal() {
        try {
            const modal = document.getElementById('reportLostModal');
            if (modal) {
                modal.style.display = 'none';
            }
        } catch (err) {
            console.error(err);
        }
    }

    // Close modal when clicking outside custom modal card
    window.addEventListener('click', (e) => {
        try {
            const reportLostModal = document.getElementById('reportLostModal');
            if (reportLostModal && e.target === reportLostModal) {
                closeReportLostModal();
            }
        } catch (err) {
            console.error(err);
        }
    });

    // Delegate click listener for Laporkan Hilang buttons
    document.addEventListener('click', (e) => {
        try {
            const btn = e.target.closest('.btn-report-lost');
            if (btn) {
                console.log("btn-report-lost clicked", btn);
                const id = btn.getAttribute('data-id');
                const title = btn.getAttribute('data-title');
                const price = btn.getAttribute('data-price');
                openReportLostModal(id, title, price);
            }
        } catch (err) {
            console.error("Error in click delegation:", err);
        }
    });
</script>
<?= $this->endSection() ?>
