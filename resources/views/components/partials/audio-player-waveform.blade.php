{{--
    Waveform module — registered BEFORE the core script (include order is
    binding: the core looks these up when it builds a player).

    `attach()` creates one AudioContext + AnalyserNode per audio element, lazily
    from the first play (a gesture is required) and only when the source is
    same-origin — a cross-origin file without CORS headers throws here, so we
    remember the failure and keep drawing the static pattern instead.
    `draw()` paints the bars: live frequency data while playing, a stable
    deterministic pattern otherwise, and the played portion in the accent colour.
--}}
<script data-page-builder-audio-player-wave>
(function () {
    'use strict';

    if (window.__pbaWave) {
        return;
    }

    function attach(root, audio) {
        var Ctx = window.AudioContext || window.webkitAudioContext;

        if (!Ctx || audio.__pbaWaveTried) {
            return audio.__pbaWave || null;
        }

        audio.__pbaWaveTried = true;

        try {
            var ctx = new Ctx();
            var source = ctx.createMediaElementSource(audio);
            var analyser = ctx.createAnalyser();
            analyser.fftSize = 256;
            analyser.smoothingTimeConstant = 0.8;
            source.connect(analyser);
            analyser.connect(ctx.destination);
            audio.__pbaWave = { ctx: ctx, analyser: analyser, data: new Uint8Array(analyser.frequencyBinCount) };
        } catch (error) {
            audio.__pbaWave = null;
        }

        return audio.__pbaWave;
    }

    function resume(node) {
        if (node && node.ctx && node.ctx.state === 'suspended') {
            node.ctx.resume();
        }
    }

    function draw(root, audio, canvas, reset) {
        if (!canvas) {
            return;
        }

        var ctx = canvas.getContext && canvas.getContext('2d');
        var clientWidth = canvas.clientWidth;

        if (!ctx || !clientWidth) {
            return;
        }

        var dpr = window.devicePixelRatio > 1 ? 2 : 1;
        var width = canvas.width = clientWidth * dpr;
        var height = canvas.height;
        var bars = Math.max(24, Math.floor(width / 6));
        var duration = audio.duration;
        var ratio = isFinite(duration) && duration > 0 ? audio.currentTime / duration : 0;
        var live = null;

        if (!reset && audio.__pbaWave && !audio.paused) {
            var node = audio.__pbaWave;
            node.analyser.getByteFrequencyData(node.data);
            live = node.data;
        }

        ctx.clearRect(0, 0, width, height);

        var accent = (window.getComputedStyle(root).getPropertyValue('--pba-accent') || '').trim() || '#18b7a5';

        for (var i = 0; i < bars; i++) {
            var level = live
                ? live[Math.floor((i / bars) * live.length)] / 255
                : 0.28 + 0.5 * Math.abs(Math.sin(i * 0.6) * Math.cos(i * 0.17));

            var barHeight = Math.max(3, level * height * 0.9);
            var x = (i / bars) * width;
            var barWidth = Math.max(2, width / bars - 2);

            ctx.fillStyle = i / bars <= ratio ? accent : 'rgba(100,116,139,.35)';
            ctx.fillRect(x, (height - barHeight) / 2, barWidth, barHeight);
        }
    }

    window.__pbaWave = { attach: attach, resume: resume, draw: draw };
})();
</script>
