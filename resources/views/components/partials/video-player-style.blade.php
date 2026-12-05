        <style data-page-builder-video-player>
            .pbv{position:relative;background:#000;color:#fff;cursor:pointer;user-select:none;-webkit-user-select:none}
            .pbv [hidden]{display:none!important}
            .pbv .pbv-frame{position:relative;overflow:hidden;width:100%;height:100%;background:#000;outline:none}
            .pbv .pbv-frame:focus-visible{outline:2px solid var(--pbv-accent,#9333ea);outline-offset:-2px}
            .pbv video.pbv-el{display:block;width:100%;height:100%;object-fit:cover;background:#000}
            .pbv video.pbv-el::cue{background:rgba(0,0,0,.72);color:#fff;font-size:.9em}
            .pbv[data-pb-ui="1"] video.pbv-el::-webkit-media-controls{display:none!important}
            /* Watermark: a label that travels inside the frame, under the chrome. */
            .pbv .pbv-watermark{position:absolute;inset:0;z-index:2;width:100%;height:100%;pointer-events:none;touch-action:none}
            /* Buffering: three bouncing dots over a blurred black veil. */
            .pbv .pbv-spinner{position:absolute;inset:0;z-index:5;display:none;align-items:center;justify-content:center;gap:8px;
                background:rgba(0,0,0,.7);backdrop-filter:blur(4px);pointer-events:none}
            .pbv.pbv-loading .pbv-spinner{display:flex}
            .pbv .pbv-spinner span{width:12px;height:12px;border-radius:9999px;background:#fff;animation:pbv-bounce 1s ease-in-out infinite}
            .pbv .pbv-spinner span:nth-child(2){animation-delay:.16s}
            .pbv .pbv-spinner span:nth-child(3){animation-delay:.32s}
            @keyframes pbv-bounce{0%,100%{transform:translateY(0);opacity:.65}50%{transform:translateY(-14px);opacity:1}}
            /* Skip feedback (+10s / -10s) on double-click or buttons. */
            .pbv .pbv-flash{position:absolute;top:50%;left:50%;z-index:7;transform:translate(-50%,-50%);padding:14px 26px;border-radius:9999px;
                background:rgba(0,0,0,.72);backdrop-filter:blur(6px);font-size:26px;font-weight:800;pointer-events:none;opacity:0;
                font-variant-numeric:tabular-nums;direction:ltr}
            .pbv .pbv-flash.pbv-flash-show{animation:pbv-flash .7s ease}
            @keyframes pbv-flash{0%{opacity:0;transform:translate(-50%,-50%) scale(.8)}25%{opacity:1;transform:translate(-50%,-50%) scale(1.05)}100%{opacity:0;transform:translate(-50%,-50%) scale(1)}}
            /* Playback failure: a Persian message instead of a black frame. */
            .pbv .pbv-error{position:absolute;inset:auto 16px 76px;z-index:8;display:flex;align-items:center;gap:8px;padding:10px 14px;
                border-radius:10px;background:rgba(127,29,29,.92);color:#fee2e2;font-size:13px;line-height:1.7;box-shadow:0 10px 30px rgba(0,0,0,.45)}
            /* Center play: the purple→blue gradient bubble of the site player. */
            .pbv .pbv-center{position:absolute;inset:0;z-index:4;display:flex;align-items:center;justify-content:center;pointer-events:none}
            .pbv.is-playing .pbv-center,.pbv.pbv-loading .pbv-center{display:none}
            .pbv .pbv-big{pointer-events:auto;display:flex;align-items:center;justify-content:center;width:80px;height:80px;border:0;
                border-radius:9999px;background:linear-gradient(135deg,var(--pbv-accent,#9333ea),var(--pbv-accent-2,#2563eb));
                color:#fff;font-size:30px;box-shadow:0 10px 30px rgba(0,0,0,.45);transition:transform .3s ease,filter .3s ease;cursor:pointer}
            .pbv .pbv-big i{margin-left:4px;transition:margin .3s ease}
            .pbv .pbv-big:hover{transform:scale(1.1);filter:brightness(1.15)}
            .pbv .pbv-big:hover i{margin-left:0}
            @media (min-width:1024px){.pbv .pbv-big{width:96px;height:96px;font-size:36px}}
            /* Chrome: progress above a bottom bar, exactly like the site player. */
            .pbv .pbv-ui{position:absolute;left:0;right:0;bottom:0;z-index:6;opacity:1;transition:opacity .3s ease;user-select:none;-webkit-user-select:none}
            .pbv.pbv-idle .pbv-ui{opacity:0;pointer-events:none}
            .pbv .pbv-seek{display:flex;align-items:center;height:22px;padding:0 16px 4px;cursor:pointer;touch-action:none;direction:ltr}
            .pbv .pbv-seek-track{position:relative;width:100%;height:4px;border-radius:9999px;background:rgba(255,255,255,.25);transition:height .15s ease}
            .pbv .pbv-seek:hover .pbv-seek-track,.pbv .pbv-seek:focus-visible .pbv-seek-track{height:6px}
            .pbv .pbv-seek-buffer{position:absolute;top:0;bottom:0;left:0;width:0;border-radius:inherit;background:rgba(255,255,255,.3);z-index:0}
            .pbv .pbv-seek-played{position:absolute;top:0;bottom:0;left:0;width:0;border-radius:inherit;
                background:linear-gradient(to right,var(--pbv-accent,#9333ea),var(--pbv-accent-2,#2563eb));z-index:1}
            .pbv .pbv-seek-thumb{position:absolute;right:-6px;top:50%;width:12px;height:12px;border-radius:9999px;background:#fff;
                transform:translateY(-50%) scale(0);transition:transform .15s ease;z-index:2}
            .pbv .pbv-seek.is-dragging .pbv-seek-thumb{transform:translateY(-50%) scale(1)}
            .pbv .pbv-bar{display:flex;flex-direction:row-reverse;align-items:center;justify-content:space-between;gap:8px;
                padding:6px 16px 16px;background:linear-gradient(to top,rgba(0,0,0,.9),rgba(0,0,0,.6) 60%,rgba(0,0,0,0));font-size:14px}
            .pbv .pbv-group{display:flex;flex-direction:row-reverse;align-items:center;gap:4px}
            .pbv .pbv-spacer{flex:1}
            .pbv .pbv-btn{display:inline-flex;align-items:center;justify-content:center;min-width:36px;height:36px;border:0;border-radius:8px;
                background:transparent;color:#fff;font-size:18px;cursor:pointer;transition:background .15s ease;position:relative}
            .pbv .pbv-btn:hover{background:rgba(255,255,255,.12)}
            .pbv .pbv-btn:active{transform:scale(.94)}
            .pbv .pbv-btn:focus-visible{outline:2px solid var(--pbv-accent,#9333ea);outline-offset:1px}
            .pbv .pbv-skip{gap:2px;padding:0 6px}
            .pbv .pbv-skip-num{font-size:9px;font-weight:800;letter-spacing:-.5px;transform:translateY(1px)}
            .pbv .pbv-time{margin:0 8px;font-size:14px;font-variant-numeric:tabular-nums;white-space:nowrap;color:rgba(255,255,255,.92)}
            .pbv .pbv-time-sep{margin:0 6px;opacity:.6}
            /* Volume: icon on the LEFT, slider on its RIGHT, revealed on hover
               or focus like YouTube. `dir=ltr` stays pinned — an RTL range
               input is mirrored, so the slider would run backwards. */
            .pbv .pbv-volume{display:flex;flex-direction:row;align-items:center;gap:4px}
            .pbv .pbv-vol{width:0;max-width:0;height:4px;margin:0;opacity:0;accent-color:#fff;cursor:pointer;direction:ltr;
                transition:width .18s ease,max-width .18s ease,opacity .18s ease}
            .pbv .pbv-volume:hover .pbv-vol,.pbv .pbv-volume:focus-within .pbv-vol{width:80px;max-width:80px;opacity:1}
            .pbv .pbv-settings-wrap{position:relative}
            /* Settings gear: a modern RTL panel — rows open sub-views whose
               options are right-aligned and highlight the active choice. */
            .pbv .pbv-settings{position:absolute;bottom:48px;right:0;width:252px;padding:8px;border-radius:14px;
                background:rgba(15,17,21,.97);backdrop-filter:blur(12px);box-shadow:0 18px 44px rgba(0,0,0,.6);z-index:7;
                border:1px solid rgba(255,255,255,.1);direction:rtl}
            .pbv .pbv-settings>div{display:flex;flex-direction:column;gap:2px}
            .pbv .pbv-settings [data-pbv-settings-row]{display:flex;align-items:center;justify-content:space-between;gap:8px;
                width:100%;padding:10px;border:0;border-radius:10px;background:transparent;color:#e8edf5;font-size:13px;text-align:start;
                cursor:pointer;transition:background .12s ease}
            .pbv .pbv-settings [data-pbv-settings-row]:hover{background:rgba(255,255,255,.09)}
            .pbv .pbv-settings-label{display:flex;align-items:center;gap:8px}
            .pbv .pbv-settings-label i{width:16px;text-align:center;color:#9aa7bd}
            .pbv .pbv-settings-value{color:#9aa7bd;font-size:12px}
            .pbv .pbv-settings [data-pbv-settings-view] button:not([data-pbv-settings-back]){display:flex;align-items:center;
                width:100%;padding:8px 10px;border:0;border-radius:8px;background:transparent;color:#e8edf5;font-size:13px;
                text-align:start;cursor:pointer;transition:background .12s ease}
            .pbv .pbv-settings [data-pbv-settings-view] button:not([data-pbv-settings-back]):hover{background:rgba(255,255,255,.1)}
            .pbv .pbv-settings [data-pbv-settings-view] button.is-active{background:rgba(255,255,255,.16);font-weight:700;color:#fff}
            .pbv .pbv-settings [data-pbv-settings-view] button[data-pbv-settings-back]{display:flex;align-items:center;gap:8px;
                width:100%;padding:8px 10px 10px;border:0;border-bottom:1px solid rgba(255,255,255,.1);border-radius:0;
                background:transparent;color:#cbd5e1;font-size:13px;font-weight:700;text-align:start;cursor:pointer;
                margin-bottom:4px;transition:background .12s ease}
            .pbv .pbv-settings [data-pbv-settings-view] button[data-pbv-settings-back]:hover{background:rgba(255,255,255,.08)}
            /* Ad layer: covers the frame while a pre-roll / mid-roll runs, with
               its own badge, countdown and skip button. */
            .pbv .pbv-ad{position:absolute;inset:0;z-index:9;display:flex;align-items:center;justify-content:center;background:#000}
            .pbv .pbv-ad-video{display:block;width:100%;height:100%;object-fit:contain;background:#000}
            .pbv .pbv-ad-top{position:absolute;top:14px;inset-inline-start:14px;display:flex;align-items:center;gap:8px;
                max-width:calc(100% - 28px)}
            .pbv .pbv-ad-badge{display:flex;align-items:center;gap:6px;padding:5px 12px;border-radius:9999px;
                background:rgba(0,0,0,.72);border:1px solid rgba(255,255,255,.18);backdrop-filter:blur(6px);
                font-size:12px;font-weight:700;color:#fff;white-space:nowrap}
            .pbv .pbv-ad-title{padding:5px 12px;border-radius:9999px;background:rgba(0,0,0,.55);font-size:12px;color:#e2e8f0;
                overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
            .pbv .pbv-ad-skip{position:absolute;inset-inline-end:14px;bottom:14px;display:flex;align-items:center;gap:8px}
            .pbv .pbv-ad-count{min-width:36px;height:36px;display:flex;align-items:center;justify-content:center;padding:0 8px;
                border-radius:8px;background:rgba(0,0,0,.72);border:1px solid rgba(255,255,255,.2);color:#fff;font-size:13px;
                font-weight:700;font-variant-numeric:tabular-nums}
            .pbv .pbv-ad-skip-btn{padding:9px 16px;border:1px solid rgba(255,255,255,.35);border-radius:8px;
                background:rgba(255,255,255,.92);color:#0f172a;font-size:13px;font-weight:700;cursor:pointer;
                transition:background .15s ease,transform .15s ease}
            .pbv .pbv-ad-skip-btn:hover{background:#fff;transform:translateY(-1px)}
            .pbv.pbv-ad-active .pbv-center,.pbv.pbv-ad-active .pbv-ui{display:none}
            /* Volume HUD (top of the frame, like the site player). */
            .pbv .pbv-hud{position:absolute;top:16px;right:16px;z-index:7;pointer-events:none}
            .pbv .pbv-hud-pill{display:flex;align-items:center;gap:8px;padding:8px 16px;border-radius:9999px;
                background:rgba(0,0,0,.7);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.1);box-shadow:0 10px 25px rgba(0,0,0,.5)}
            .pbv .pbv-hud-pill i{font-size:12px}
            .pbv .pbv-hud-pill span{font-size:12px;font-weight:600;font-variant-numeric:tabular-nums}
            .pbv .pbv-hud-track{position:relative;width:96px;height:6px;border-radius:9999px;background:rgba(255,255,255,.2);overflow:hidden}
            .pbv .pbv-hud-track span{position:absolute;top:0;bottom:0;left:0;background:#fff}
            /* Theater mode: the whole row becomes the stage (outside the builder). */
            .pbv.is-theater{aspect-ratio:auto!important;width:100vw;margin-inline:calc(50% - 50vw);z-index:30;border-block:1px solid rgba(255,255,255,.08)}
            .pbv.is-theater .pbv-frame{height:min(86vh,calc(100vw * 0.5625))}
            .pbv.is-theater video.pbv-el{object-fit:contain}
            .pbv:fullscreen{background:#000}
            .pbv:fullscreen .pbv-frame{height:100%;aspect-ratio:auto!important}
            @media (max-width:639px){.pbv .pbv-time{display:none}}
            @media (max-width:1023px){.pbv .pbv-vol{display:none}}
            @media (prefers-reduced-motion:reduce){.pbv *{transition:none!important;animation:none!important}}
            {{-- Per-device part hiding: the ticked parts of the tablet/mobile
                 override, and the previewed device's list for the builder
                 (which renders at desktop width, where the queries never
                 fire). Values are validated against the fixed key list. --}}
            {!! $partVisibility->css($hideLists, $partSelectors, 'data-pbv') !!}
            {!! $partVisibility->previewCss($hidePreview, $partSelectors, 'data-pbv') !!}
        </style>
