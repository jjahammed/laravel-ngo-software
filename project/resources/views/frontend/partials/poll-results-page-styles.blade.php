<style>
.poll-results-page {
    --pr-accent: #012e48;
    --pr-accent-light: #024a72;
    --pr-red: #bd0202;
    --pr-red-soft: #fff1f1;
    --pr-border: #e2e8f0;
    --pr-bg: #f0f4f8;
    --pr-text: #0f172a;
    --pr-muted: #64748b;
    --pr-success: #15803d;
    --pr-success-soft: #f0fdf4;
    padding: 36px 0 64px;
    background:
        radial-gradient(circle at 10% 0%, rgba(1, 46, 72, 0.06) 0%, transparent 42%),
        radial-gradient(circle at 90% 100%, rgba(189, 2, 2, 0.04) 0%, transparent 38%),
        var(--pr-bg);
}
.poll-results-page__inner {
    max-width: 860px;
    margin: 0 auto;
}
.poll-results-page__hero {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    padding: 28px 28px 24px;
    margin-bottom: 22px;
    color: #fff;
    background: linear-gradient(135deg, var(--pr-accent) 0%, var(--pr-accent-light) 55%, #0369a1 100%);
    box-shadow: 0 16px 40px rgba(1, 46, 72, 0.22);
}
.poll-results-page__hero::before {
    content: '';
    position: absolute;
    top: -40px;
    right: -30px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
}
.poll-results-page__hero::after {
    content: '';
    position: absolute;
    bottom: -60px;
    left: 20%;
    width: 220px;
    height: 220px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.05);
}
.poll-results-page__hero-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}
.poll-results-page__hero-brand {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}
.poll-results-page__hero-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.16);
    border: 1px solid rgba(255, 255, 255, 0.22);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    flex-shrink: 0;
    backdrop-filter: blur(4px);
}
.poll-results-page__hero-title {
    margin: 0;
    font-size: clamp(22px, 3vw, 28px);
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.2;
}
.poll-results-page__hero-sub {
    margin: 6px 0 0;
    font-size: 14px;
    opacity: 0.9;
    font-weight: 500;
}
.poll-results-page__home-btn {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 10px 16px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.28);
    color: #fff !important;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none !important;
    transition: background 0.2s ease, transform 0.2s ease;
    white-space: nowrap;
}
.poll-results-page__home-btn:hover {
    background: rgba(255, 255, 255, 0.24);
    transform: translateY(-1px);
    color: #fff !important;
}
.poll-results-page__stats {
    position: relative;
    z-index: 1;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 22px;
}
.poll-results-page__stat {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.18);
    font-size: 13px;
    font-weight: 600;
}
.poll-results-page__stat strong {
    font-size: 15px;
    font-weight: 800;
}
.poll-results-card {
    background: #fff;
    border: 1px solid var(--pr-border);
    border-radius: 16px;
    padding: 0;
    margin-bottom: 18px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    overflow: hidden;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.poll-results-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 32px rgba(15, 23, 42, 0.1);
}
.poll-results-card__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 14px 20px;
    background: linear-gradient(90deg, #f8fafc 0%, #fff 100%);
    border-bottom: 1px solid var(--pr-border);
}
.poll-results-card__badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    background: var(--pr-accent);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}
.poll-results-card__leader-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 999px;
    background: var(--pr-red-soft);
    color: var(--pr-red);
    font-size: 12px;
    font-weight: 700;
    border: 1px solid #fecaca;
}
.poll-results-card__question-wrap {
    padding: 18px 20px 6px;
}
.poll-results-card__question {
    margin: 0;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.55;
    color: var(--pr-text);
}
.poll-results-card__q-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: linear-gradient(135deg, var(--pr-red) 0%, #e11d48 100%);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(189, 2, 2, 0.25);
}
.poll-results-card__body {
    padding: 8px 20px 18px;
}
.poll-results-option {
    padding: 12px 14px;
    border: 1px solid var(--pr-border);
    border-radius: 12px;
    background: #fafbfc;
    transition: border-color 0.2s ease, background 0.2s ease;
}
.poll-results-option + .poll-results-option {
    margin-top: 10px;
}
.poll-results-option--leader {
    border-color: #86efac;
    background: var(--pr-success-soft);
}
.poll-results-option__row {
    display: grid;
    grid-template-columns: auto 1fr auto;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}
