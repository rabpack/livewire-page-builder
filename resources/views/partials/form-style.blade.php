<style data-page-builder-form-style>
.pb-form{direction:rtl;font-family:var(--pb-font,inherit);color:var(--pb-color,#334155)}
.dark .pb-form{color:var(--pb-color-dark,#e2e8f0)}
.pb-form-fields{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:var(--pb-form-gap,16px)}
.pb-form-field{grid-column:span 12;min-width:0}
.pb-form-field[data-width=half]{grid-column:span 6}
.pb-form-field[data-width=third]{grid-column:span 4}
.pb-form-field[data-width=quarter]{grid-column:span 3}
@media(max-width:640px){.pb-form-field[data-width]{grid-column:span 12}}
.pb-form-label{display:block;margin-bottom:.45rem;font-size:.82rem;font-weight:600;color:inherit}
.dark .pb-form-label{color:var(--pb-color-dark,#e2e8f0)}
.pb-required{color:#e11d48}
.pb-input,.pb-textarea,.pb-select{width:100%;border:1px solid var(--pb-control-border,var(--pb-border,#cbd5e1));border-radius:8px;background:var(--pb-control-bg,#fff);color:var(--pb-control-text,#0f172a);padding:.6rem .75rem;font:inherit;font-size:.85rem;transition:border-color .15s ease,box-shadow .15s ease}
.pb-multi-trigger{display:flex;align-items:center;gap:.5rem;width:100%;border:1px solid var(--pb-control-border,var(--pb-border,#cbd5e1));border-radius:8px;background:var(--pb-control-bg,#fff);color:var(--pb-control-text,#0f172a);padding:.6rem .75rem;font:inherit;font-size:.85rem;cursor:pointer;text-align:start;transition:border-color .15s ease,box-shadow .15s ease}
.pb-multi-trigger:hover{border-color:var(--pb-accent,#18b7a5)}
.pb-multi-trigger:disabled{opacity:.65;cursor:not-allowed}
.dark .pb-multi-trigger{background:var(--pb-control-bg,#0f172a);border-color:var(--pb-control-border,#334155);color:var(--pb-control-text,#e2e8f0)}
.pb-multi-trigger:focus-visible{outline:none;border-color:var(--pb-accent,#18b7a5);box-shadow:0 0 0 3px color-mix(in srgb,var(--pb-accent,#18b7a5) 18%,transparent)}
.dark .pb-input,.dark .pb-textarea,.dark .pb-select{background:var(--pb-control-bg,#0f172a);border-color:var(--pb-control-border,#334155);color:var(--pb-control-text,#e2e8f0)}
.pb-multi-trigger:focus,.pb-multi-search input:focus{outline:none;border-color:var(--pb-accent,#18b7a5);box-shadow:0 0 0 3px color-mix(in srgb,var(--pb-accent,#18b7a5) 18%,transparent)}
.pb-input:focus,.pb-textarea:focus,.pb-select:focus{outline:none;border-color:var(--pb-accent,#18b7a5);box-shadow:0 0 0 3px color-mix(in srgb,var(--pb-accent,#18b7a5) 18%,transparent)}
.pb-input:disabled,.pb-textarea:disabled,.pb-select:disabled{opacity:.65;cursor:not-allowed}
.pb-textarea{min-height:110px;resize:vertical}
.pb-form-field[data-size=sm] .pb-input,.pb-form-field[data-size=sm] .pb-textarea,.pb-form-field[data-size=sm] .pb-select,.pb-form-field[data-size=sm] .pb-multi-trigger,.pb-form-field[data-size=sm] .pb-multi-search input{padding:.35rem .6rem;font-size:.78rem;border-radius:6px}
.pb-form-field[data-size=lg] .pb-input,.pb-form-field[data-size=lg] .pb-textarea,.pb-form-field[data-size=lg] .pb-select,.pb-form-field[data-size=lg] .pb-multi-trigger,.pb-form-field[data-size=lg] .pb-multi-search input{padding:.85rem 1rem;font-size:.95rem}
.pb-form-field[data-shape=pill] .pb-input,.pb-form-field[data-shape=pill] .pb-textarea,.pb-form-field[data-shape=pill] .pb-select,.pb-form-field[data-shape=pill] .pb-multi-trigger{border-radius:999px}
.pb-form-field[data-shape=pill] .pb-textarea{border-radius:18px}
.pb-form-field[data-shape=square] .pb-input,.pb-form-field[data-shape=square] .pb-textarea,.pb-form-field[data-shape=square] .pb-select,.pb-form-field[data-shape=square] .pb-multi-trigger{border-radius:2px}
.pb-help{margin-top:.35rem;font-size:.72rem;color:#64748b}
.dark .pb-help{color:#94a3b8}
.pb-field-error{margin-top:.35rem;font-size:.72rem;color:#e11d48}
.pb-form-alert{display:flex;align-items:flex-start;gap:.6rem;border-radius:10px;padding:.85rem 1rem;font-size:.85rem;margin-bottom:1rem}
.pb-form-alert-success{background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46}
.pb-form-alert-danger{background:#fff1f2;border:1px solid #fecdd3;color:#9f1239}
.dark .pb-form-alert-success{background:#022c22;color:#a7f3d0}
.dark .pb-form-alert-danger{background:#4c0519;color:#fecdd3}
.pb-choice{display:flex;align-items:center;gap:.45rem;font-size:.85rem;margin-bottom:.45rem}
.pb-choice input{accent-color:var(--pb-accent,#18b7a5);flex:none}
.pb-choice-horizontal{display:flex;flex-wrap:wrap;gap:1rem}
.pb-choice-grid{display:grid;grid-template-columns:repeat(var(--pb-choice-columns,3),minmax(0,1fr));gap:.5rem 1rem}
@media(max-width:640px){.pb-choice-grid{grid-template-columns:1fr}}
.pb-form-field[data-choice-shape=round] .pb-choice input[type=radio],.pb-form-field[data-choice-shape=round] .pb-choice input[type=checkbox],.pb-form-field[data-choice-shape=square] .pb-choice input[type=radio],.pb-form-field[data-choice-shape=square] .pb-choice input[type=checkbox]{appearance:none;-webkit-appearance:none;width:1.05rem;height:1.05rem;margin:0;display:inline-grid;place-content:center;cursor:pointer;border:2px solid var(--pb-control-border,#cbd5e1);background:var(--pb-control-bg,#fff);transition:background .15s ease,border-color .15s ease}
.pb-form-field[data-choice-shape=round] .pb-choice input[type=radio],.pb-form-field[data-choice-shape=round] .pb-choice input[type=checkbox]{border-radius:999px}
.pb-form-field[data-choice-shape=square] .pb-choice input[type=radio],.pb-form-field[data-choice-shape=square] .pb-choice input[type=checkbox]{border-radius:3px}
.pb-form-field[data-choice-shape=round] .pb-choice input::before,.pb-form-field[data-choice-shape=square] .pb-choice input::before{content:"";width:.55em;height:.55em;transform:scale(0);transition:transform .12s ease-in-out;box-shadow:inset 1em 1em #fff;border-radius:2px}
.pb-form-field[data-choice-shape=round] .pb-choice input[type=radio]::before{border-radius:999px}
.pb-form-field[data-choice-shape=round] .pb-choice input:checked,.pb-form-field[data-choice-shape=square] .pb-choice input:checked{background:var(--pb-accent,#18b7a5);border-color:var(--pb-accent,#18b7a5)}
.pb-form-field[data-choice-shape=round] .pb-choice input:checked::before,.pb-form-field[data-choice-shape=square] .pb-choice input:checked::before{transform:scale(1)}
.pb-form-field[data-choice-size=sm] .pb-choice input{width:.85rem;height:.85rem}
.pb-form-field[data-choice-size=lg] .pb-choice input{width:1.35rem;height:1.35rem}
.pb-form-field[data-choice-size=sm] .pb-choice{font-size:.78rem}
.pb-form-field[data-choice-size=lg] .pb-choice{font-size:.95rem}
.pb-switch{position:relative;display:inline-flex;align-items:center;--pb-switch-w:44px;--pb-switch-h:24px;--pb-switch-pad:3px}
.pb-switch input{position:absolute;inset:0;opacity:0;margin:0}
.pb-switch-track{width:var(--pb-switch-w);height:var(--pb-switch-h);border-radius:999px;background:var(--pb-switch-track,#cbd5e1);transition:background .2s ease;pointer-events:none}
.pb-switch-thumb{position:absolute;top:var(--pb-switch-pad);inset-inline-start:var(--pb-switch-pad);width:calc(var(--pb-switch-h) - var(--pb-switch-pad)*2);height:calc(var(--pb-switch-h) - var(--pb-switch-pad)*2);border-radius:999px;background:var(--pb-switch-thumb,#fff);transition:transform .2s ease;pointer-events:none}
.pb-switch input:checked+.pb-switch-track{background:var(--pb-switch-color,#18b7a5)}
.pb-switch input:checked+.pb-switch-track+.pb-switch-thumb{transform:translateX(calc(-1 * (var(--pb-switch-w) - var(--pb-switch-h))))}
[dir=ltr] .pb-switch input:checked+.pb-switch-track+.pb-switch-thumb{transform:translateX(calc(var(--pb-switch-w) - var(--pb-switch-h)))}
.pb-form-field[data-switch-size=sm] .pb-switch{--pb-switch-w:34px;--pb-switch-h:18px;--pb-switch-pad:2px}
.pb-form-field[data-switch-size=lg] .pb-switch{--pb-switch-w:56px;--pb-switch-h:30px;--pb-switch-pad:4px}
.pb-form-field[data-switch-shape=square] .pb-switch-track{border-radius:4px}
.pb-form-field[data-switch-shape=square] .pb-switch-thumb{border-radius:2px}
.pb-form-field .pb-switch-label{color:var(--pb-switch-label,inherit)}
.pb-slider{display:block}
.pb-slider-head{display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.45rem;font-size:.78rem;color:var(--pb-slider-label-color,#64748b)}
.pb-slider-head>span:first-child{font-size:var(--pb-slider-label-size,inherit)}
.dark .pb-slider-head{color:var(--pb-slider-label-color,#94a3b8)}
.pb-slider-value{font-weight:700;color:var(--pb-slider-value-color,var(--pb-accent,#18b7a5));font-size:var(--pb-slider-value-size,.9rem)}
.pb-slider-bound{opacity:.75}
.pb-slider-chip{display:inline-flex;align-items:center;gap:.35rem;border:1px solid var(--pb-control-border,var(--pb-border,#e2e8f0));border-radius:999px;background:var(--pb-control-bg,#fff);padding:.15rem .6rem;font-size:.75rem;color:var(--pb-control-text,#0f172a)}
.dark .pb-slider-chip{background:var(--pb-control-bg,#0f172a);color:var(--pb-control-text,#e2e8f0)}
.pb-slider-chip b{font-weight:700;color:var(--pb-slider-value-color,var(--pb-accent,#18b7a5))}
.pb-range{position:relative;width:100%;height:var(--pb-slider-height,6px);border-radius:999px;direction:ltr;--pb-slider-thumb:16px}
.pb-range-rail{position:absolute;inset:0;border-radius:999px;background:var(--pb-slider-track,#e2e8f0)}
.pb-range-fill{position:absolute;top:0;bottom:0;left:var(--pb-left,0%);width:var(--pb-width,var(--pb-fill,0%));border-radius:999px;background:var(--pb-slider-color,#18b7a5);transition:width .12s ease,left .12s ease}
.pb-range-input{position:absolute;left:0;top:50%;transform:translateY(-50%);width:100%;height:28px;margin:0;padding:0;background:transparent;direction:ltr;pointer-events:none;-webkit-appearance:none;appearance:none;cursor:pointer}
.pb-range-input.is-solo{pointer-events:auto}
.pb-range-input::-webkit-slider-runnable-track{height:28px;background:transparent;border:0}
.pb-range-input::-webkit-slider-thumb{-webkit-appearance:none;pointer-events:auto;width:var(--pb-slider-thumb);height:var(--pb-slider-thumb);margin-top:calc((28px - var(--pb-slider-thumb)) / 2);border-radius:50%;background:var(--pb-slider-thumb-color,var(--pb-slider-color,#18b7a5));border:var(--pb-slider-thumb-border,2px) solid var(--pb-slider-thumb-border-color,#fff);box-shadow:0 1px 5px rgba(15,23,42,.35);cursor:grab;transition:transform .12s ease}
.pb-range-input::-webkit-slider-thumb:hover{transform:scale(1.12)}
.pb-range-input::-webkit-slider-thumb:active{cursor:grabbing;transform:scale(1.05)}
.pb-range-input::-moz-range-track{height:28px;background:transparent;border:0}
.pb-range-input::-moz-range-thumb{pointer-events:auto;width:var(--pb-slider-thumb);height:var(--pb-slider-thumb);border-radius:50%;background:var(--pb-slider-thumb-color,var(--pb-slider-color,#18b7a5));border:var(--pb-slider-thumb-border,2px) solid var(--pb-slider-thumb-border-color,#fff);box-shadow:0 1px 5px rgba(15,23,42,.35);cursor:grab}
.pb-range-input:disabled{cursor:not-allowed}
.pb-range-input:disabled::-webkit-slider-thumb{cursor:not-allowed;opacity:.65;pointer-events:none}
.pb-range-input:disabled::-moz-range-thumb{cursor:not-allowed;opacity:.65;pointer-events:none}
.pb-multi{position:relative}
.pb-multi-trigger .pb-multi-summary{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;text-align:start}
.pb-multi-placeholder{color:#94a3b8}
.dark .pb-multi-placeholder{color:#64748b}
.pb-multi-count{flex:none;border-radius:999px;background:color-mix(in srgb,var(--pb-accent,#18b7a5) 14%,transparent);color:var(--pb-accent,#18b7a5);padding:.05rem .45rem;font-size:.7rem;font-weight:700}
.pb-multi-caret{flex:none;color:#94a3b8;transition:transform .18s ease}
.pb-multi-caret.is-open{transform:rotate(180deg)}
.pb-multi-panel{position:absolute;top:calc(100% + .35rem);inset-inline:0;z-index:70;border:1px solid var(--pb-control-border,var(--pb-border,#e2e8f0));border-radius:10px;background:var(--pb-dd-bg,#fff);box-shadow:0 18px 40px -18px rgba(15,23,42,.45);overflow:hidden}
.dark .pb-multi-panel{background:var(--pb-dd-bg,#0f172a);border-color:var(--pb-control-border,#334155)}
.pb-multi-search{position:relative;border-bottom:1px solid var(--pb-control-border,var(--pb-border,#e2e8f0));padding:.45rem .55rem}
.pb-multi-search i{position:absolute;top:50%;inset-inline-start:.9rem;transform:translateY(-50%);color:#94a3b8;font-size:.78rem;pointer-events:none}
.pb-multi-search input{width:100%;border:1px solid var(--pb-control-border,var(--pb-border,#e2e8f0));border-radius:8px;background:var(--pb-control-bg,#fff);color:var(--pb-control-text,#0f172a);padding:.45rem .6rem;padding-inline-start:1.9rem;font:inherit;font-size:.82rem}
.dark .pb-multi-search input{background:var(--pb-control-bg,#0f172a);color:var(--pb-control-text,#e2e8f0)}
.pb-multi-options{max-height:230px;overflow-y:auto;padding:.3rem}
.pb-multi-option{position:relative;display:flex;align-items:center;gap:.5rem;border-radius:7px;padding:.45rem .6rem;font-size:.84rem;color:var(--pb-dd-text,#0f172a);cursor:pointer;transition:background .12s ease}
.dark .pb-multi-option{color:var(--pb-dd-text,#e2e8f0)}
.pb-multi-option:hover{background:var(--pb-dd-hover,color-mix(in srgb,var(--pb-accent,#18b7a5) 12%,transparent))}
.pb-multi-option.is-blocked{opacity:.45;cursor:not-allowed}
.pb-multi-option input{flex:none;pointer-events:auto;accent-color:var(--pb-accent,#18b7a5)}
.pb-multi-option-label{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pb-multi-option:has(input:checked){background:color-mix(in srgb,var(--pb-accent,#18b7a5) 14%,transparent);font-weight:600}
.pb-multi-option-check{color:var(--pb-accent,#18b7a5);opacity:0;font-size:.78rem}
.pb-multi-option:has(input:checked) .pb-multi-option-check{opacity:1}
.pb-multi-empty{padding:.75rem .75rem;font-size:.78rem;color:#94a3b8;text-align:center}
.pb-multi-clear{display:block;width:100%;border-top:1px solid var(--pb-control-border,var(--pb-border,#e2e8f0));background:transparent;color:#e11d48;padding:.5rem;font-size:.78rem;cursor:pointer}
.pb-multi-clear:hover{background:rgba(225,29,72,.07)}
.pb-multi-empty{margin:0}
.pb-select option{background:var(--pb-dd-bg,#fff);color:var(--pb-dd-text,#0f172a)}
.dark .pb-select option{background:var(--pb-dd-bg,#0f172a);color:var(--pb-dd-text,#e2e8f0)}
.pb-file-zone{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.3rem;padding:1.5rem;border:1px dashed var(--pb-border,#cbd5e1);border-radius:10px;background:rgba(148,163,184,.06);text-align:center}
.pb-file-zone input[type=file]{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer}
.pb-file-item{display:flex;align-items:center;gap:.5rem;margin-top:.5rem;font-size:.78rem;border:1px solid var(--pb-border,#e2e8f0);border-radius:8px;padding:.4rem .6rem}
.pb-date{position:relative}
.pb-date-display{padding-inline-end:2.3rem;cursor:pointer}
.pb-date-icon{position:absolute;inset-inline-end:.65rem;top:50%;transform:translateY(-50%);color:#94a3b8;pointer-events:none}
.pb-date-panel{position:fixed;z-index:999999;background:var(--pb-dp-bg,#fff);border:1px solid var(--pb-dp-border,#e2e8f0);border-radius:var(--pb-dp-radius,12px);box-shadow:0 18px 45px -20px rgba(15,23,42,.4);padding:.75rem;font-size:.78rem;color:var(--pb-dp-text,#0f172a)}
.dark .pb-date-panel{background:var(--pb-dp-bg,#0f172a);border-color:var(--pb-dp-border,#334155);color:var(--pb-dp-text,#e2e8f0)}
.pb-date-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:.5rem;padding:.35rem .5rem;border-radius:8px;background:var(--pb-dp-header-bg,transparent);color:var(--pb-dp-header-text,inherit)}
.pb-date-head button,.pb-date-foot button{border:1px solid transparent;background:transparent;color:var(--pb-dp-nav,inherit);border-radius:8px;padding:.25rem .5rem;cursor:pointer}
.pb-date-head button:hover,.pb-date-foot button:hover{background:var(--pb-dp-hover-bg,rgba(24,183,165,.12))}
.pb-date-week,.pb-date-days{display:grid;grid-template-columns:repeat(7,1fr);gap:.15rem;text-align:center}
.pb-date-week{font-weight:700;color:var(--pb-dp-weekday,#64748b);margin-bottom:.25rem}
.pb-date-day{border:0;background:transparent;border-radius:8px;padding:.35rem 0;cursor:pointer;color:inherit}
.pb-date-day:hover{background:var(--pb-dp-hover-bg,rgba(24,183,165,.12))}
.pb-date-day.active{background:var(--pb-dp-selected-bg,#18b7a5);color:var(--pb-dp-selected-text,#fff)}
.pb-date-day.disabled{color:var(--pb-dp-disabled,#94a3b8);opacity:.6;cursor:not-allowed}
.pb-date-day.today{background:var(--pb-dp-today-bg,#f1f5f9)}
.pb-date-time{display:flex;align-items:center;gap:.5rem;margin-top:.6rem;padding-top:.6rem;border-top:1px solid var(--pb-time-border,#e2e8f0);color:var(--pb-time-text,inherit)}
.pb-date-time input{flex:1;background:var(--pb-time-input-bg,#f8fafc);color:var(--pb-time-input-text,#0f172a);border:1px solid var(--pb-time-border,#e2e8f0);border-radius:8px;padding:.35rem .5rem;font:inherit}
.pb-date-foot{display:flex;justify-content:flex-end;gap:.35rem;margin-top:.6rem;padding-top:.6rem;border-top:1px solid var(--pb-time-border,#e2e8f0)}
.pb-date-foot button{background:var(--pb-time-btn-bg,transparent);color:var(--pb-time-btn-text,inherit)}
.pb-submit{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;background:var(--pb-accent,#18b7a5);color:#fff;border:0;border-radius:9px;padding:.7rem 1.4rem;font-weight:700;font-size:.88rem;cursor:pointer;transition:filter .15s ease}
.pb-submit:hover{filter:brightness(.94)}
.pb-submit:disabled{opacity:.6;cursor:not-allowed}
.pb-form-field[data-field-type=hidden],.pb-form-field[data-field-type=honeypot]{position:absolute!important;width:1px!important;height:1px!important;overflow:hidden!important;clip:rect(0 0 0 0);white-space:nowrap}

.pb-form-field[data-radius-set] .pb-input,.pb-form-field[data-radius-set] .pb-textarea,.pb-form-field[data-radius-set] .pb-select,.pb-form-field[data-radius-set] .pb-multi-trigger{border-radius:var(--pb-control-radius,8px)}
.pb-form-field[data-font-set] .pb-input,.pb-form-field[data-font-set] .pb-textarea,.pb-form-field[data-font-set] .pb-select,.pb-form-field[data-font-set] .pb-multi-trigger,.pb-form-field[data-font-set] .pb-multi-search input{font-size:var(--pb-control-font,.85rem)}
.pb-form-field[data-border-set] .pb-input,.pb-form-field[data-border-set] .pb-textarea,.pb-form-field[data-border-set] .pb-select,.pb-form-field[data-border-set] .pb-multi-trigger,.pb-form-field[data-border-set] .pb-multi-search input{border-width:var(--pb-control-border-w,1px)}
@media(max-width:640px){.pb-multi-options{max-height:45vh}}
</style>
