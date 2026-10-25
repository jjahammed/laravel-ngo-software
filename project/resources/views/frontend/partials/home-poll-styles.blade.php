<style>
.home-poll-widget {
    --hp-accent: #012e48;
    --hp-accent-soft: #e8f1f7;
    --hp-red: #bd0202;
    --hp-border: #e8edf2;
    --hp-text: #1a1a1a;
    --hp-muted: #64748b;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    border: 1px solid var(--hp-border);
    box-shadow: 0 4px 18px rgba(1, 46, 72, 0.08);
}
.home-poll-widget--page {
    margin-top: 0;
}
.home-poll-widget__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 16px;
    background: linear-gradient(135deg, var(--hp-accent) 0%, #024a72 100%);
    color: #fff;
}
.home-poll-widget__head-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
.home-poll-widget__icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.14);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.home-poll-widget__title {
    margin: 0;
    font-size: 17px;
    font-weight: 700;
    letter-spacing: 0.02em;
}
.home-poll-widget__subtitle {
    margin: 2px 0 0;
    font-size: 13px;
    opacity: 0.85;
    font-weight: 500;
}
.home-poll-widget__link {
    color: #fff !important;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none !important;
    white-space: nowrap;
    padding: 6px 10px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    transition: background 0.2s ease;
}
.home-poll-widget__link:hover {
    background: rgba(255, 255, 255, 0.22);
}
.home-poll-widget__body {
    padding: 16px;
    background: #fafbfc;
}
.home-poll-box + .home-poll-box {
    margin-top: 14px;
    padding-top: 14px;
    border-top: 1px dashed #dbe3ea;
}
.home-poll-box__question {
    margin: 0 0 14px;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.55;
    color: var(--hp-text);
    display: flex;
    align-items: flex-start;
    gap: 8px;
}
.home-poll-box__question i {
    color: var(--hp-red);
    font-size: 20px;
    line-height: 1.2;
    margin-top: 2px;
    flex-shrink: 0;
}
.home-poll-result-box {
    padding: 12px;
    border-radius: 10px;
    background: #fff;
    border: 1px solid var(--hp-border);
}
.home-poll-result-item + .home-poll-result-item {
    margin-top: 12px;
}
.home-poll-result-label {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 6px;
    font-size: 14px;
    font-weight: 600;
    color: #334155;
}
.home-poll-result-label span:last-child {
    color: var(--hp-accent);
    font-weight: 700;
    white-space: nowrap;
}
.home-poll-result-bar {
    height: 10px;
    background: #edf2f7;
    border-radius: 999px;
    overflow: hidden;
}
.home-poll-result-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, var(--hp-accent) 0%, #0369a1 100%);
    min-width: 0;
    transition: width 0.8s ease;
}
.home-poll-result-empty {
    margin: 0;
    font-size: 14px;
    color: var(--hp-muted);
    text-align: center;
    padding: 16px 8px;
}
.home-poll-box__footer {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px solid var(--hp-border);
}
.home-poll-box__meta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: var(--hp-muted);
}
.home-poll-box__meta i {
    color: var(--hp-accent);
}
.home-poll-page-wrap {
    padding: 40px 0 60px;
    background: #f4f7fa;
}
.home-poll-page-container {
    max-width: 820px;
    margin: 0 auto;
}
.home-poll-page-empty {
    text-align: center;
    padding: 36px 20px;
}
.home-poll-page-empty i {
    font-size: 42px;
    color: #cbd5e1;
    margin-bottom: 12px;
}
.home-poll-page-empty h3 {
    margin: 0 0 8px;
    font-size: 20px;
    font-weight: 700;
    color: var(--hp-text);
}
.home-poll-page-empty p {
    margin: 0;
    color: var(--hp-muted);
    font-size: 15px;
}
</style>
