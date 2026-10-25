<style>
.pg-page,
.pg-form,
#modal1.pg-modal-pro .modal-body {
    --pg-border: #e2e8f0;
    --pg-border-soft: #f1f5f9;
    --pg-text: #0f172a;
    --pg-muted: #64748b;
    --pg-accent: #2563eb;
    --pg-accent-soft: #eff6ff;
    --pg-success: #16a34a;
    --pg-danger: #dc2626;
    --pg-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 6px 20px rgba(15, 23, 42, 0.05);
    --pg-radius: 10px;
}

.pg-page.content-area {
    background: #f4f6f9;
    padding: 22px 22px 30px;
}

.pg-page .mr-breadcrumb {
    margin-bottom: 18px;
    padding: 16px 20px;
    background: #fff;
    border: 1px solid var(--pg-border);
    border-radius: var(--pg-radius);
    box-shadow: var(--pg-shadow);
}

.pg-page .mr-breadcrumb .heading {
    margin-bottom: 6px;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--pg-text);
}

.pg-page .mr-breadcrumb .links { margin: 0; }
.pg-page .mr-breadcrumb .links li { color: var(--pg-muted); font-size: 0.88rem; }
.pg-page .mr-breadcrumb .links li a { color: var(--pg-accent); }

.pg-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 16px;
    padding: 18px 20px;
    background: #fff;
    border: 1px solid var(--pg-border);
    border-radius: var(--pg-radius);
    box-shadow: var(--pg-shadow);
}

.pg-toolbar__title {
    margin: 0 0 4px;
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--pg-text);
}

.pg-toolbar__meta {
    margin: 0;
    font-size: 0.86rem;
    color: var(--pg-muted);
}

.pg-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none !important;
    border: none;
    cursor: pointer;
}

.pg-btn--primary { background: var(--pg-accent); color: #fff !important; }
.pg-btn--primary:hover { background: #1d4ed8; color: #fff !important; }
.pg-btn--ghost { background: #fff; color: var(--pg-text) !important; border: 1px solid var(--pg-border); }
.pg-btn--ghost:hover { background: var(--pg-border-soft); }
.pg-btn--save {
    background: #16a34a !important;
    color: #fff !important;
    border: 1px solid #15803d !important;
}
.pg-btn--save:hover { background: #15803d !important; color: #fff !important; }

.pg-panel {
    background: #fff;
    border: 1px solid var(--pg-border);
    border-radius: var(--pg-radius);
    box-shadow: var(--pg-shadow);
    overflow: hidden;
}

.pg-panel__head {
    padding: 14px 18px;
    border-bottom: 1px solid var(--pg-border-soft);
    background: #fafbfc;
}

.pg-panel__title {
    margin: 0;
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--pg-text);
}

.pg-panel__body { padding: 0; }

.pg-page .dataTables_wrapper { padding: 16px 18px 18px; }
.pg-page .dataTables_length label,
.pg-page .dataTables_filter label { font-size: 0.84rem; color: var(--pg-muted); font-weight: 600; }
.pg-page .dataTables_length select,
.pg-page .dataTables_filter input {
    border: 1px solid var(--pg-border) !important;
    border-radius: 8px !important;
    padding: 6px 10px !important;
    font-size: 0.84rem !important;
    margin: 0 6px !important;
    height: auto !important;
    background: #fff !important;
}

.pg-page #geniustable.pg-list-table {
    width: 100% !important;
    border-collapse: collapse !important;
    margin-top: 8px !important;
}

.pg-page #geniustable.pg-list-table thead th {
    padding: 12px 14px !important;
    font-size: 0.76rem !important;
    font-weight: 700 !important;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--pg-muted) !important;
    background: #f8fafc !important;
    border-bottom: 1px solid var(--pg-border) !important;
}

.pg-page #geniustable.pg-list-table tbody td {
    padding: 13px 14px !important;
    font-size: 0.88rem !important;
    color: var(--pg-text) !important;
    border-bottom: 1px solid var(--pg-border-soft) !important;
    vertical-align: middle !important;
}

.pg-page #geniustable.pg-list-table tbody tr:hover td { background: #fafbfc !important; }
.pg-page #geniustable.pg-list-table thead th:last-child,
.pg-page #geniustable.pg-list-table tbody td:last-child { width: 1%; white-space: nowrap; text-align: right; }

