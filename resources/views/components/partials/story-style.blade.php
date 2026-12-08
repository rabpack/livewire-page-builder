@php
    $u = fn (string $key, string $default) => preg_replace('/[^#a-zA-Z0-9,.\-()% ]/', '', (string) $setting($key, $default));
    $n = fn (string $key, float $default) => (float) $setting($key, $default);

    // Every colour ships as a light/dark pair; the dark half is emitted as an
    // overriding block so one stylesheet serves both themes.
    $pairs = [
        '--pbst-surface' => 'surface', '--pbst-text' => 'text_color',
        '--pbst-accent' => 'accent', '--pbst-accent2' => 'accent2',
        '--pbst-seen' => 'ring_seen', '--pbst-overlay' => 'overlay_color',
        '--pbst-progress' => 'progress_color',
        '--pbst-ctlbg' => 'control_bg', '--pbst-ctlfg' => 'control_fg',
    ];
    $darkRules = '';
    foreach ($pairs as $var => $key) {
        $darkRules .= $var.'-dark:'.$u($key.'_dark', $defaults[$key]).';';
    }
@endphp
<style>
.{{ $root }}{--pbst-surface:{{ $u('surface', $defaults['surface']) }};
--pbst-text:{{ $u('text_color', $defaults['text_color']) }};
--pbst-accent:{{ $u('accent', $defaults['accent']) }};
--pbst-accent2:{{ $u('accent2', $defaults['accent2']) }};
--pbst-seen:{{ $u('ring_seen', $defaults['ring_seen']) }};
--pbst-overlay:{{ $u('overlay_color', $defaults['overlay_color']) }};
--pbst-progress:{{ $u('progress_color', $defaults['progress_color']) }};
--pbst-ctlbg:{{ $u('control_bg', $defaults['control_bg']) }};
--pbst-ctlfg:{{ $u('control_fg', $defaults['control_fg']) }};
{{ $darkRules }}
--pbst-track:color-mix(in srgb,var(--pbst-progress) 30%,transparent);
--pbst-overlay-o:{{ max(0, min(100, $n('overlay_opacity', 80))) / 100 }};
--pbst-size:{{ max(40, min(200, $n('circle_size', 72))) }}px;
--pbst-ringw:{{ max(0, min(12, $n('ring_width', 3))) }}px;
--pbst-gap:{{ max(0, min(80, $n('gap', 16))) }}px;
--pbst-labelsize:{{ max(8, min(24, $n('label_size', 12))) }}px;
--pbst-iconsize:{{ max(10, min(36, $n('icon_size', 16))) }}px;
--pbst-barh:{{ max(1, min(12, $n('progress_height', 3))) }}px}
.dark .{{ $root }}{--pbst-surface:var(--pbst-surface-dark);--pbst-text:var(--pbst-text-dark);
--pbst-accent:var(--pbst-accent-dark);--pbst-accent2:var(--pbst-accent2-dark);
--pbst-seen:var(--pbst-seen-dark);--pbst-overlay:var(--pbst-overlay-dark);
--pbst-progress:var(--pbst-progress-dark);--pbst-ctlbg:var(--pbst-ctlbg-dark);
--pbst-ctlfg:var(--pbst-ctlfg-dark)}
.{{ $root }}{display:block;background:var(--pbst-surface);color:var(--pbst-text);
font-family:inherit;line-height:1.6;transition:background .2s,color .2s}
.{{ $root }} *{box-sizing:border-box}
.pb-story-heading{margin:0;padding:16px 16px 0;font-size:18px;font-weight:700;line-height:1.5;
color:var(--pbst-text)}

