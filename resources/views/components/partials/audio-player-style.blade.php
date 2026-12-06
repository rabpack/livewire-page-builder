<style data-page-builder-audio-player>
    {{-- Two colour pairs travel with the element (light + dark). `--pba-a` is
         the ACTIVE pair: it follows the light values by default and is
         re-pointed at the dark pair under `.dark`, so every rule below only
         ever mentions `--pba-a` / `--pba-a2`. The selector is `.dark .pba`
         (not `html.dark .pba`): the front site puts the class on `<body>`,
         the builder/admin put it on `<html>` — an ancestor selector matches
         both. --}}
    .pba{position:relative;background:transparent;color:#0f172a;user-select:none;-webkit-user-select:none;
        --pba-a:var(--pba-accent,#18b7a5);--pba-a2:var(--pba-accent-2,#0f3d6e)}
    .dark .pba{--pba-a:var(--pba-accent-dark,var(--pba-accent,#2dd4bf));--pba-a2:var(--pba-accent-2-dark,var(--pba-accent-2,#38bdf8))}
    .pba [hidden]{display:none!important}
    .pba .pba-card{position:relative;display:flex;flex-direction:column;gap:14px;padding:18px;border:1px solid #e2e8f0;border-radius:16px;background:#fff;box-shadow:0 10px 30px rgba(15,23,42,.08)}
    .pba .pba-head{display:flex;align-items:center;gap:14px}
    .pba .pba-cover-wrap{position:relative;flex:0 0 auto;width:104px;height:104px;border-radius:14px;overflow:hidden;background:#0f172a;box-shadow:0 8px 20px rgba(15,23,42,.25)}
    .pba .pba-cover{display:block;width:100%;height:100%;object-fit:cover}
    .pba .pba-meta{min-width:0;flex:1 1 auto}
    .pba .pba-title{margin:0;font-size:17px;font-weight:800;line-height:1.4;color:#0f172a;overflow:hidden;text-overflow:ellipsis;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}
    .pba .pba-sub{margin:4px 0 0;font-size:12.5px;color:#64748b;line-height:1.6;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .pba .pba-count{margin:8px 0 0;display:inline-flex;align-items:center;gap:6px;font-size:11.5px;font-weight:700;color:var(--pba-a);background:color-mix(in srgb,var(--pba-a) 12%,transparent);padding:3px 10px;border-radius:999px;width:max-content}
    .pba .pba-wave-wrap{position:relative;height:64px;border-radius:10px;overflow:hidden;background:color-mix(in srgb,var(--pba-a) 6%,#f1f5f9);cursor:pointer}
    .pba .pba-wave{display:block;width:100%;height:64px}
    .pba .pba-seek{padding:6px 0;cursor:pointer;touch-action:none}
    .pba .pba-seek-track{position:relative;height:6px;border-radius:999px;background:#e2e8f0;overflow:visible}
    .pba .pba-seek-buffer{position:absolute;inset-block:0;inset-inline-start:0;width:0;border-radius:999px;background:#cbd5e1}
    .pba .pba-seek-played{position:absolute;inset-block:0;inset-inline-start:0;width:0;border-radius:999px;background:linear-gradient(90deg,var(--pba-a),var(--pba-a2))}
    .pba .pba-seek-thumb{position:absolute;top:50%;inset-inline-end:-7px;width:14px;height:14px;border-radius:50%;background:#fff;border:3px solid var(--pba-a);transform:translateY(-50%);box-shadow:0 2px 6px rgba(15,23,42,.3);opacity:0;transition:opacity .15s}
    .pba .pba-seek:hover .pba-seek-thumb,.pba .pba-seek:focus-visible .pba-seek-thumb,.pba.is-seeking .pba-seek-thumb{opacity:1}
    .pba .pba-seek:focus-visible{outline:2px solid var(--pba-a);outline-offset:2px;border-radius:6px}

    {{-- Bar: `side` is first so RTL puts it on the right edge, `transport` is
         last so RTL puts it (and the play button) on the left edge. --}}
    .pba .pba-bar{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
    .pba .pba-side,.pba .pba-transport{display:flex;align-items:center;gap:6px;flex-wrap:wrap;flex:0 0 auto}
    .pba .pba-big{flex:0 0 auto;width:52px;height:52px;border-radius:50%;border:0;cursor:pointer;display:grid;place-items:center;font-size:19px;color:#fff;background:linear-gradient(135deg,var(--pba-a),var(--pba-a2));box-shadow:0 8px 18px color-mix(in srgb,var(--pba-a) 40%,transparent);transition:transform .15s,filter .15s}
    .pba .pba-big:hover{filter:brightness(1.08);transform:scale(1.04)}
    .pba .pba-big:active{transform:scale(.97)}
    .pba .pba-big:focus-visible{outline:2px solid var(--pba-a);outline-offset:3px}
    .pba .pba-now{flex:1 1 140px;min-width:0;display:flex;flex-direction:column;align-items:center;gap:2px;text-align:center}
    .pba .pba-now-title{font-size:13.5px;font-weight:700;color:#0f172a;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:100%}
    .pba .pba-time{font-size:12px;color:#64748b;font-variant-numeric:tabular-nums;display:flex;gap:4px}
    .pba .pba-time-sep{color:#cbd5e1}
    .pba .pba-btn{position:relative;display:inline-grid;place-items:center;min-width:38px;height:38px;padding:0 8px;border:0;border-radius:10px;background:transparent;color:#475569;cursor:pointer;font-size:15px;transition:background .15s,color .15s,transform .1s,opacity .15s}
    .pba .pba-btn:hover{background:color-mix(in srgb,var(--pba-a) 14%,transparent);color:var(--pba-a);opacity:1}
    .pba .pba-btn:active{transform:scale(.94)}
    .pba .pba-btn:focus-visible{outline:2px solid var(--pba-a);outline-offset:2px}
    .pba .pba-btn.is-active{color:var(--pba-a);background:color-mix(in srgb,var(--pba-a) 16%,transparent);opacity:1}
    .pba .pba-skip{font-size:13px}
    .pba .pba-skip-num{position:absolute;bottom:3px;inset-inline-end:2px;font-size:8.5px;font-weight:800;line-height:1;opacity:.75}

    {{-- Repeat is a three-state toggle (off / whole list / this episode) and
         is dimmed while off so the current state reads at a glance. --}}
    .pba .pba-repeat{opacity:.55}
    .pba .pba-repeat-badge{position:absolute;top:2px;inset-inline-end:3px;min-width:15px;height:15px;padding:0 3px;border-radius:999px;background:var(--pba-a);color:#fff;font-size:8.5px;font-weight:800;line-height:15px;text-align:center;pointer-events:none}

    {{-- Volume: the slider only exists while the group is hovered or
         focused, so the bar stays compact until the listener wants it. --}}
    .pba .pba-volume{display:flex;align-items:center;gap:4px}
    .pba .pba-vol{-webkit-appearance:none;appearance:none;width:0;min-width:0;height:5px;padding:0;border:0;border-radius:999px;background:#e2e8f0;cursor:pointer;direction:ltr;opacity:0;transition:width .18s ease,opacity .15s ease}
    .pba .pba-volume:hover .pba-vol,.pba .pba-volume:focus-within .pba-vol{width:84px;opacity:1}
    .pba .pba-vol::-webkit-slider-thumb{-webkit-appearance:none;appearance:none;width:13px;height:13px;border-radius:50%;background:var(--pba-a);border:2px solid #fff;box-shadow:0 1px 4px rgba(15,23,42,.35);cursor:pointer}
    .pba .pba-vol::-moz-range-thumb{width:13px;height:13px;border-radius:50%;background:var(--pba-a);border:2px solid #fff;cursor:pointer}
    .pba .pba-vol:focus-visible{outline:2px solid var(--pba-a);outline-offset:3px;border-radius:999px}
    {{-- Touch devices have no hover: keep the slider permanently open. --}}
    @media (hover:none){.pba .pba-vol{width:64px;opacity:1}}
    .pba .pba-speed-wrap{position:relative}
    .pba .pba-speed-btn span{font-size:12px;font-weight:800;letter-spacing:.02em}
    .pba .pba-speed{position:absolute;bottom:calc(100% + 8px);inset-inline-end:0;z-index:6;display:flex;flex-direction:column;min-width:96px;padding:6px;border-radius:12px;background:#fff;border:1px solid #e2e8f0;box-shadow:0 14px 30px rgba(15,23,42,.18)}
    .pba .pba-speed button{border:0;background:transparent;text-align:start;padding:7px 10px;border-radius:8px;font-size:12.5px;font-weight:700;color:#475569;cursor:pointer;direction:ltr}
    .pba .pba-speed button:hover{background:#f1f5f9;color:#0f172a}
    .pba .pba-speed button.is-active{background:color-mix(in srgb,var(--pba-a) 16%,transparent);color:var(--pba-a)}
    .pba .pba-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:6px;max-height:270px;overflow-y:auto;scrollbar-width:thin}
    .pba .pba-item{display:flex;align-items:center;gap:10px;width:100%;text-align:start;border:1px solid transparent;background:#f8fafc;border-radius:12px;padding:9px 12px;cursor:pointer;transition:background .15s,border-color .15s}
    .pba .pba-item:hover{background:#f1f5f9}
    .pba .pba-item:focus-visible{outline:2px solid var(--pba-a);outline-offset:1px}
    .pba .pba-item[aria-current="true"]{border-color:color-mix(in srgb,var(--pba-a) 45%,transparent);background:color-mix(in srgb,var(--pba-a) 10%,transparent)}
    .pba .pba-item-num{flex:0 0 auto;width:26px;height:26px;border-radius:50%;display:grid;place-items:center;font-size:11px;font-weight:800;color:#64748b;background:#e2e8f0}
    .pba .pba-item[aria-current="true"] .pba-item-num{background:var(--pba-a);color:#fff}
    .pba .pba-item-text{flex:1 1 auto;min-width:0;display:flex;flex-direction:column;gap:2px}
    .pba .pba-item-title{font-size:13px;font-weight:700;color:#0f172a;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .pba .pba-item-summary{font-size:11.5px;color:#64748b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .pba .pba-item-time{flex:0 0 auto;font-size:11.5px;color:#64748b;font-variant-numeric:tabular-nums}
    .pba .pba-item.is-playing .pba-item-title{color:var(--pba-a)}
    .pba .pba-error{display:flex;align-items:center;gap:8px;padding:10px 12px;border-radius:10px;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;font-size:12.5px;font-weight:700}
    .pba audio.pba-el{display:block;width:100%;margin-top:4px}
    .pba[data-pba-ui="1"] audio.pba-el{display:none}
    .pba[data-pba-ui="0"] .pba-card{display:none}
    @media (max-width:640px){
        .pba .pba-card{padding:14px;gap:12px}
        .pba .pba-cover-wrap{width:76px;height:76px}
        .pba .pba-title{font-size:15px}
        .pba .pba-bar{gap:8px}
        .pba .pba-now{flex-basis:100%;order:3}
        .pba .pba-list{max-height:220px}
        {{-- The transport row (2 skips + mute + volume + prev/next + the big
             play button) measured 340px against 314px of room on a 390px
             phone and could not shrink (`flex:0 0 auto`), so it pushed the
             whole bar sideways. Tighten every control instead of letting it
             overflow; the volume slider is already open on touch devices. --}}
        .pba .pba-transport{gap:4px;flex:1 1 auto;justify-content:center}
        .pba .pba-side{gap:4px}
        .pba .pba-btn{min-width:34px;height:34px;padding:0 5px}
        .pba .pba-big{width:46px;height:46px;font-size:17px}
        .pba .pba-vol{width:52px;opacity:1}
    }

    {{-- Dark theme: surfaces only — every accent already comes from
         `--pba-a`, which points at the dark pair on this side. --}}
    .dark .pba .pba-card{background:#0f172a;border-color:#1e293b;box-shadow:0 10px 30px rgba(0,0,0,.45)}
    .dark .pba .pba-title,.dark .pba .pba-now-title{color:#f1f5f9}
    .dark .pba .pba-sub,.dark .pba .pba-time,.dark .pba .pba-item-summary,.dark .pba .pba-item-time{color:#94a3b8}
    .dark .pba .pba-btn{color:#94a3b8}
    .dark .pba .pba-seek-track{background:#1e293b}
    .dark .pba .pba-seek-buffer{background:#334155}
    .dark .pba .pba-vol{background:#1e293b}
    .dark .pba .pba-item{background:#111c31}
    .dark .pba .pba-item:hover{background:#16233c}
    .dark .pba .pba-item-num{background:#1e293b;color:#94a3b8}
    .dark .pba .pba-item-title{color:#e2e8f0}
    .dark .pba .pba-speed{background:#0f172a;border-color:#1e293b}
    .dark .pba .pba-speed button{color:#94a3b8}
    .dark .pba .pba-speed button:hover{background:#1e293b;color:#f1f5f9}
    .dark .pba .pba-wave-wrap{background:#111c31}
    .dark .pba .pba-count{background:color-mix(in srgb,var(--pba-a) 18%,transparent)}
    .dark .pba audio.pba-el{filter:invert(.9) hue-rotate(180deg)}
    @media (prefers-reduced-motion:reduce){
        .pba *{transition:none!important;animation:none!important}
    }
    {{-- Per-device part hiding: tablet/phone only, plus the previewed device's
         list for the builder (rendered at desktop width, where the queries
         never fire). Keys are validated against the fixed selector list. --}}
    {!! $partVisibility->css($hideLists, $partSelectors, 'data-pba') !!}
    {!! $partVisibility->previewCss($hidePreview, $partSelectors, 'data-pba') !!}
</style>
