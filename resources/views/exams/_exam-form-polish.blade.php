<style>
:root {
    --primary: #25634e;
    --primary-light: #edf6f1;
    --primary-dark: #194b3a;
    --border-focus: #36795f;
    --border-focus-glow: rgba(37, 99, 78, 0.12);
}

.lc-page {
    width: min(100%, 1280px);
    max-width: 1280px;
    padding: 28px clamp(14px, 3vw, 36px);
}

.lc-card {
    border: 1px solid #e0e8e3;
    border-radius: 20px;
    box-shadow: 0 16px 42px rgba(23, 58, 42, 0.08);
}

.lc-header {
    background: linear-gradient(120deg, #173b2e 0%, #25634e 62%, #34795e 100%);
    padding: 30px clamp(20px, 4vw, 42px);
}

.lc-page > .lc-header {
    border-radius: 16px;
}

.lc-header::before {
    opacity: 0.45;
}

.lc-header-text h1,
.lc-title {
    color: #fff;
    font-size: clamp(25px, 3vw, 34px);
    font-weight: 700;
    letter-spacing: -0.025em;
}

.lc-header-text p,
.lc-subtitle {
    color: rgba(255, 255, 255, 0.82);
}

.lc-body,
.lc-card-body {
    padding: clamp(20px, 3.2vw, 38px);
}

.lc-section,
.lc-token-section,
.lc-public-section {
    margin-bottom: 22px;
    padding: clamp(18px, 2.5vw, 26px);
    border: 1px solid #e5ece7;
    border-radius: 15px;
    background: #fff;
}

.lc-section:last-child {
    margin-bottom: 0;
}

.lc-section-title,
.lc-card-title {
    margin-bottom: 20px;
    color: #20372b;
    font-size: 17px;
    font-weight: 750;
}

.lc-section-title i {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #edf6f1;
    color: var(--primary);
}

.lc-grid,
.lc-form-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.lc-field,
.lc-form-group {
    min-width: 0;
}

.lc-label {
    margin-bottom: 7px;
    color: #35483c;
    font-size: 13px;
    font-weight: 700;
}

.lc-input,
.lc-select,
.lc-textarea {
    min-height: 46px;
    border: 1px solid #dbe5de;
    border-radius: 10px;
    background: #fbfcfb;
    color: #20372b;
    font-size: 14px;
    transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
}

.lc-input:focus,
.lc-select:focus,
.lc-textarea:focus {
    border-color: var(--border-focus);
    background: #fff;
    box-shadow: 0 0 0 3px var(--border-focus-glow);
}

.lc-textarea {
    min-height: 110px;
    padding: 13px 15px 13px 40px;
}

.lc-form-group .lc-textarea {
    padding-left: 14px;
}

.lc-input-icon {
    color: #789184;
}

.lc-hint,
.lc-help,
.lc-token-description,
.lc-public-description {
    color: #718078;
    font-size: 12px;
    line-height: 1.55;
}

.lc-hint,
.lc-help {
    margin-top: 6px;
}

.lc-error {
    margin-top: 6px;
    color: #b42332;
    font-size: 12px;
}

.select2-container {
    width: 100% !important;
}

.select2-container--default .select2-selection--single,
.select2-container--default .select2-selection--multiple {
    min-height: 46px !important;
    border: 1px solid #dbe5de !important;
    border-radius: 10px !important;
    background: #fbfcfb !important;
    color: #20372b !important;
    font-size: 14px !important;
}

.select2-container--default .select2-selection--single {
    display: flex;
    align-items: center;
    padding: 0 12px !important;
}

.select2-container--default .select2-selection--multiple {
    display: flex;
    align-items: center;
    padding: 5px 9px !important;
    cursor: text;
}

.lc-input-wrap .select2-container--default .select2-selection--single {
    padding-left: 40px !important;
}

.lc-input-wrap .select2-container--default .select2-selection--multiple {
    padding-left: 40px !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__rendered {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    padding: 0;
    white-space: normal;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    margin: 2px 0;
    padding: 4px 8px;
    border: 1px solid #cfe2d7;
    border-radius: 7px;
    background: #edf6f1;
    color: #24543f;
    font-size: 12px;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    margin-right: 5px;
    color: #24543f;
}

.select2-container--default.select2-container--focus .select2-selection--single,
.select2-container--default.select2-container--focus .select2-selection--multiple {
    border-color: var(--border-focus) !important;
    box-shadow: 0 0 0 3px var(--border-focus-glow) !important;
}

.select2-dropdown {
    border-color: #dbe5de !important;
    border-radius: 10px !important;
    box-shadow: 0 12px 28px rgba(23, 58, 42, 0.14);
    overflow: hidden;
}

.select2-results__option {
    padding: 9px 12px !important;
    font-size: 13px;
}

.lc-actions,
.lc-btn-group {
    position: sticky;
    bottom: 12px;
    z-index: 5;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 24px;
    padding: 12px;
    border: 1px solid #e1e9e3;
    border-radius: 13px;
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 8px 24px rgba(23, 58, 42, 0.1);
    backdrop-filter: blur(8px);
}

.lc-btn {
    min-height: 44px;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    font-weight: 700;
}

.lc-btn-primary {
    background: var(--primary);
    color: #fff;
}

.lc-btn-primary:hover:not(:disabled) {
    background: var(--primary-dark);
    color: #fff;
}

.lc-btn-secondary {
    border: 1px solid #dbe5de;
    background: #fff;
    color: #47574d;
}

.lc-token-section {
    background: #f7faf8;
}

.lc-public-section {
    background: #f4f9ff;
    border-color: #d7e7f2;
}

.lc-alert {
    border-radius: 11px;
}

@media (max-width: 768px) {
    .lc-page {
        padding: 14px 10px;
    }

    .lc-header {
        padding: 24px 20px;
    }

    .lc-body,
    .lc-card-body {
        padding: 16px;
    }

    .lc-section,
    .lc-token-section,
    .lc-public-section {
        padding: 16px;
    }

    .lc-grid,
    .lc-form-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
    }

    .lc-actions,
    .lc-btn-group {
        position: static;
        flex-direction: column-reverse;
    }

    .lc-actions .lc-btn,
    .lc-btn-group .lc-btn {
        width: 100%;
    }
}
</style>
