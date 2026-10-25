<style>
.reporters-page {
    --rp-accent: #012e48;
    --rp-accent-light: #024a72;
    --rp-red: #bd0202;
    --rp-border: #e2e8f0;
    --rp-bg: #f0f4f8;
    --rp-text: #0f172a;
    --rp-muted: #64748b;
    padding: 36px 0 64px;
    background:
        radial-gradient(circle at 8% 0%, rgba(1, 46, 72, 0.07) 0%, transparent 40%),
        radial-gradient(circle at 92% 100%, rgba(189, 2, 2, 0.05) 0%, transparent 38%),
        var(--rp-bg);
}
.reporters-page__inner {
    max-width: 1140px;
    margin: 0 auto;
}
.reporters-page__hero {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    padding: 28px 28px 24px;
    margin-bottom: 28px;
    color: #fff;
    background: linear-gradient(135deg, var(--rp-accent) 0%, var(--rp-accent-light) 55%, #0369a1 100%);
    box-shadow: 0 16px 40px rgba(1, 46, 72, 0.22);
}
.reporters-page__hero::before {
    content: '';
    position: absolute;
    top: -50px;
    right: -40px;
    width: 200px;
    height: 200px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
}
.reporters-page__hero-top {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}
.reporters-page__hero-brand {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}
.reporters-page__hero-icon {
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
}
.reporters-page__hero-title {
    margin: 0;
    font-size: clamp(22px, 3vw, 28px);
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.2;
}
.reporters-page__hero-sub {
    margin: 6px 0 0;
    font-size: 14px;
    opacity: 0.9;
    font-weight: 500;
}
.reporters-page__home-btn {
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
.reporters-page__home-btn:hover {
    background: rgba(255, 255, 255, 0.24);
    transform: translateY(-1px);
    color: #fff !important;
}
.reporters-page__stat {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 20px;
    padding: 8px 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.18);
    font-size: 13px;
    font-weight: 600;
}
.reporters-page__stat strong {
    font-size: 15px;
    font-weight: 800;
}
.reporters-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
}
.reporter-card {
    background: #fff;
    border: 1px solid var(--rp-border);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.reporter-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 36px rgba(15, 23, 42, 0.12);
}
.reporter-card__photo-wrap {
    position: relative;
    padding: 22px 22px 0;
    text-align: center;
    background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
}
.reporter-card__photo {
    width: 110px;
    height: 110px;
    margin: 0 auto;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid #fff;
    box-shadow: 0 0 0 3px var(--rp-accent), 0 8px 20px rgba(1, 46, 72, 0.18);
}
.reporter-card__photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}
.reporter-card:hover .reporter-card__photo img {
    transform: scale(1.06);
}
.reporter-card__badge {
    position: absolute;
    top: 14px;
    right: 14px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 10px;
    border-radius: 999px;
    background: var(--rp-red);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.2;
}
.reporter-card__body {
    padding: 16px 18px 18px;
    text-align: center;
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.reporter-card__name {
    margin: 0 0 8px;
    font-size: 18px;
    font-weight: 800;
    line-height: 1.35;
    color: var(--rp-text);
}
.reporter-card__designation {
    display: inline-block;
    margin: 0 0 12px;
    padding: 5px 12px;
    border-radius: 999px;
    background: #e8f1f7;
    color: var(--rp-accent);
    font-size: 12px;
    font-weight: 700;
    line-height: 1.3;
    max-width: 100%;
}
.reporter-card__meta {
    width: 100%;
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px dashed var(--rp-border);
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.reporter-card__meta-item {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    font-size: 13px;
    font-weight: 600;
    color: var(--rp-muted);
    text-decoration: none !important;
    word-break: break-word;
}
.reporter-card__meta-item i {
    color: var(--rp-accent);
    font-size: 16px;
    flex-shrink: 0;
}
a.reporter-card__meta-item:hover {
    color: var(--rp-red);
}
.reporter-card__posts {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid var(--rp-border);
    font-size: 12px;
    font-weight: 700;
    color: #475569;
}
.reporter-card__posts i {
    color: var(--rp-red);
}
.reporters-page-empty {
    text-align: center;
    padding: 48px 24px;
    background: #fff;
    border: 1px solid var(--rp-border);
    border-radius: 16px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
}
.reporters-page-empty i {
    font-size: 52px;
    color: #cbd5e1;
    margin-bottom: 14px;
}
.reporters-page-empty h3 {
    margin: 0 0 8px;
    font-size: 22px;
    font-weight: 800;
    color: var(--rp-text);
}
.reporters-page-empty p {
    margin: 0;
    color: var(--rp-muted);
    font-size: 15px;
}
@media (max-width: 991px) {
    .reporters-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}
@media (max-width: 767px) {
    .reporters-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }
    .reporters-page {
        padding: 24px 0 48px;
    }
    .reporters-page__hero {
        padding: 22px 18px 18px;
    }
}
@media (max-width: 480px) {
    .reporters-grid {
        grid-template-columns: 1fr;
    }
}
</style>
