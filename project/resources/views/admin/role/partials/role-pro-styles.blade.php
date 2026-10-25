<style>
.role-perms {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 8px;
}

.role-perms__item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 14px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    min-height: 52px;
}

.role-perms__item span {
    font-size: 0.88rem;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.4;
}

.role-perms__item .switch {
    flex-shrink: 0;
    margin: 0;
}

.role-form-panel {
    margin-bottom: 24px;
}

.role-form-panel__head {
    padding: 16px 22px;
    border-bottom: 1px solid #f1f5f9;
    background: linear-gradient(180deg, #eef2ff 0%, #fff 100%);
}

.role-form-panel__head h3 {
    margin: 0;
    font-size: 1rem;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}

.role-form-panel__body {
    padding: 22px 24px 24px;
}

.role-form-panel__body .adm-form__field {
    max-width: 480px;
}

.adm-pro .role-perm-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.adm-pro .role-perm-tags span {
    display: inline-block;
    padding: 4px 10px;
    font-size: 0.72rem;
    font-weight: 600;
    color: #1e40af;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 999px;
    line-height: 1.3;
}

.adm-pro #geniustable tbody td:nth-child(2) {
    max-width: 420px;
}

@media (max-width: 768px) {
    .role-perms {
        grid-template-columns: 1fr;
    }
}
</style>
