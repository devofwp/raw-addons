function readConfig(el) {
    try {
        return JSON.parse(el.getAttribute('data-rawadd-video') || '{}');
    } catch (e) {
        return {};
    }
}

function fmtTime(sec) {
    sec = Math.max(0, Math.floor(sec || 0));
    const m = Math.floor(sec / 60);
    const s = sec % 60;
    return m + ':' + (s < 10 ? '0' + s : s);
}

function buildYouTubeURL(id, cfg) {
    const p = new URLSearchParams({
        autoplay: '1',
        rel: '0',
        modestbranding: '1',
        playsinline: '1',
        mute: cfg.muted || cfg.autoplay ? '1' : '0',
        loop: cfg.loop ? '1' : '0',
    });
    if (cfg.loop) p.set('playlist', id);
    return `https://www.youtube.com/embed/${id}?${p.toString()}`;
}

function buildVimeoURL(id, cfg) {
    const p = new URLSearchParams({
        autoplay: '1',
        muted: cfg.muted || cfg.autoplay ? '1' : '0',
        loop: cfg.loop ? '1' : '0',
        byline: '0',
        portrait: '0',
        title: '0',
        playsinline: '1',
    });
    return `https://player.vimeo.com/video/${id}?${p.toString()}`;
}

function makeYouTubeIframe(id, cfg) {
    const iframe = document.createElement('iframe');
    iframe.src = buildYouTubeURL(id, cfg);
    iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
    iframe.allowFullscreen = true;
    iframe.setAttribute('frameborder', '0');
    return iframe;
}

function makeVimeoIframe(id, cfg) {
    const iframe = document.createElement('iframe');
    iframe.src = buildVimeoURL(id, cfg);
    iframe.allow = 'autoplay; fullscreen; picture-in-picture';
    iframe.allowFullscreen = true;
    iframe.setAttribute('frameborder', '0');
    return iframe;
}

function makeSelfVideo(src, cfg) {
    const v = document.createElement('video');
    v.src = src;
    v.playsInline = true;
    v.controls = !cfg.controls;
    if (cfg.muted || cfg.autoplay) v.muted = true;
    if (cfg.loop) v.loop = true;
    v.preload = 'metadata';
    return v;
}

function bindCustomControls(root, video) {
    const ctrls = root.querySelector('.rawadd-vid-ctrls');
    if (!ctrls) return;
    ctrls.hidden = false;

    const btnPlay = ctrls.querySelector('.rawadd-vid-ctrl-play');
    const btnMute = ctrls.querySelector('.rawadd-vid-ctrl-mute');
    const btnFs = ctrls.querySelector('.rawadd-vid-ctrl-fs');
    const vol = ctrls.querySelector('.rawadd-vid-vol');
    const prog = ctrls.querySelector('.rawadd-vid-prog');
    const fill = ctrls.querySelector('.rawadd-vid-prog-fill');
    const buf = ctrls.querySelector('.rawadd-vid-prog-buf');
    const handle = ctrls.querySelector('.rawadd-vid-prog-handle');
    const cur = ctrls.querySelector('.rawadd-vid-cur');
    const dur = ctrls.querySelector('.rawadd-vid-dur');

    function syncState() {
        root.classList.toggle('is-active', !video.paused);
        root.classList.toggle('is-muted', video.muted || video.volume === 0);
    }

    btnPlay && btnPlay.addEventListener('click', () => {
        if (video.paused) video.play();
        else video.pause();
    });

    btnMute && btnMute.addEventListener('click', () => {
        video.muted = !video.muted;
        syncState();
    });

    btnFs && btnFs.addEventListener('click', () => {
        const stage = root.querySelector('.rawadd-vid-stage') || root;
        if (document.fullscreenElement) document.exitFullscreen();
        else if (stage.requestFullscreen) stage.requestFullscreen();
        else if (video.webkitEnterFullscreen) video.webkitEnterFullscreen();
    });

    vol && vol.addEventListener('input', (e) => {
        video.volume = parseFloat(e.target.value);
        video.muted = video.volume === 0;
        syncState();
    });

    video.addEventListener('play', syncState);
    video.addEventListener('pause', syncState);
    video.addEventListener('volumechange', syncState);

    video.addEventListener('loadedmetadata', () => {
        if (dur) dur.textContent = fmtTime(video.duration);
    });
    video.addEventListener('timeupdate', () => {
        if (cur) cur.textContent = fmtTime(video.currentTime);
        if (video.duration) {
            const pct = (video.currentTime / video.duration) * 100;
            if (fill) fill.style.width = pct + '%';
            if (handle) handle.style.left = pct + '%';
        }
    });
    video.addEventListener('progress', () => {
        if (video.buffered.length && video.duration) {
            const end = video.buffered.end(video.buffered.length - 1);
            if (buf) buf.style.width = ((end / video.duration) * 100) + '%';
        }
    });

    function seek(ev) {
        const rect = prog.getBoundingClientRect();
        const x = (ev.touches ? ev.touches[0].clientX : ev.clientX) - rect.left;
        const pct = Math.max(0, Math.min(1, x / rect.width));
        if (video.duration) video.currentTime = pct * video.duration;
    }

    let dragging = false;
    prog && prog.addEventListener('mousedown', (e) => { dragging = true; seek(e); });
    prog && prog.addEventListener('touchstart', (e) => { dragging = true; seek(e); }, { passive: true });
    document.addEventListener('mousemove', (e) => { if (dragging) seek(e); });
    document.addEventListener('touchmove', (e) => { if (dragging) seek(e); }, { passive: true });
    document.addEventListener('mouseup', () => { dragging = false; });
    document.addEventListener('touchend', () => { dragging = false; });

    prog && prog.addEventListener('keydown', (e) => {
        if (!video.duration) return;
        if (e.key === 'ArrowRight') video.currentTime = Math.min(video.duration, video.currentTime + 5);
        if (e.key === 'ArrowLeft') video.currentTime = Math.max(0, video.currentTime - 5);
    });

    syncState();
}

