<?php if (($editable ?? false) && isset($path, $key) && ! ($inlineDisabled ?? false)) : ?>
 contenteditable="true" spellcheck="false" title="برای ویرایش کلیک کنید"
 x-on:blur="window.dispatchEvent(new CustomEvent('pb-inline',{detail:{path:@js($path),key:@js($key),value:$el.innerText.trim()}}))"
 x-on:keydown.enter.prevent="$el.blur()"
<?php endif; ?>