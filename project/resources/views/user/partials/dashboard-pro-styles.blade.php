<style>
.user-dashboard {
    --ud-bg: #f4f6f9;
    --ud-card: #ffffff;
    --ud-text: #0f172a;
    --ud-muted: #64748b;
    --ud-border: #e2e8f0;
    --ud-shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 8px 24px rgba(15, 23, 42, 0.04);
    --ud-accent: #2563eb;
}

.user-dashboard.content-area {
    background: var(--ud-bg);
    padding: 24px;
    min-height: calc(100vh - 70px);
}

.user-dashboard .ud-hero {
    background: var(--ud-card);
    border: 1px solid var(--ud-border);
    border-radius: 16px;
    box-shadow: var(--ud-shadow);
    padding: 26px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 22px;
    position: relative;
    overflow: hidden;
}

.user-dashboard .ud-hero::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, #2563eb, #0891b2);
}

.user-dashboard .ud-hero__left {
    display: flex;
    align-items: center;
    gap: 16px;
    min-width: 0;
}

.user-dashboard .ud-hero__avatar {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    object-fit: cover;
    border: 2px solid var(--ud-border);
    flex-shrink: 0;
}

.user-dashboard .ud-hero__title {
    margin: 0 0 4px;
    font-size: 1.45rem;
    font-weight: 700;
    color: var(--ud-text);
    letter-spacing: -0.02em;
}

.user-dashboard .ud-hero__sub {
    margin: 0;
    color: var(--ud-muted);
    font-size: 0.92rem;
}

.user-dashboard .ud-hero__actions {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
    flex-wrap: wrap;
}

.user-dashboard .ud-hero__date {
    background: #f8fafc;
    border: 1px solid var(--ud-border);
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 0.82rem;
    color: var(--ud-muted);
    white-space: nowrap;
}

.user-dashboard .ud-hero__date strong {
    display: block;
    color: var(--ud-text);
    font-size: 0.9rem;
    margin-bottom: 2px;
}

.user-dashboard .ud-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
}

.user-dashboard .ud-btn--primary {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: #fff;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
}

.user-dashboard .ud-btn--primary:hover {
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.3);
}

.user-dashboard .ud-summary {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}

.user-dashboard .ud-summary__item {
    background: var(--ud-card);
    border: 1px solid var(--ud-border);
    border-radius: 12px;
    box-shadow: var(--ud-shadow);
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
}

.user-dashboard .ud-summary__icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

.user-dashboard .ud-summary__label {
    font-size: 0.78rem;
    font-weight: 600;
    color: var(--ud-muted);
    margin-bottom: 2px;
}

.user-dashboard .ud-summary__value {
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--ud-text);
    line-height: 1;
}

.user-dashboard .ud-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}

.user-dashboard .ud-section-head h4 {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--ud-text);
}

.user-dashboard .ud-section-head span {
    font-size: 0.84rem;
    color: var(--ud-muted);
}

.user-dashboard .ud-stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.user-dashboard .ud-stat {
    background: var(--ud-card);
    border: 1px solid var(--ud-border);
    border-radius: 14px;
    box-shadow: var(--ud-shadow);
    padding: 20px 20px 18px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    transition: transform 0.2s, box-shadow 0.2s;
}

.user-dashboard .ud-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
}

.user-dashboard .ud-stat__label {
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--ud-muted);
    margin-bottom: 8px;
}

.user-dashboard .ud-stat__value {
    font-size: 1.85rem;
    font-weight: 700;
    line-height: 1;
    color: var(--ud-text);
    margin-bottom: 12px;
}

.user-dashboard .ud-stat__link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.84rem;
    font-weight: 600;
    color: var(--ud-accent);
    text-decoration: none;
}

.user-dashboard .ud-stat__link:hover {
    color: #1d4ed8;
    text-decoration: none;
}

.user-dashboard .ud-stat__icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.user-dashboard .ud-stat--blue .ud-stat__icon { background: #eff6ff; color: #2563eb; }
.user-dashboard .ud-stat--orange .ud-stat__icon { background: #fff7ed; color: #ea580c; }
.user-dashboard .ud-stat--green .ud-stat__icon { background: #ecfdf5; color: #059669; }
.user-dashboard .ud-stat--purple .ud-stat__icon { background: #f5f3ff; color: #7c3aed; }
.user-dashboard .ud-stat--teal .ud-stat__icon { background: #ecfeff; color: #0891b2; }
.user-dashboard .ud-stat--indigo .ud-stat__icon { background: #eef2ff; color: #4f46e5; }
.user-dashboard .ud-stat--amber .ud-stat__icon { background: #fffbeb; color: #d97706; }
.user-dashboard .ud-stat--rose .ud-stat__icon { background: #fff1f2; color: #e11d48; }
.user-dashboard .ud-stat--slate .ud-stat__icon { background: #f1f5f9; color: #475569; }

.user-dashboard .ud-summary__icon--blue { background: #eff6ff; color: #2563eb; }
.user-dashboard .ud-summary__icon--amber { background: #fffbeb; color: #d97706; }
.user-dashboard .ud-summary__icon--slate { background: #f1f5f9; color: #475569; }
.user-dashboard .ud-summary__icon--teal { background: #ecfeff; color: #0891b2; }

.user-dashboard .ud-quick {
    background: var(--ud-card);
    border: 1px solid var(--ud-border);
    border-radius: 14px;
    box-shadow: var(--ud-shadow);
    padding: 20px 22px;
}

.user-dashboard .ud-quick__grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 12px;
}

.user-dashboard .ud-quick__link {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 16px 12px;
    border: 1px solid var(--ud-border);
    border-radius: 12px;
    background: #fafbfc;
    color: var(--ud-text);
    text-decoration: none;
    font-size: 0.84rem;
    font-weight: 600;
    text-align: center;
    transition: all 0.2s;
}

.user-dashboard .ud-quick__link i {
    font-size: 1.2rem;
    color: var(--ud-accent);
}

.user-dashboard .ud-quick__link:hover {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #1d4ed8;
    text-decoration: none;
    transform: translateY(-1px);
}

@media (max-width: 992px) {
    .user-dashboard .ud-summary {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .user-dashboard.content-area {
        padding: 16px;
    }

    .user-dashboard .ud-hero {
        flex-direction: column;
        align-items: flex-start;
        padding: 20px;
    }

    .user-dashboard .ud-hero__actions {
        width: 100%;
    }

    .user-dashboard .ud-btn {
        flex: 1;
        justify-content: center;
    }

    .user-dashboard .ud-summary {
        grid-template-columns: 1fr;
    }
}

.adm-pro.pf-page .addProductSubmit-btn,
.adm-pro.pf-page .submit-btn1.addPost,
.adm-pro.pf-page .submit-btn1.saveAsDraft {
    border-radius: 10px;
    font-weight: 600;
    padding: 10px 22px;
    border: none;
}

.adm-pro.pf-page .pf-submit-btn {
    min-width: 140px;
}

.adm-pro.pf-page .product-description.pf-card + .product-description.pf-card,
.adm-pro.pf-page .row.mt-4 .product-description.pf-card {
    margin-top: 16px;
}
</style>
