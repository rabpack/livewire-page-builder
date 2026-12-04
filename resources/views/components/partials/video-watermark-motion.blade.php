<script>
/**
 * Watermark geometry + animator for the bundled player. The marker is the
 * top-left corner of the measured text box; every frame clamps the WHOLE box
 * inside the frame, so no part of the label can be clipped. No rotation: a
 * rotated label has a larger bounding box and drifts out of view.
 */
window.PbWatermarkMotion = (function () {
    function nextPosition(marker, textWidth, textHeight, width, height, margin) {
        margin = margin === undefined ? 12 : margin;
        var maxX = Math.max(margin, width - margin - textWidth);
        var maxY = Math.max(margin, height - margin - textHeight);
        var x = marker.x + marker.dx;
        var y = marker.y + marker.dy;
        var dx = marker.dx;
        var dy = marker.dy;

        if (x <= margin || x >= maxX) {
            dx = -dx;
            x = Math.min(Math.max(x, margin), maxX);
        }
        if (y <= margin || y >= maxY) {
            dy = -dy;
            y = Math.min(Math.max(y, margin), maxY);
        }
        return { x: x, y: y, dx: dx, dy: dy };
    }

    function fitFont(context, label, width, height, maxSize) {
        var size = Math.min(maxSize || 24, Math.max(11, Math.floor((height - 24) / 1.4)));
        context.font = 'bold ' + size + 'px Vazir, Tahoma, Arial';
        var measured = context.measureText(label).width;
        var available = Math.max(1, width - 24);
        if (measured > available) {
            size = Math.max(11, Math.floor(size * available / measured));
            context.font = 'bold ' + size + 'px Vazir, Tahoma, Arial';
        }
        return {
            fontSize: size,
            textWidth: context.measureText(label).width,
            textHeight: Math.ceil(size * 1.4),
        };
    }

    /**
     * Animate the label inside one player's frame. A no-op when the player
     * has no canvas or no watermark text.
     */
    function attach(root) {
        var canvas = root.querySelector('[data-pbv-watermark-canvas]');
        var label = root.getAttribute('data-pbv-watermark') || '';
        var frame = root.querySelector('.pbv-frame');
        if (!canvas || !label || !frame) { return; }

        var ctx = canvas.getContext('2d');
        if (!ctx) { return; }

        var marker = { x: 40, y: 40, dx: 0.8, dy: 0.8 };

        var resize = function () {
            var rect = frame.getBoundingClientRect();
            var ratio = window.devicePixelRatio || 1;
            canvas.width = Math.max(1, Math.round(rect.width * ratio));
            canvas.height = Math.max(1, Math.round(rect.height * ratio));
            canvas.style.width = rect.width + 'px';
            canvas.style.height = rect.height + 'px';
            // setTransform (not scale) so repeated resizes never compound.
            ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
        };
        resize();
        window.addEventListener('resize', resize);

        var draw = function () {
            var rect = frame.getBoundingClientRect();
            var ratio = window.devicePixelRatio || 1;
            ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
            ctx.clearRect(0, 0, rect.width, rect.height);
            ctx.textAlign = 'left';
            ctx.textBaseline = 'top';

            var fitted = fitFont(ctx, label, rect.width, rect.height, 24);
            var next = nextPosition(marker, fitted.textWidth, fitted.textHeight, rect.width, rect.height);
            marker.x = next.x;
            marker.y = next.y;
            marker.dx = next.dx;
            marker.dy = next.dy;

            // White fill + dark outline: legible on any footage and always
            // fully inside the frame, so a recording carries the label.
            ctx.lineJoin = 'round';
            ctx.lineWidth = 3;
            ctx.strokeStyle = 'rgba(0, 0, 0, 0.55)';
            ctx.strokeText(label, marker.x, marker.y);
            ctx.fillStyle = 'rgba(255, 255, 255, 0.55)';
            ctx.fillText(label, marker.x, marker.y);

            requestAnimationFrame(draw);
        };
        draw();
    }

    return { nextPosition: nextPosition, fitFont: fitFont, attach: attach };
})();
</script>