/* ——— the circle row ——— */
.pbst-strip{display:flex;flex-wrap:wrap;align-items:flex-start;padding:16px 8px;gap:var(--pbst-gap)}
.pbst-strip[data-pbst-align="center"]{justify-content:center}
.pbst-strip[data-pbst-align="start"]{justify-content:flex-start}
.pbst-strip[data-pbst-align="end"]{justify-content:flex-end}
.pbst-item{position:relative;flex:0 0 auto;margin:0;padding:0;border:0;background:none;
cursor:pointer;font:inherit;color:inherit;-webkit-tap-highlight-color:transparent}
.pbst-ring{position:relative;display:flex;align-items:center;justify-content:center;
width:calc(var(--pbst-size) + var(--pbst-ringw) * 2);height:calc(var(--pbst-size) + var(--pbst-ringw) * 2);
border-radius:50%;padding:var(--pbst-ringw);
background:conic-gradient(from 210deg,var(--pbst-accent),var(--pbst-accent2),var(--pbst-accent));
transition:transform .2s ease,box-shadow .2s ease}
.pbst-item[data-pbst-seen="1"] .pbst-ring{background:var(--pbst-seen)}
.pbst-item:hover .pbst-ring,.pbst-item:focus-visible .pbst-ring{transform:scale(1.06)}
.pbst-item:focus-visible{outline:none}
.pbst-item:focus-visible .pbst-ring{box-shadow:0 0 0 3px var(--pbst-accent2)}
.pbst-thumb{position:relative;width:var(--pbst-size);height:var(--pbst-size);border-radius:50%;
overflow:hidden;background:var(--pbst-ctlbg);display:block}
.pbst-thumb img,.pbst-thumb video{width:100%;height:100%;object-fit:cover;display:block}
.pbst-fallback{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;
font-size:calc(var(--pbst-size) / 3);color:var(--pbst-ctlfg);background:var(--pbst-ctlbg)}
/* The placeholder must step aside the moment the real media has loaded —
   it is absolutely positioned, so it would otherwise cover the picture. */
