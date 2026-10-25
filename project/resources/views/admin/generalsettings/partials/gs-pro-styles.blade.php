<style>
.gs-pro {
    --c-bg: #f4f6f9;
    --c-card: #ffffff;
    --c-text: #0f172a;
    --c-muted: #64748b;
    --c-border: #e2e8f0;
    --c-shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 8px 24px rgba(15, 23, 42, 0.04);
    --c-primary: #2563eb;
}

.gs-pro .content-area {
    background: var(--c-bg);
    padding: 22px;
    min-height: calc(100vh - 70px);
}

.gs-pro .gs-hero {
    background: var(--c-card);
    border: 1px solid var(--c-border);
    border-radius: 16px;
    box-shadow: var(--c-shadow);
    padding: 24px 28px;
    margin-bottom: 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    position: relative;
    overflow: hidden;
}

.gs-pro .gs-hero::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, #2563eb, #0d9488);
}

.gs-pro .gs-hero--red::before { background: linear-gradient(180deg, #dc2626, #ea580c); }
.gs-pro .gs-hero--amber::before { background: linear-gradient(180deg, #d97706, #ea580c); }

.gs-pro .gs-hero__left {
    display: flex;
    align-items: center;
    gap: 16px;
}

.gs-pro .gs-hero__icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, #dbeafe, #ccfbf1);
    color: #1d4ed8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
}

.gs-pro .gs-hero--red .gs-hero__icon { background: linear-gradient(135deg, #fee2e2, #ffedd5); color: #dc2626; }
.gs-pro .gs-hero--amber .gs-hero__icon { background: linear-gradient(135deg, #fef3c7, #ffedd5); color: #b45309; }

.gs-pro .gs-hero__text h1 {
    margin: 0 0 6px;
    font-size: 1.45rem;
    font-weight: 700;
    color: var(--c-text);
}

.gs-pro .gs-hero__text p {
    margin: 0;
    color: var(--c-muted);
    font-size: 0.9rem;
    max-width: 620px;
}

.gs-pro .gs-hero__stats {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.gs-pro .gs-stat {
    background: #f8fafc;
    border: 1px solid var(--c-border);
    border-radius: 10px;
    padding: 10px 14px;
    min-width: 110px;
}

.gs-pro .gs-stat span {
    display: block;
    font-size: 0.72rem;
    font-weight: 600;
    color: var(--c-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.gs-pro .gs-stat strong {
    display: block;
    margin-top: 2px;
    font-size: 0.92rem;
    color: var(--c-text);
}

.gs-pro .gs-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.gs-pro .gs-wrap { max-width: 900px; margin: 0 auto; }

.gs-pro .gs-card {
    background: var(--c-card);
    border: 1px solid var(--c-border);
    border-radius: 14px;
    box-shadow: var(--c-shadow);
    overflow: hidden;
}

.gs-pro .gs-card--full { grid-column: 1 / -1; }

.gs-pro .gs-card__head {
    padding: 18px 20px 14px;
    border-bottom: 1px solid #f1f5f9;
}

.gs-pro .gs-card__title-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
}

.gs-pro .gs-card__icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

.gs-pro .gs-card__icon--blue { background: #dbeafe; color: #1d4ed8; }
.gs-pro .gs-card__icon--purple { background: #ede9fe; color: #6d28d9; }
.gs-pro .gs-card__icon--teal { background: #ccfbf1; color: #0f766e; }
.gs-pro .gs-card__icon--pink { background: #fce7f3; color: #be185d; }
.gs-pro .gs-card__icon--indigo { background: #e0e7ff; color: #4338ca; }
.gs-pro .gs-card__icon--red { background: #fee2e2; color: #dc2626; }
.gs-pro .gs-card__icon--amber { background: #fef3c7; color: #b45309; }

.gs-pro .gs-card__title {
    margin: 0 0 3px;
    font-size: 0.98rem;
    font-weight: 700;
    color: var(--c-text);
}

.gs-pro .gs-card__desc {
    margin: 0;
    font-size: 0.78rem;
    color: var(--c-muted);
    line-height: 1.45;
}

.gs-pro .gs-card__body { padding: 18px 20px 20px; }

.gs-pro .gs-field { margin-bottom: 14px; }
.gs-pro .gs-field:last-child { margin-bottom: 0; }

.gs-pro .gs-field label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--c-text);
    margin-bottom: 6px;
}

.gs-pro .gs-field input[type="text"],
.gs-pro .gs-field input[type="email"],
.gs-pro .gs-field input[type="url"],
.gs-pro .gs-field select,
.gs-pro .gs-field textarea {
    width: 100%;
    border: 1px solid var(--c-border);
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 0.88rem;
    color: var(--c-text);
    background: #fff;
}

.gs-pro .gs-field textarea {
    min-height: 100px;
    resize: vertical;
}

.gs-pro .gs-field input:focus,
.gs-pro .gs-field select:focus,
.gs-pro .gs-field textarea:focus {
    outline: none;
    border-color: var(--c-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.gs-pro .gs-field-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.gs-pro .gs-color-field .input-group {
    width: 100%;
}

.gs-pro .gs-color-field .form-control {
    border: 1px solid var(--c-border);
    border-radius: 8px 0 0 8px;
    height: 42px;
}

.gs-pro .gs-color-field .input-group-addon {
    border: 1px solid var(--c-border);
    border-left: 0;
    border-radius: 0 8px 8px 0;
    background: #fff;
}

.gs-pro .gs-toggle-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 12px 14px;
    border: 1px dashed var(--c-border);
    border-radius: 10px;
    background: #fafbfc;
    margin-bottom: 14px;
}

.gs-pro .gs-toggle-row strong {
    display: block;
    font-size: 0.84rem;
    color: var(--c-text);
}

.gs-pro .gs-toggle-row small {
    display: block;
    font-size: 0.74rem;
    color: var(--c-muted);
    margin-top: 2px;
}

.gs-pro .gs-switch {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    cursor: pointer;
    user-select: none;
}

.gs-pro .gs-switch input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.gs-pro .gs-switch__slider {
    position: relative;
    width: 42px;
    height: 24px;
    background: #cbd5e1;
    border-radius: 999px;
    transition: background 0.2s ease;
}

.gs-pro .gs-switch__slider::after {
    content: '';
    position: absolute;
    top: 3px;
    left: 3px;
    width: 18px;
    height: 18px;
    background: #fff;
    border-radius: 50%;
    transition: transform 0.2s ease;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.2);
}

.gs-pro .gs-switch input:checked + .gs-switch__slider { background: #22c55e; }
.gs-pro .gs-switch input:checked + .gs-switch__slider::after { transform: translateX(18px); }

.gs-pro .gs-switch__text {
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--c-muted);
    min-width: 24px;
}

.gs-pro .gs-switch input:checked ~ .gs-switch__text { color: #16a34a; }

.gs-pro .gs-alert {
    border: 1px solid #bfdbfe;
    background: #eff6ff;
    border-radius: 10px;
    padding: 12px 14px;
    font-size: 0.84rem;
    color: #1e40af;
    margin-top: 14px;
}

.gs-pro .gs-alert a { font-weight: 700; }

.gs-pro .gs-foot {
    margin-top: 22px;
    background: #fff;
    border: 1px solid var(--c-border);
    border-radius: 14px;
    padding: 16px 22px;
    display: flex;
    justify-content: flex-end;
    box-shadow: var(--c-shadow);
}

.gs-pro .gs-save {
    border: 0;
    border-radius: 10px;
    padding: 11px 26px;
    font-size: 0.9rem;
    font-weight: 700;
    color: #fff;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}

.gs-pro .gs-save--red {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
}

.gs-pro .gs-save--amber {
    background: linear-gradient(135deg, #d97706, #b45309);
    box-shadow: 0 4px 12px rgba(217, 119, 6, 0.25);
}

@media (max-width: 991px) {
    .gs-pro .gs-grid { grid-template-columns: 1fr; }
    .gs-pro .gs-field-row { grid-template-columns: 1fr; }
}

@media (max-width: 767px) {
    .gs-pro .gs-hero__left { flex-direction: column; align-items: flex-start; }
    .gs-pro .gs-hero { padding: 20px; }
}
</style>
