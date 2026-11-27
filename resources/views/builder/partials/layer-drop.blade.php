<div class="my-1 h-2 rounded-full border border-dashed border-brand-300 bg-brand-50/50 transition-all hover:h-5 hover:border-brand-500 hover:bg-brand-100 dark:border-brand-500/40 dark:bg-brand-500/5 dark:hover:bg-brand-500/20"
     title="رها کنید: جابهجایی به اینجا"
     data-pb-layer-end="{{ $parent }}"
     ondragover="event.preventDefault();event.stopPropagation()"
     ondragenter="event.stopPropagation();event.currentTarget.classList.add('pb-layer-drop-active')"
     ondragleave="event.stopPropagation();event.currentTarget.classList.remove('pb-layer-drop-active')"
     ondrop="event.preventDefault();event.stopPropagation();event.currentTarget.classList.remove('pb-layer-drop-active');window.dispatchEvent(new CustomEvent('pb-layer-drop',{detail:{from:event.dataTransfer.getData('text/plain').replace('layer:',''),to:@js($parent),place:'end'}}))"></div>