.pbst-thumb[data-pbst-loaded="1"] .pbst-fallback{display:none}
/* Videos keep a translucent play badge over their first frame. */
.pbst-play{position:absolute;inset:0;display:none;align-items:center;justify-content:center;
pointer-events:none;border-radius:50%;color:#fff;font-size:calc(var(--pbst-size) / 4);
background:rgba(15,23,42,.35);text-shadow:0 2px 8px rgba(0,0,0,.5)}
.pbst-item[data-pbst-type="video"] .pbst-thumb[data-pbst-loaded="1"] .pbst-play{display:flex}
.pbst-label{display:block;margin-top:8px;max-width:calc(var(--pbst-size) + var(--pbst-ringw) * 2);
font-size:var(--pbst-labelsize);line-height:1.4;color:var(--pbst-text);text-align:center;
overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pbst-empty{display:flex;align-items:center;justify-content:center;min-height:120px;margin:16px;
padding:24px;border:2px dashed currentColor;border-radius:14px;opacity:.55;font-size:14px;text-align:center}

/* ——— viewer ——— */
.pbst-viewer{position:fixed;inset:0;z-index:9999;display:flex;align-items:center;justify-content:center;
backdrop-filter:blur(6px);opacity:0;pointer-events:none;transition:opacity .25s ease}
.pbst-viewer::before{content:'';position:absolute;inset:0;background:var(--pbst-overlay);
opacity:var(--pbst-overlay-o)}
.pbst-viewer.pbst-open{opacity:1;pointer-events:auto}
.pbst-stage{position:relative;z-index:1;display:flex;flex-direction:column;
width:min(430px,94vw);height:min(86vh,780px);border-radius:18px;overflow:hidden;
background:var(--pbst-overlay);color:#fff;box-shadow:0 30px 80px rgba(0,0,0,.5);
transform:scale(.94);transition:transform .25s ease}
.pbst-open .pbst-stage{transform:scale(1)}
.pbst-bars{position:absolute;top:0;inset-inline:0;z-index:3;display:flex;gap:4px;padding:10px 10px 0}
.pbst-viewer[data-pbst-progress="0"] .pbst-bars{display:none}
.pbst-bar{position:relative;flex:1;height:var(--pbst-barh);border-radius:99px;overflow:hidden;
background:var(--pbst-track);border:0;padding:0;cursor:pointer}
.pbst-fill{position:absolute;inset-block:0;inset-inline-start:0;width:0;border-radius:99px;
background:var(--pbst-progress);pointer-events:none;transition:width .12s linear}
.pbst-media{position:relative;flex:1;min-height:0;overflow:hidden;
display:flex;align-items:center;justify-content:center}
.pbst-media img,.pbst-media video{width:100%;height:100%;object-fit:contain;display:block}
.pbst-media-fb{display:flex;flex-direction:column;align-items:center;gap:10px;color:#94a3b8;font-size:14px}
.pbst-media-fb i{font-size:44px}
.pbst-scrim{position:absolute;top:0;inset-inline:0;z-index:2;display:flex;justify-content:flex-end;
padding:34px 14px 26px;background:linear-gradient(to bottom,rgba(0,0,0,.7),transparent);pointer-events:none}
.pbst-viewer[data-pbst-counter="0"] .pbst-scrim{display:none}
.pbst-chip{display:inline-flex;align-items:center;padding:5px 12px;border-radius:99px;
background:var(--pbst-ctlbg);color:var(--pbst-ctlfg);font-size:13px;font-weight:700;
font-variant-numeric:tabular-nums}
.pbst-cap{position:absolute;bottom:0;inset-inline:0;z-index:3;padding:30px 16px 16px;
background:linear-gradient(to top,rgba(0,0,0,.72),transparent)}
.pbst-cap[data-pbst-cap="0"]{display:none}
.pbst-cap-row{display:flex;align-items:center;gap:12px;justify-content:space-between}
.pbst-cap b{font-size:15px;font-weight:700;color:#fff;min-width:0;overflow:hidden;
text-overflow:ellipsis;white-space:nowrap}
.pbst-visit{flex:0 0 auto;padding:8px 16px;border:0;border-radius:99px;cursor:pointer;
font:inherit;font-size:13px;font-weight:700;background:var(--pbst-accent);color:#fff;
transition:filter .2s}
.pbst-visit:hover{filter:brightness(1.1)}
.pbst-ctl{position:absolute;z-index:4;display:flex;align-items:center;justify-content:center;
border:0;cursor:pointer;background:var(--pbst-ctlbg);color:var(--pbst-ctlfg);
font-size:var(--pbst-iconsize);transition:filter .2s,opacity .2s}
.pbst-ctl:hover{filter:brightness(.92)}
.pbst-close{top:10px;inset-inline-end:10px;width:38px;height:38px;border-radius:50%}
.pbst-viewer[data-pbst-close="0"] .pbst-close{display:none}
.pbst-mute{bottom:16px;inset-inline-end:16px;width:40px;height:40px;border-radius:50%}
.pbst-viewer[data-pbst-mute="0"] .pbst-mute{display:none}
.pbst-viewer[data-pbst-hasvideo="0"] .pbst-mute{display:none}
.pbst-arrow{top:50%;width:42px;height:42px;border-radius:50%;transform:translateY(-50%);
background:rgba(0,0,0,.5);color:#fff}
.pbst-arrow:hover{background:rgba(0,0,0,.75);filter:none}
.pbst-prev{inset-inline-start:8px}
.pbst-next{inset-inline-end:8px}
.pbst-viewer[data-pbst-arrows="0"] .pbst-arrow,.pbst-viewer[data-pbst-single="1"] .pbst-arrow{display:none}
.pbst-pause{position:absolute;inset:0;z-index:1;display:flex;align-items:center;justify-content:center;
color:#fff;font-size:56px;opacity:0;pointer-events:none;transition:opacity .2s;
text-shadow:0 4px 18px rgba(0,0,0,.6)}
.pbst-pause.pbst-show{opacity:.92}
@media (prefers-reduced-motion:reduce){
.{{ $root }} .pbst-viewer,.{{ $root }} .pbst-stage,.{{ $root }} .pbst-ring,.{{ $root }} .pbst-fill{transition:none}
}
@media (max-width:640px){
.{{ $root }} .pbst-strip{padding:14px 4px;gap:calc(var(--pbst-gap) * .75)}
.{{ $root }} .pbst-stage{width:100vw;height:100dvh;border-radius:0}
.{{ $root }} .pbst-arrow{display:none}
.{{ $root }} .pbst-mute{bottom:20px;inset-inline-end:20px;width:44px;height:44px}
.{{ $root }} .pbst-close{width:40px;height:40px}
}
</style>
