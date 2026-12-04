<style>
    .entity-link{padding:0;border:0;background:transparent;color:#2568d7;font:inherit;font-weight:700;text-align:left;text-decoration:underline;text-decoration-color:#9ab7ec;text-decoration-style:dotted;text-underline-offset:3px;cursor:pointer}
    .entity-link:hover{color:#174fae;text-decoration-style:solid}
    .network-detail-dialog{width:min(650px,calc(100% - 28px));max-height:min(84vh,760px);padding:0;overflow:auto;border:1px solid #dfe7f0;border-radius:14px;background:#fff;color:#172536;box-shadow:0 24px 72px #101d2b40}
    .network-detail-dialog::backdrop{background:#0d1828a6;backdrop-filter:blur(3px)}
    .network-detail-head{position:sticky;top:0;z-index:1;display:flex;align-items:flex-start;justify-content:space-between;gap:14px;padding:17px 20px;border-bottom:1px solid #e9edf3;background:#fff}
    .network-detail-head h2{margin:0;font-size:16px}.network-detail-head p{margin:5px 0 0;color:#8090a2;font-size:10px}
    .network-detail-close{display:grid;width:31px;height:31px;flex:0 0 31px;place-items:center;border:1px solid #e1e7ef;border-radius:8px;background:#fff;color:#53667d;font-size:19px;cursor:pointer}
    .network-detail-fields{display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:17px 20px 5px}
    .network-detail-field{display:grid;gap:5px;min-width:0;padding:10px;border:1px solid #edf1f6;border-radius:8px;background:#fafbfd}
    .network-detail-field span{color:#7b8a9c;font-size:9px}.network-detail-field strong{overflow-wrap:anywhere;color:#263950;font-size:11px;font-weight:650}
    .network-detail-field.multiline{grid-column:1/-1}.network-detail-field.multiline strong{white-space:pre-line;line-height:1.65}
    .network-detail-children{padding:13px 20px 20px}.network-detail-children h3{margin:0 0 9px;font-size:11px}
    .network-detail-child{display:flex;width:100%;align-items:center;justify-content:space-between;gap:12px;margin-top:6px;padding:10px 11px;border:1px solid #e5ebf3;border-radius:8px;background:#fff;color:#2e4664;text-align:left;cursor:pointer}
    .network-detail-child:hover{border-color:#aac4f9;background:#f5f8ff}.network-detail-child strong,.network-detail-child small{display:block}.network-detail-child strong{font-size:10px}.network-detail-child small{margin-top:4px;color:#8090a2;font-size:9px}.network-detail-child span:last-child{color:#3978f6;font-size:16px}
    .network-detail-empty{padding:13px;border:1px dashed #dce4ed;border-radius:8px;color:#7f8d9e;font-size:10px}
    .network-detail-loading{padding:26px 20px;color:#718198;font-size:11px;text-align:center}
    body.dark-mode .network-detail-dialog,body.dark-mode .network-detail-head{border-color:#334154;background:#182332;color:#e7edf6}
    body.dark-mode .network-detail-head{border-bottom-color:#334154}
    body.dark-mode .network-detail-close,body.dark-mode .network-detail-child{border-color:#334154;background:#131d2a;color:#dce5f1}
    body.dark-mode .network-detail-child:hover{background:#202d40}
    body.dark-mode .network-detail-field{border-color:#334154;background:#131d2a}
    body.dark-mode .network-detail-field strong{color:#e7edf6}
    @media(max-width:500px){.network-detail-fields{grid-template-columns:1fr;padding:13px 14px}.network-detail-children{padding:12px 14px 15px}.network-detail-head{padding:14px}}
</style>
<dialog class="network-detail-dialog" id="network-detail-dialog" aria-labelledby="network-detail-title">
    <div class="network-detail-head"><div><h2 id="network-detail-title">Network details</h2><p id="network-detail-kind">Loading details…</p></div><button class="network-detail-close" type="button" aria-label="Close details">&times;</button></div>
    <div id="network-detail-body" aria-live="polite"><div class="network-detail-loading">Loading…</div></div>
</dialog>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dialog = document.getElementById('network-detail-dialog');
    if (!dialog) return;
    const title = document.getElementById('network-detail-title');
    const kind = document.getElementById('network-detail-kind');
    const body = document.getElementById('network-detail-body');
    const close = () => dialog.close();

    async function showDetails(url) {
        title.textContent = 'Loading details';
        kind.textContent = 'Please wait';
        body.replaceChildren();
        const loading = document.createElement('div');
        loading.className = 'network-detail-loading';
        loading.textContent = 'Loading network information…';
        body.append(loading);
        if (!dialog.open) dialog.showModal();

        try {
            const response = await fetch(url, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Unable to load this network record.');
            const data = await response.json();
            title.textContent = data.title;
            kind.textContent = data.kind+' details';
            body.replaceChildren();

            const fields = document.createElement('div');
            fields.className = 'network-detail-fields';
            data.fields.forEach((field) => {
                const item = document.createElement('div');
                item.className = 'network-detail-field'+(field.multiline ? ' multiline' : '');
                const label = document.createElement('span');
                label.textContent = field.label;
                const value = document.createElement('strong');
                value.textContent = field.value;
                item.append(label, value);
                fields.append(item);
            });
            body.append(fields);

            if (data.childrenLabel) {
                const section = document.createElement('section');
                section.className = 'network-detail-children';
                const heading = document.createElement('h3');
                heading.textContent = `${data.childrenLabel} (${data.children.length})`;
                section.append(heading);
                if (data.children.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'network-detail-empty';
                    empty.textContent = `No ${data.childrenLabel.toLowerCase()} have been recorded.`;
                    section.append(empty);
                } else {
                    data.children.forEach((child) => {
                        const button = document.createElement('button');
                        button.className = 'network-detail-child';
                        button.type = 'button';
                        button.dataset.detailUrl = child.url;
                        const copy = document.createElement('span');
                        const name = document.createElement('strong');
                        name.textContent = child.name;
                        const summary = document.createElement('small');
                        summary.textContent = child.summary;
                        copy.append(name, summary);
                        const arrow = document.createElement('span');
                        arrow.setAttribute('aria-hidden', 'true');
                        arrow.textContent = '›';
                        button.append(copy, arrow);
                        section.append(button);
                    });
                }
                body.append(section);
            }
        } catch (error) {
            title.textContent = 'Details unavailable';
            kind.textContent = 'Please try again';
            body.replaceChildren();
            const message = document.createElement('div');
            message.className = 'network-detail-loading';
            message.textContent = error.message;
            body.append(message);
        }
    }

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-detail-url]');
        if (trigger) showDetails(trigger.dataset.detailUrl);
    });
    dialog.querySelector('.network-detail-close').addEventListener('click', close);
    dialog.addEventListener('click', (event) => { if (event.target === dialog) close(); });
});
</script>