function playInline(root) {
    if (root.classList.contains('is-playing')) return;
    const cfg = readConfig(root);
    const stage = root.querySelector('.rawadd-vid-stage');
    if (!stage) return;

    root.classList.add('is-playing');

    let mediaEl;
    if (cfg.type === 'youtube' && cfg.yt) {
        mediaEl = makeYouTubeIframe(cfg.yt, cfg);
        stage.appendChild(mediaEl);
    } else if (cfg.type === 'vimeo' && cfg.vm) {
        mediaEl = makeVimeoIframe(cfg.vm, cfg);
        stage.appendChild(mediaEl);
    } else if (cfg.type === 'self' && cfg.src) {
        mediaEl = makeSelfVideo(cfg.src, cfg);
        stage.appendChild(mediaEl);
        if (cfg.controls) bindCustomControls(root, mediaEl);
        mediaEl.play().catch(() => {
            mediaEl.muted = true;
            mediaEl.play().catch(() => {});
        });
    } else {
        root.classList.remove('is-playing');
        return;
    }

    root._rawaddMedia = mediaEl;
}

function openPopup(root) {
    const cfg = readConfig(root);
    const overlay = document.createElement('div');
    overlay.className = 'rawadd-vid-popup';
    overlay.innerHTML = `
        <div class="rawadd-vid-popup-box" role="dialog" aria-modal="true">
            <button type="button" class="rawadd-vid-popup-close" aria-label="Close">&times;</button>
        </div>`;
    const box = overlay.querySelector('.rawadd-vid-popup-box');

    let mediaEl;
    if (cfg.type === 'youtube' && cfg.yt) {
        mediaEl = makeYouTubeIframe(cfg.yt, cfg);
    } else if (cfg.type === 'vimeo' && cfg.vm) {
        mediaEl = makeVimeoIframe(cfg.vm, cfg);
    } else if (cfg.type === 'self' && cfg.src) {
        mediaEl = makeSelfVideo(cfg.src, { ...cfg, controls: false });
        mediaEl.controls = true;
        mediaEl.autoplay = true;
    }
    if (mediaEl) box.appendChild(mediaEl);

    document.body.appendChild(overlay);
    document.body.classList.add('rawadd-vid-popup-open');
    requestAnimationFrame(() => overlay.classList.add('is-open'));

    function close() {
        overlay.classList.remove('is-open');
        document.body.classList.remove('rawadd-vid-popup-open');
        setTimeout(() => {
            if (overlay.parentNode) overlay.parentNode.removeChild(overlay);
        }, 300);
        document.removeEventListener('keydown', onKey);
    }

    function onKey(e) {
        if (e.key === 'Escape') close();
    }

    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) close();
    });
    overlay.querySelector('.rawadd-vid-popup-close').addEventListener('click', close);
    document.addEventListener('keydown', onKey);
}

function initOne(root) {
    if (root._rawaddInit) return;
    root._rawaddInit = true;

    const cfg = readConfig(root);
    const playBtn = root.querySelector('.rawadd-vid-play');
    const cover = root.querySelector('.rawadd-vid-cover');

    const trigger = (e) => {
        e && e.preventDefault();
        if (cfg.mode === 'popup') openPopup(root);
        else playInline(root);
    };

    playBtn && playBtn.addEventListener('click', trigger);
    cover && cover.addEventListener('click', trigger);

    const stage = root.querySelector('.rawadd-vid-stage');
    stage && stage.addEventListener('keydown', (e) => {
        if (e.target === playBtn && (e.key === 'Enter' || e.key === ' ')) {
            e.preventDefault();
            trigger(e);
        }
    });

    if (cfg.autoplay && cfg.mode === 'inline') {
        setTimeout(() => playInline(root), 200);
    }
}

export function init() {
    document.querySelectorAll('.rawadd-vid').forEach(initOne);
}
