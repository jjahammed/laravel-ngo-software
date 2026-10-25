<style>
.error-404-page {
    --e404-navy: #012e48;
    --e404-red: #bd0202;
    --e404-muted: #64748b;
    min-height: calc(100vh - 320px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 48px 16px 64px;
    background:
        radial-gradient(circle at 15% 20%, rgba(1, 46, 72, 0.06) 0%, transparent 42%),
        radial-gradient(circle at 85% 80%, rgba(189, 2, 2, 0.05) 0%, transparent 40%),
        #f4f7fa;
}
.error-404-page__inner {
    max-width: 560px;
    width: 100%;
    text-align: center;
}
.error-404-page__code {
    font-size: clamp(72px, 16vw, 120px);
    font-weight: 900;
    line-height: 1;
    letter-spacing: -0.04em;
    margin: 0 0 8px;
    background: linear-gradient(135deg, var(--e404-navy) 0%, var(--e404-red) 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.error-404-page__title {
    margin: 0 0 12px;
    font-size: clamp(22px, 4vw, 28px);
    font-weight: 800;
    color: var(--e404-navy);
}
.error-404-page__text {
    margin: 0 auto 28px;
    max-width: 420px;
    font-size: 15px;
    line-height: 1.7;
    color: var(--e404-muted);
}
.error-404-page__actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
}
.error-404-page__btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 700;
    text-decoration: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.error-404-page__btn--primary {
    background: linear-gradient(135deg, var(--e404-navy) 0%, #024a72 100%);
    color: #fff;
    box-shadow: 0 8px 22px rgba(1, 46, 72, 0.22);
}
.error-404-page__btn--primary:hover {
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 12px 28px rgba(1, 46, 72, 0.28);
}
.error-404-page__btn--ghost {
    background: #fff;
    color: var(--e404-navy);
    border: 1px solid #cbd5e1;
}
.error-404-page__btn--ghost:hover {
    color: var(--e404-red);
    border-color: #fecaca;
    background: #fff5f5;
}
.error-404-page__icon {
    width: 72px;
    height: 72px;
    margin: 0 auto 20px;
    border-radius: 50%;
    background: #fff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
    color: var(--e404-red);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
}
</style>
