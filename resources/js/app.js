import '@phosphor-icons/web/duotone';
import '@phosphor-icons/web/fill';
import '@phosphor-icons/web/bold';

// Cheerful Web Audio SFX Engine (works 100% offline)
const GameSFX = {
    ctx: null,
    muted: localStorage.getItem('pulau_cerita_muted') === '1',

    getContext() {
        if (!this.ctx) {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) {
                this.ctx = new AudioCtx();
            }
        }
        if (this.ctx && this.ctx.state === 'suspended') {
            this.ctx.resume().catch(() => {});
        }
        return this.ctx;
    },

    tone(freq, duration = 0.12, type = 'sine', volume = 0.12, delay = 0) {
        if (this.muted || document.body.dataset.soundDisabled === '1') return;
        const ctx = this.getContext();
        if (!ctx) return;

        const now = ctx.currentTime + delay;
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();

        osc.type = type;
        osc.frequency.setValueAtTime(freq, now);

        gain.gain.setValueAtTime(0.001, now);
        gain.gain.exponentialRampToValueAtTime(volume, now + 0.015);
        gain.gain.exponentialRampToValueAtTime(0.001, now + duration);

        osc.connect(gain);
        gain.connect(ctx.destination);

        osc.start(now);
        osc.stop(now + duration + 0.02);
    },

    click() {
        this.tone(520, 0.08, 'triangle', 0.1);
        this.tone(680, 0.09, 'sine', 0.08, 0.04);
    },

    select() {
        this.tone(587.33, 0.09, 'sine', 0.11);
        this.tone(880, 0.1, 'triangle', 0.07, 0.03);
    },

    correct() {
        this.tone(523.25, 0.12, 'triangle', 0.13, 0);
        this.tone(659.25, 0.12, 'triangle', 0.12, 0.08);
        this.tone(783.99, 0.25, 'sine', 0.13, 0.16);
    },

    wrong() {
        this.tone(310, 0.14, 'sawtooth', 0.07, 0);
        this.tone(240, 0.22, 'sawtooth', 0.06, 0.1);
    },

    locked() {
        this.tone(240, 0.12, 'triangle', 0.1);
        this.tone(185, 0.15, 'triangle', 0.08, 0.08);
    },

    star() {
        this.tone(783.99, 0.14, 'sine', 0.12, 0);
        this.tone(1046.5, 0.22, 'sine', 0.1, 0.09);
    },

    fanfare() {
        const notes = [523.25, 659.25, 783.99, 1046.5];
        notes.forEach((n, i) => {
            this.tone(n, i === 3 ? 0.45 : 0.18, 'triangle', 0.11, i * 0.1);
        });
    },

    toggleMute() {
        this.muted = !this.muted;
        localStorage.setItem('pulau_cerita_muted', this.muted ? '1' : '0');
        this.updateButtons();
        if (!this.muted) {
            this.click();
        }
        return this.muted;
    },

    updateButtons() {
        document.querySelectorAll('[data-sfx-toggle]').forEach((btn) => {
            const icon = btn.querySelector('[data-sfx-icon]');
            const label = btn.querySelector('[data-sfx-label]');
            if (icon) {
                icon.classList.remove('ph-speaker-high', 'ph-speaker-slash');
                icon.classList.add(this.muted ? 'ph-speaker-slash' : 'ph-speaker-high');
            }
            if (label) label.textContent = this.muted ? 'Suara Mati' : 'Suara Aktif';
            btn.setAttribute('aria-pressed', this.muted ? 'true' : 'false');
        });
    },
};

window.GameSFX = GameSFX;

document.addEventListener('DOMContentLoaded', () => {
    GameSFX.updateButtons();

    document.querySelectorAll('[data-sfx-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => GameSFX.toggleMute());
    });

    document.querySelectorAll('[data-sfx="click"]').forEach((el) => {
        el.addEventListener('click', () => GameSFX.click());
    });

    document.querySelectorAll('[data-sfx="locked"]').forEach((el) => {
        el.addEventListener('click', (e) => {
            e.preventDefault();
            GameSFX.locked();
        });
    });

    if (document.body.dataset.playFanfare === '1') {
        setTimeout(() => GameSFX.fanfare(), 250);
    }
});