.poll-results-option__rank {
    width: 26px;
    height: 26px;
    border-radius: 8px;
    background: #e2e8f0;
    color: #475569;
    font-size: 12px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.poll-results-option--leader .poll-results-option__rank {
    background: var(--pr-accent);
    color: #fff;
}
.poll-results-option__text {
    font-size: 15px;
    font-weight: 600;
    color: #334155;
    line-height: 1.4;
    min-width: 0;
}
.poll-results-option--leader .poll-results-option__text {
    color: var(--pr-accent);
    font-weight: 700;
}
.poll-results-option__stats {
    text-align: right;
    flex-shrink: 0;
}
.poll-results-option__percent {
    display: block;
    font-size: 16px;
    font-weight: 800;
    color: var(--pr-accent);
    line-height: 1.1;
}
.poll-results-option--leader .poll-results-option__percent {
    color: var(--pr-red);
}
.poll-results-option__votes {
    display: block;
    font-size: 11px;
    font-weight: 600;
    color: var(--pr-muted);
    margin-top: 2px;
}
.poll-results-option__bar {
    height: 12px;
    background: #e8edf2;
    border-radius: 999px;
    overflow: hidden;
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.04);
}
.poll-results-option__fill {
    height: 100%;
    width: 0;
    border-radius: 999px;
    background: linear-gradient(90deg, var(--pr-accent) 0%, #0284c7 100%);
    transition: width 1s cubic-bezier(0.22, 1, 0.36, 1);
}
.poll-results-option--leader .poll-results-option__fill {
    background: linear-gradient(90deg, var(--pr-red) 0%, #e11d48 100%);
}
.poll-results-card__footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 14px 20px;
    border-top: 1px solid var(--pr-border);
    background: #f8fafc;
}
.poll-results-card__meta {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    border-radius: 8px;
    background: #fff;
    border: 1px solid var(--pr-border);
    font-size: 13px;
    font-weight: 600;
    color: #475569;
}
.poll-results-card__meta i {
    color: var(--pr-accent);
    font-size: 16px;
}
.poll-results-card__meta--live i {
    color: #16a34a;
}
.poll-results-empty {
    padding: 14px 20px 20px;
}
.poll-results-empty__box {
    text-align: center;
    padding: 28px 16px;
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
    background: #f8fafc;
    color: var(--pr-muted);
}
.poll-results-empty__box i {
    display: block;
    font-size: 34px;
    margin-bottom: 10px;
    opacity: 0.55;
}
.poll-results-page-empty {
    text-align: center;
    padding: 48px 24px;
    background: #fff;
    border: 1px solid var(--pr-border);
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
}
.poll-results-page-empty i {
    font-size: 52px;
    color: #cbd5e1;
    margin-bottom: 14px;
}
.poll-results-page-empty h3 {
    margin: 0 0 8px;
    font-size: 22px;
    font-weight: 800;
    color: var(--pr-text);
}
.poll-results-page-empty p {
    margin: 0;
    color: var(--pr-muted);
    font-size: 15px;
}
@media (max-width: 575px) {
    .poll-results-page {
        padding: 24px 0 48px;
    }
    .poll-results-page__hero {
        padding: 22px 18px 18px;
        border-radius: 14px;
    }
    .poll-results-card__question {
        font-size: 16px;
    }
    .poll-results-option__row {
        grid-template-columns: auto 1fr;
    }
    .poll-results-option__stats {
        grid-column: 2;
        text-align: left;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .poll-results-option__percent,
    .poll-results-option__votes {
        display: inline;
    }
    .poll-results-option__votes {
        margin-top: 0;
    }
    .poll-results-option__votes::before {
        content: '·';
        margin-right: 8px;
    }
}
</style>
