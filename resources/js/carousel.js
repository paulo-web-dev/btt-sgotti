/**
 * Carrossel acessível com scroll-snap nativo (sem biblioteca).
 * - Autoplay (padrão 6,5 s), pausa no hover, foco e toque; botão pausar/continuar.
 * - prefers-reduced-motion desliga o autoplay.
 * - Setas, bolinhas e teclado (← →).
 */
export default ({ total = 1, interval = 6500 } = {}) => ({
    total,
    interval,
    active: 0,
    playing: true,
    hovering: false,
    focused: false,
    timer: null,
    reducedMotion: false,

    init() {
        this.reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.playing = !this.reducedMotion && this.total > 1;

        const track = this.$refs.track;
        let scrollTimeout = null;
        track.addEventListener(
            'scroll',
            () => {
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(() => {
                    const index = Math.round(track.scrollLeft / track.clientWidth);
                    if (index !== this.active) {
                        this.active = Math.max(0, Math.min(this.total - 1, index));
                    }
                }, 60);
            },
            { passive: true },
        );

        document.addEventListener('visibilitychange', () => this.schedule());
        this.schedule();
    },

    get running() {
        return this.playing && !this.hovering && !this.focused && !document.hidden;
    },

    schedule() {
        clearInterval(this.timer);
        if (this.running && this.total > 1) {
            this.timer = setInterval(() => this.next(), this.interval);
        }
    },

    go(index) {
        const track = this.$refs.track;
        this.active = (index + this.total) % this.total;
        track.scrollTo({
            left: this.active * track.clientWidth,
            behavior: this.reducedMotion ? 'auto' : 'smooth',
        });
    },

    next() {
        this.go(this.active + 1);
    },

    prev() {
        this.go(this.active - 1);
    },

    userGo(index) {
        this.go(index);
        this.schedule();
    },

    toggle() {
        this.playing = !this.playing;
        this.schedule();
    },

    pauseByTouch() {
        this.playing = false;
        this.schedule();
    },

    setHover(value) {
        this.hovering = value;
        this.schedule();
    },

    setFocus(value) {
        this.focused = value;
        this.schedule();
    },
});