.pg-name { font-weight: 600; color: var(--pg-text); }
.pg-badge {
    display: inline-flex;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.74rem;
    font-weight: 700;
    white-space: nowrap;
}
.pg-badge--lang { background: var(--pg-accent-soft); color: #1d4ed8; border: 1px solid #bfdbfe; }
.pg-badge--yes { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
.pg-badge--no { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
.pg-badge--place { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

.pg-actions { display: inline-flex; align-items: center; justify-content: flex-end; gap: 8px; }
.pg-page #geniustable td > .pg-actions .pg-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 7px;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none !important;
    border: 1px solid transparent;
    cursor: pointer;
    background: transparent;
}
.pg-page #geniustable td > .pg-actions .pg-action--edit { color: var(--pg-accent) !important; border-color: #bfdbfe; background: var(--pg-accent-soft); }
.pg-page #geniustable td > .pg-actions .pg-action--delete { color: var(--pg-danger) !important; border-color: #fecaca; background: #fef2f2; }

.pg-page .dataTables_info { font-size: 0.82rem; color: var(--pg-muted); padding-top: 14px !important; }
.pg-page .dataTables_paginate .paginate_button {
    border-radius: 7px !important;
    margin: 0 2px !important;
    border: 1px solid var(--pg-border) !important;
    background: #fff !important;
    color: var(--pg-text) !important;
    font-size: 0.82rem !important;
}
.pg-page .dataTables_paginate .paginate_button.current {
    background: var(--pg-accent) !important;
    border-color: var(--pg-accent) !important;
    color: #fff !important;
}

.pg-form-card {
    background: #fff;
    border: 1px solid var(--pg-border);
    border-radius: var(--pg-radius);
    box-shadow: var(--pg-shadow);
    overflow: hidden;
}

.pg-form-card__head {
    padding: 14px 20px;
    border-bottom: 1px solid var(--pg-border-soft);
    background: #fafbfc;
}

.pg-form-card__title {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--pg-text);
}

.pg-form-card__body { padding: 22px 22px 24px; }

.pg-form .pg-section {
    margin-bottom: 16px;
    padding: 16px 18px;
    background: #fafbfc;
    border: 1px solid var(--pg-border-soft);
    border-radius: 8px;
}

.pg-form .pg-section:last-of-type { margin-bottom: 0; }

.pg-form .pg-section__title {
    margin: 0 0 14px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--pg-border-soft);
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--pg-text);
}

.pg-form .pg-field { margin-bottom: 14px; }
.pg-form .pg-field:last-child { margin-bottom: 0; }

.pg-form .pg-label {
    display: block;
    margin-bottom: 7px;
    font-size: 0.84rem;
    font-weight: 600;
    color: var(--pg-text);
}

.pg-form .pg-hint { margin: 5px 0 0; font-size: 0.76rem; color: var(--pg-muted); }

.pg-form .pg-input,
.pg-form .pg-select,
.pg-form select.pg-select,
.pg-form input.pg-input,
.pg-form textarea.pg-input {
    width: 100% !important;
    height: auto !important;
    min-height: 42px;
    margin-bottom: 0 !important;
    padding: 10px 12px !important;
    border: 1px solid var(--pg-border) !important;
    border-radius: 8px !important;
    background: #fff !important;
    color: var(--pg-text) !important;
    font-size: 0.88rem !important;
    box-shadow: none !important;
}

.pg-form textarea.pg-input { min-height: 120px; resize: vertical; }

.pg-form .pg-input:focus,
.pg-form .pg-select:focus {
    border-color: #93c5fd !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
    outline: none !important;
}

.pg-form .pg-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid var(--pg-border-soft);
}

.pg-form .pg-option:last-child { border-bottom: 0; padding-bottom: 0; }
.pg-form .pg-option__label { font-size: 0.84rem; font-weight: 600; color: var(--pg-text); }
.pg-form .pg-option__choices { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
.pg-form .pg-option .custom-control-label { font-size: 0.84rem; }

.pg-form .nicEdit-panelContain { width: 100% !important; }
.pg-form .nicEdit-main { border-radius: 0 0 8px 8px !important; border: 1px solid var(--pg-border) !important; }

.pg-form-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid var(--pg-border-soft);
}

#modal1.pg-modal-pro .modal-content {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
}

#modal1.pg-modal-pro .modal-header {
    padding: 16px 22px;
    background: #fafbfc;
    border-bottom: 1px solid var(--pg-border);
}

#modal1.pg-modal-pro .modal-title { font-size: 1.05rem; font-weight: 700; color: var(--pg-text); }
#modal1.pg-modal-pro .modal-body { padding: 20px 22px 10px; background: #f4f6f9; }
#modal1.pg-modal-pro .modal-footer { padding: 14px 22px; background: #fff; border-top: 1px solid var(--pg-border); }
#modal1.pg-modal-pro .modal-footer .btn-secondary {
    background: #fff !important;
    color: #334155 !important;
    border: 1px solid var(--pg-border) !important;
    border-radius: 8px !important;
}

#modal1.pg-modal-pro .pg-form .pg-section { background: #fff; border-color: var(--pg-border); }

.pg-delete-modal .modal-content { border: none; border-radius: 12px; overflow: hidden; }
.pg-delete-icon {
    width: 56px; height: 56px; margin: 0 auto 14px; border-radius: 50%;
    background: #fef2f2; color: #dc2626;
    display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
}

@media (max-width: 767px) {
    .pg-page.content-area { padding: 16px; }
    .pg-toolbar { flex-direction: column; align-items: stretch; }
    .pg-toolbar .pg-btn { justify-content: center; }
    .pg-form .pg-option { flex-direction: column; align-items: flex-start; }
}
</style>
