<style data-page-builder-style>
.pb-block{--pb-font:{!! app(\Elearnac\PageBuilder\Services\FontRegistry::class)->cssStack() !!};--pb-color:#334155;--pb-color-dark:#e2e8f0;--pb-bg:#ffffff;--pb-bg-dark:#0f172a;--pb-border:#e2e8f0;--pb-accent:#18b7a5;--pb-accent-dark:#22d3ee;--pb-radius:12px;--pb-padding:16px;--pb-gap:16px;--pb-size:16px;--pb-line-height:1.6;--pb-letter-spacing:0;--pb-weight:400;--pb-align:right;font-family:var(--pb-font);color:var(--pb-color);text-align:var(--pb-align)}
.dark .pb-block{color:var(--pb-color-dark)}
.pb-page{--pb-font:{!! app(\Elearnac\PageBuilder\Services\FontRegistry::class)->cssStack() !!};background:var(--pb-bg,#f8fafc);color:var(--pb-color,#0f172a);font-family:var(--pb-font);max-width:var(--pb-container,1200px);margin-inline:auto}
.dark .pb-page,.dark [data-page-builder-preview].pb-page{background:var(--pb-bg-dark,#020617)!important;color:var(--pb-color-dark,#e2e8f0)!important}
.pb-card{background:var(--pb-bg);border:1px solid var(--pb-border);border-radius:var(--pb-radius);padding:var(--pb-padding);color:inherit}
.dark .pb-card{background:var(--pb-bg-dark);border-color:#334155;color:var(--pb-color-dark)}
.pb-title{font-family:var(--pb-font);font-size:var(--pb-size);font-weight:var(--pb-weight);line-height:var(--pb-line-height);letter-spacing:var(--pb-letter-spacing);color:var(--pb-color)}
.dark .pb-title{color:var(--pb-color-dark)}
.pb-muted{color:#64748b}
.dark .pb-muted{color:#94a3b8}
.pb-link,.pb-button{background:var(--pb-accent);border:0;border-radius:var(--pb-radius);color:#fff;cursor:pointer;display:inline-flex;gap:.5rem;align-items:center;justify-content:center;font-family:var(--pb-font);font-weight:700;padding:.65rem 1.1rem;text-decoration:none;transition:filter .2s ease,transform .2s ease}
.pb-link:hover,.pb-button:hover{filter:brightness(.94)}
.pb-button-outline{background:transparent;border:1px solid var(--pb-accent);color:var(--pb-accent)}
.pb-button-ghost{background:transparent;color:var(--pb-accent)}
.dark .pb-button{background:var(--pb-accent-dark);color:#04121c}
.pb-chip{display:inline-flex;align-items:center;gap:.25rem;border-radius:999px;background:rgba(24,183,165,.12);color:#0f766e;font-size:.7rem;font-weight:700;padding:.2rem .55rem}
.dark .pb-chip{background:rgba(34,211,238,.14);color:#67e8f9}
.pb-alert{--pb-alert-bg:#eff6ff;--pb-alert-border:#bfdbfe;--pb-alert-text:#1e3a8a;--pb-alert-icon:#2563eb;display:flex;align-items:flex-start;gap:.85rem;border:1px solid var(--pb-alert-border);border-radius:var(--pb-radius);background:var(--pb-alert-bg);color:var(--pb-alert-text);padding:var(--pb-padding);font-family:var(--pb-font);font-size:.9rem;line-height:1.8;overflow-wrap:anywhere}
.pb-alert-icon{flex:none;color:var(--pb-alert-icon);font-size:1.15rem;line-height:1.6;margin-top:.05rem}
.pb-alert-content{flex:1;min-width:0}
.pb-alert-title{font-weight:800;line-height:1.7}
.pb-alert-body{font-size:.86rem;line-height:1.9;opacity:.95}
.pb-alert-title+.pb-alert-body{margin-top:.15rem}
.pb-alert-info{--pb-alert-bg:#eff6ff;--pb-alert-border:#bfdbfe;--pb-alert-text:#1e3a8a;--pb-alert-icon:#2563eb}
.pb-alert-success{--pb-alert-bg:#ecfdf5;--pb-alert-border:#a7f3d0;--pb-alert-text:#064e3b;--pb-alert-icon:#059669}
.pb-alert-warning{--pb-alert-bg:#fffbeb;--pb-alert-border:#fde68a;--pb-alert-text:#78350f;--pb-alert-icon:#d97706}
.pb-alert-danger{--pb-alert-bg:#fff1f2;--pb-alert-border:#fecdd3;--pb-alert-text:#881337;--pb-alert-icon:#e11d48}
.pb-alert-primary{--pb-alert-bg:#f0fdfa;--pb-alert-border:#99f6e4;--pb-alert-text:#134e4a;--pb-alert-icon:#0d9488}
.pb-alert-secondary{--pb-alert-bg:#f8fafc;--pb-alert-border:#e2e8f0;--pb-alert-text:#1e293b;--pb-alert-icon:#475569}
.dark .pb-alert-info{--pb-alert-bg:#172554;--pb-alert-border:#1e40af;--pb-alert-text:#dbeafe;--pb-alert-icon:#60a5fa}
.dark .pb-alert-success{--pb-alert-bg:#022c22;--pb-alert-border:#065f46;--pb-alert-text:#d1fae5;--pb-alert-icon:#34d399}
.dark .pb-alert-warning{--pb-alert-bg:#451a03;--pb-alert-border:#92400e;--pb-alert-text:#fef3c7;--pb-alert-icon:#fbbf24}
.dark .pb-alert-danger{--pb-alert-bg:#4c0519;--pb-alert-border:#9f1239;--pb-alert-text:#ffe4e6;--pb-alert-icon:#fb7185}
.dark .pb-alert-primary{--pb-alert-bg:#042f2e;--pb-alert-border:#115e59;--pb-alert-text:#ccfbf1;--pb-alert-icon:#2dd4bf}
.dark .pb-alert-secondary{--pb-alert-bg:#0f172a;--pb-alert-border:#334155;--pb-alert-text:#e2e8f0;--pb-alert-icon:#94a3b8}
.pb-layout{display:flex;flex-direction:column;width:var(--pb-width,auto);height:var(--pb-height,auto);min-height:var(--pb-min-height,0);background:var(--pb-bg,transparent);border:var(--pb-border-width,0px) solid var(--pb-border,transparent);border-radius:var(--pb-radius,0px);padding:var(--pb-padding,0px);color:inherit;justify-content:var(--pb-justify,flex-start);align-items:var(--pb-items,stretch);gap:var(--pb-gap,16px);font-family:var(--pb-font)}
.dark .pb-layout{background:var(--pb-bg-dark,var(--pb-bg,transparent));border-color:var(--pb-border-dark,#334155);color:var(--pb-color-dark,inherit)}
.pb-layout > .pb-grid{flex:1}
.pb-grid{display:grid;grid-template-columns:repeat(var(--pb-columns,12),minmax(0,1fr));gap:var(--pb-gap)}
@media(min-width:1600px){.pb-grid{grid-template-columns:repeat(var(--pb-columns-wide,var(--pb-columns,12)),minmax(0,1fr))}}
@media(max-width:1024px){.pb-grid{grid-template-columns:repeat(var(--pb-columns-tablet,var(--pb-columns,12)),minmax(0,1fr))}}
@media(max-width:640px){.pb-grid{grid-template-columns:repeat(var(--pb-columns-mobile,var(--pb-columns,1)),minmax(0,1fr))}}
.pb-grid-child{min-width:0;grid-column:var(--pb-offset,auto) / span var(--pb-span,12);order:var(--pb-order,0)}
@media(min-width:1600px){.pb-grid-child{grid-column:var(--pb-offset-wide,var(--pb-offset,auto)) / span var(--pb-span-wide,var(--pb-span,12));order:var(--pb-order-wide,var(--pb-order,0))}}
@media(max-width:1024px){.pb-grid-child{grid-column:var(--pb-offset-tablet,var(--pb-offset,auto)) / span var(--pb-span-tablet,var(--pb-span,12));order:var(--pb-order-tablet,var(--pb-order,0))}}
@media(max-width:640px){.pb-grid-child{grid-column:var(--pb-offset-mobile,var(--pb-offset,auto)) / span var(--pb-span-mobile,var(--pb-span,12));order:var(--pb-order-mobile,var(--pb-order,0))}}
.pb-device-wide .pb-grid{grid-template-columns:repeat(var(--pb-columns-wide,var(--pb-columns,12)),minmax(0,1fr))}
.pb-device-tablet .pb-grid{grid-template-columns:repeat(var(--pb-columns-tablet,var(--pb-columns,12)),minmax(0,1fr))}
.pb-device-mobile .pb-grid{grid-template-columns:repeat(var(--pb-columns-mobile,var(--pb-columns,1)),minmax(0,1fr))}
.pb-device-wide .pb-grid-child{grid-column:var(--pb-offset-wide,var(--pb-offset,auto)) / span var(--pb-span-wide,var(--pb-span,12));order:var(--pb-order-wide,var(--pb-order,0))}
.pb-device-tablet .pb-grid-child{grid-column:var(--pb-offset-tablet,var(--pb-offset,auto)) / span var(--pb-span-tablet,var(--pb-span,12));order:var(--pb-order-tablet,var(--pb-order,0))}
.pb-device-mobile .pb-grid-child{grid-column:var(--pb-offset-mobile,var(--pb-offset,auto)) / span var(--pb-span-mobile,var(--pb-span,12));order:var(--pb-order-mobile,var(--pb-order,0))}
.pb-input{width:100%;border:1px solid var(--pb-border);border-radius:calc(var(--pb-radius) / 2);padding:.55rem .7rem;background:#fff;color:#0f172a;font-family:var(--pb-font);font-size:.8rem}
.dark .pb-input{background:#0f172a;border-color:#334155;color:#e2e8f0}
.pb-rich{font-family:var(--pb-font);font-size:var(--pb-size);line-height:var(--pb-line-height);letter-spacing:var(--pb-letter-spacing)}
.pb-rich p{margin:0 0 .75rem}
.pb-rich a{color:var(--pb-accent);text-decoration:underline}
.pb-shadow{box-shadow:0 8px 24px -12px rgba(15,23,42,.3)}
.bg-stripes{background-image:repeating-linear-gradient(45deg,rgba(255,255,255,.22) 0,rgba(255,255,255,.22) 6px,transparent 6px,transparent 12px)}
[x-cloak]{display:none!important}
/* Structural grids (rows, slotted columns): the inter-frame drop strips ride
   on the block frame edges so they never occupy a grid cell. */
.pb-grid-frame{position:relative}
.pb-dropzone-edge{position:absolute;inset-block:0;inset-inline-end:-7px;width:14px;z-index:30;border:0;border-radius:0;background:transparent;padding:0;cursor:pointer;display:flex;align-items:center;justify-content:center}
.pb-dropzone-edge-start{inset-inline-end:auto;inset-inline-start:-7px}
.pb-dropzone-edge::before{content:'';width:3px;border-radius:2px;background:transparent;transition:background .15s ease,height .15s ease;height:100%}
.pb-dropzone-edge:hover{background:rgba(24,183,165,.08)}
.pb-dropzone-edge:hover::before{background:#18b7a5}
/* Free canvas: the board is a relative box whose children are absolute, so an
   element may sit anywhere — inside, above/below, or beside the board. */
.pb-free-canvas-shell{position:relative}
/* While editing, the shell grows a halo around the board (negative margin keeps
   the board itself the same width) so a block can be dropped beside, above or
   below the board and lands at the release point — including coordinates below
   0% or above 100%. */
.pb-free-canvas-shell-editable{padding:1.75rem;margin:-1.75rem;border-radius:12px;transition:background .15s ease}
/* On a phone the preview frame only has 8px of padding, so a 28px halo would
   push the shell past the viewport (measured +26px of horizontal scroll). The
   halo shrinks to exactly the frame padding there — drops still land outside
   the board without any overflow. */
@media(max-width:640px){.pb-free-canvas-shell-editable{padding:.5rem;margin:-.5rem}}
.pb-free-canvas-shell-editable.pb-drop-active{background:rgba(24,183,165,.1);box-shadow:inset 0 0 0 1px rgba(24,183,165,.45)}
/* The builder preview frame clips at the simulated page width. A free canvas
   must still show items placed beside/above/below the board, so the frame opens
   up as soon as the page contains a free-canvas item. */
[data-page-builder-preview]:has(.pb-free-item){overflow:visible}
[data-page-builder-preview] .pb-free-canvas{outline:1px dashed rgba(24,183,165,.55);outline-offset:-1px;background-image:radial-gradient(rgba(24,183,165,.25) 1px,transparent 1px);background-size:22px 22px}
[data-page-builder-preview] .pb-free-canvas-shell-editable{background:rgba(24,183,165,.04)}
[data-page-builder-preview] .pb-free-canvas.pb-drop-active{background-color:rgba(24,183,165,.08);outline-color:#0d9488}
</style>
