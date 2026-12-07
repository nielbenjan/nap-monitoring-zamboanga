<style>
    header.topbar { position: sticky !important; top: 0 !important; z-index: 8 !important; }
    .global-view-controls { position: fixed; right: 22px; bottom: 20px; z-index: 1150; }
    body.sidebar-open .global-view-controls { z-index: 7; }
    .global-view-panel { position: absolute; right: 0; bottom: 50px; display: grid; width: min(250px, calc(100vw - 28px)); gap: 5px; padding: 12px; border: 1px solid #e2e8ef; border-radius: 12px; background: #fff; color: #24364b; box-shadow: 0 16px 38px rgb(23 37 54 / 18%); }
    .global-view-panel[hidden] { display: none; }
    .global-view-panel h2 { margin: 2px 8px 6px; color: #8190a1; font-size: 9px; letter-spacing: .1em; text-transform: uppercase; }
    .global-view-panel button { display: flex; min-height: 37px; align-items: center; gap: 9px; padding: 0 9px; border: 0; border-radius: 7px; background: transparent; color: inherit; font: inherit; font-size: 11px; text-align: left; cursor: pointer; }
    .global-view-panel button:hover { background: #f2f6fb; }
    .global-view-panel button:disabled { opacity: .45; cursor: not-allowed; }
    .global-view-panel svg { width: 16px; height: 16px; flex: 0 0 16px; fill: none; stroke: #5a7fd2; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .global-view-divider { height: 1px; margin: 4px 2px; background: #e9edf2; }
    .global-view-toggle { display: inline-flex; min-height: 40px; align-items: center; gap: 8px; padding: 0 15px; border: 0; border-radius: 24px; background: linear-gradient(105deg,#5e7af1,#7655bd); color: #fff; box-shadow: 0 8px 22px rgb(65 90 197 / 20%); font-size: 11px; font-weight: 700; cursor: pointer; }
    .global-view-toggle svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; }
    body.dark-mode .global-view-panel { border-color: #334154; background: #182332; color: #e7edf6; }
    body.dark-mode .global-view-panel button:hover { background: #243247; }
    body.dark-mode .global-view-divider { background: #334154; }
    body.dense-view .card-head { min-height: 48px; padding-block: 7px; }
    body.dense-view .card-content { gap: 9px; padding-block: 12px; }
    body.dense-view .content { padding-top: 20px; }
    body.dense-view td { height: 44px; }
    @media (max-width: 600px) { .global-view-controls { right: 12px; bottom: 12px; } .global-view-toggle { min-height: 38px; } }
</style>

<aside class="global-view-controls" aria-label="View controls">
    <div class="global-view-panel" id="global-view-panel" hidden>
        <h2>Page view</h2>
        <button type="button" data-view-action="expand"><svg viewBox="0 0 20 20"><path d="M7 3H3v4m0-4 5 5m5 9h4v-4m0 4-5-5M13 3h4v4m0-4-5 5M7 17H3v-4m0 4 5-5"/></svg>Expand all sections</button>
        <button type="button" data-view-action="collapse"><svg viewBox="0 0 20 20"><path d="M7 3H3v4m0-4 5 5m5 9h4v-4m0 4-5-5M13 3h4v4m0-4-5 5M7 17H3v-4m0 4 5-5"/></svg>Collapse all sections</button>
        <div class="global-view-divider"></div>
        <button type="button" data-view-action="density"><svg viewBox="0 0 20 20"><path d="M3 4h14M3 8h14M3 12h14M3 16h14"/></svg><span>Compact spacing</span></button>
        <button type="button" data-view-action="top"><svg viewBox="0 0 20 20"><path d="M10 17V3m-5 5 5-5 5 5"/></svg>Scroll to top</button>
    </div>
    <button class="global-view-toggle" type="button" aria-expanded="false" aria-controls="global-view-panel"><svg viewBox="0 0 20 20"><path d="m10 2 8 4-8 4-8-4 8-4Zm-8 8 8 4 8-4m-16 4 8 4 8-4"/></svg>View controls<svg viewBox="0 0 20 20" data-chevron><path d="m5 12 5-5 5 5"/></svg></button>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const control = document.querySelector('.global-view-controls');
        if (!control) return;
        const panel = control.querySelector('.global-view-panel');
        const toggle = control.querySelector('.global-view-toggle');
        const sectionButtons = [...document.querySelectorAll('.group-heading, .tree-toggle, [data-view-section]')];
        const expandButton = control.querySelector('[data-view-action="expand"]');
        const collapseButton = control.querySelector('[data-view-action="collapse"]');
        expandButton.disabled = sectionButtons.length === 0;
        collapseButton.disabled = sectionButtons.length === 0;
        let isCompact = false;
        try {
            isCompact = localStorage.getItem('nap-view-density') === 'compact';
        } catch (error) { /* Keep comfortable spacing when storage is unavailable. */ }
        document.body.classList.toggle('dense-view', isCompact);
        control.querySelector('[data-view-action="density"] span').textContent = isCompact ? 'Comfortable spacing' : 'Compact spacing';

        toggle.addEventListener('click', () => {
            panel.hidden = !panel.hidden;
            toggle.setAttribute('aria-expanded', String(!panel.hidden));
        });
        control.addEventListener('click', (event) => {
            const action = event.target.closest('[data-view-action]')?.dataset.viewAction;
            if (action === 'expand' || action === 'collapse') {
                sectionButtons.forEach((button) => {
                    const shouldExpand = action === 'expand';
                    if (button.getAttribute('aria-expanded') !== String(shouldExpand)) button.click();
                });
            }
            if (action === 'density') {
                isCompact = !isCompact;
                document.body.classList.toggle('dense-view', isCompact);
                event.target.closest('button').querySelector('span').textContent = isCompact ? 'Comfortable spacing' : 'Compact spacing';
                try { localStorage.setItem('nap-view-density', isCompact ? 'compact' : 'comfortable'); } catch (error) { /* Keep the current page preference. */ }
            }
            if (action === 'top') window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        document.addEventListener('click', (event) => {
            if (!control.contains(event.target)) {
                panel.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                panel.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    });
</script>
