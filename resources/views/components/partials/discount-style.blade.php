{{-- استایل مشترک بنر تخفیف، شمارش معکوس و حالت محو کارتها.
     همه رنگ‌ها و اندازه‌ها از متغیرهای CSS می‌آیند که در لحظه رندر
     روی همان المان تنظیم می‌شوند، پس کاربر بدون کد همه چیز را عوض می‌کند. --}}
<style>
    /* ── جایگاه‌ها ─────────────────────────────────────────────── */
    .pb-pos-overlay{position:absolute;z-index:5;max-width:calc(100% - 24px)}
    .pb-cd.pb-pos-overlay{position:absolute;z-index:6}

    /* ── سه فاز: قبل از شروع / در جریان / پایان یافته ───────────
       «~» یعنی فازهای چندتایی مثل «active ended» هم پذیرفته می‌شوند. */
    .pb-special-slider[data-phase="before"] .pb-dynamic-slider-card{filter:blur(var(--pb-blur,12px))}
    .pb-special-slider:not([data-phase="before"]) .pb-dynamic-slider-card{filter:none}
    .pb-special-slider[data-phase="before"][data-editable="0"] .pb-dynamic-slider-card{pointer-events:none}
    .pb-special-slider[data-phase="before"] [data-phase-state]:not([data-phase-state~="before"]){display:none!important}
    .pb-special-slider[data-phase="active"] [data-phase-state]:not([data-phase-state~="active"]){display:none!important}
    .pb-special-slider[data-phase="ended"] [data-phase-state]:not([data-phase-state~="ended"]){display:none!important}

    /* ── بنر تخفیف ────────────────────────────────────────────── */
    .pb-promo{position:relative;display:block;overflow:hidden;border-radius:var(--bn-radius,16px);
        padding:var(--bn-pad,16px);color:var(--bn-text,#fff);font-size:var(--bn-font,15px);
        background:var(--bn-bg,#18181b);width:var(--bn-w,auto);min-height:var(--bn-h,auto);
        box-shadow:0 20px 45px -28px rgb(0 0 0/.85);text-decoration:none;isolation:isolate}
    .pb-promo.pb-promo-gradient{background:linear-gradient(115deg,var(--bn-bg,#18181b),var(--bn-bg2,#4a044e));
        background-size:200% 100%;animation:pbBnPan 16s ease-in-out infinite}
    .pb-special-slider[data-phase="ended"] .pb-promo{filter:grayscale(.7);opacity:.78}
    .pb-bn-bg{position:absolute;inset:0;background-size:cover;background-position:center;opacity:.34;z-index:0}
    .pb-bn-main{position:relative;z-index:1}
    .pb-bn-row{display:flex;align-items:center;gap:.875rem;flex-wrap:wrap}
    .pb-bn-icon{display:grid;place-items:center;flex:none;width:2.6rem;height:2.6rem;border-radius:.8rem;
        background:rgb(255 255 255/.14);border:1px solid rgb(255 255 255/.24);color:var(--bn-accent,#fde047);font-size:1.1rem}
    .pb-bn-copy{min-width:0;flex:1 1 12rem}
    .pb-bn-title{font-size:1em;font-weight:800;line-height:1.6;margin:0}
    .pb-bn-text{font-size:.82em;font-weight:500;line-height:1.8;margin:.15rem 0 0;color:rgb(255 255 255/.78)}
    .pb-bn-badge{flex:none;border-radius:999px;background:var(--bn-accent,#fde047);color:#4a044e;
        font-size:.82em;font-weight:900;padding:.38rem .85rem;box-shadow:0 8px 18px -10px rgb(0 0 0/.7)}
    .pb-bn-img{flex:none;width:6.5rem;height:4.5rem;object-fit:cover;border-radius:.75rem;
        border:1px solid rgb(255 255 255/.25)}
    .pb-bn-phase{position:relative;z-index:1;margin:.7rem 0 0;padding-top:.6rem;
        border-top:1px solid rgb(255 255 255/.16);font-size:.76em;font-weight:600;color:rgb(255 255 255/.82)}

    /* ── اسلایدر بنر (چند پیام که جای هم می‌نشینند) ───────────── */
    .pb-bn-slides{display:grid}
    .pb-bn-slide{grid-area:1/1;display:flex;align-items:center;gap:.875rem;opacity:0;
        animation:pbBnCycle calc(var(--n,1) * 7s) infinite;animation-delay:calc(var(--i,0) * 7s);animation-fill-mode:both}
    .pb-promo:hover .pb-bn-slide{animation-play-state:paused}
    .pb-bn-slide-img{flex:none;width:6.5rem;height:4.5rem;border-radius:.75rem;background-size:cover;
        background-position:center;border:1px solid rgb(255 255 255/.25)}

    /* ── شمارش معکوس ──────────────────────────────────────────── */
    .pb-cd{position:relative;display:flex;flex-direction:column;align-items:center;gap:.55rem;
        padding:.85rem 1.1rem;border-radius:var(--cd-radius,14px);color:var(--cd-text,#fff);
        background:var(--cd-bg,rgb(15 23 42/.74));backdrop-filter:blur(12px);
        border:1px solid rgb(255 255 255/.18);box-shadow:0 20px 45px -26px rgb(0 0 0/.85)}
    .pb-cd-title{margin:0;font-size:.74rem;font-weight:800;letter-spacing:.02em;color:rgb(255 255 255/.8)}
    /* direction:ltr → ترتیب چپ به راست همان ترتیب DOM است: روز، ساعت، دقیقه، ثانیه.
       بدون آن، RTL بودن صفحه اولین فرزند (روز) را می‌برد به سمت راست. */
    .pb-cd-row{display:flex;gap:.45rem;direction:ltr}
    .pb-cd-unit{min-width:3.9rem;padding:.5rem .3rem;border-radius:calc(var(--cd-radius,14px) * .7);text-align:center;
        background:rgb(255 255 255/.1);border:1px solid rgb(255 255 255/.18)}
    .pb-cd-num{display:block;font-size:var(--cd-num,24px);font-weight:900;line-height:1.2;
        font-variant-numeric:tabular-nums;color:var(--cd-text,#fff)}
    .pb-cd-unit[data-unit="seconds"] .pb-cd-num{color:var(--cd-accent,#fde047);animation:pbCdTick 1s ease-in-out infinite}
    .pb-cd-label{display:block;margin-top:.2rem;font-size:.6rem;font-weight:700;color:rgb(255 255 255/.72)}
    .pb-cd-ended{display:flex;align-items:center;gap:.5rem;margin:0;font-size:.85rem;font-weight:800;color:rgb(255 255 255/.75)}

    /* شکل «یک ردیف فشرده» */
    .pb-cd--inline .pb-cd-row{gap:.15rem;background:rgb(255 255 255/.08);padding:.35rem .6rem;border-radius:999px}
    .pb-cd--inline .pb-cd-unit{min-width:0;padding:.15rem .4rem;background:none;border:0;border-radius:0;
        border-inline-start:1px solid rgb(255 255 255/.2)}
    .pb-cd--inline .pb-cd-unit:first-child{border-inline-start:0}
    .pb-cd--inline .pb-cd-label{font-size:.52rem;margin-top:0}

    /* شکل «اعداد درشت» */
    .pb-cd--big{padding:1rem 1.5rem}
    .pb-cd--big .pb-cd-unit{min-width:0;padding:.2rem .7rem;background:none;border:0}
    .pb-cd--big .pb-cd-row{gap:.1rem}
    .pb-cd--big .pb-cd-unit + .pb-cd-unit{border-inline-start:2px solid rgb(255 255 255/.22)}

    @keyframes pbBnPan{0%,100%{background-position:0% 50%}50%{background-position:100% 50%}}
    @keyframes pbCdTick{0%,100%{opacity:1}50%{opacity:.5}}
    @keyframes pbBnCycle{
        0%{opacity:0;transform:scale(1.03)}
        5%{opacity:1;transform:scale(1)}
        30%{opacity:1;transform:scale(1)}
        35%{opacity:0;transform:scale(1.02)}
        100%{opacity:0}
    }
    @media (prefers-reduced-motion:reduce){
        .pb-promo.pb-promo-gradient,.pb-bn-slide,.pb-cd-unit[data-unit="seconds"] .pb-cd-num{animation:none}
        .pb-bn-slide:first-child{opacity:1}
    }
    @media (max-width:640px){
        .pb-promo{padding:calc(var(--bn-pad,16px) * .75)}
        .pb-bn-img,.pb-bn-slide-img{display:none}
        .pb-cd{padding:.7rem .8rem}
        .pb-cd-unit{min-width:0;flex:1}
        .pb-cd-row{width:100%}
    }
</style>
