import Alpine from 'alpinejs';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);
Chart.defaults.font.family = "'Inter','Segoe UI',system-ui,sans-serif";
Chart.defaults.color = '#64748b';
Chart.defaults.plugins.legend.labels.boxWidth = 12;
Chart.defaults.plugins.legend.labels.usePointStyle = true;

const hex = (c, a) => {
    const n = parseInt(c.slice(1), 16);
    return `rgba(${(n >> 16) & 255},${(n >> 8) & 255},${n & 255},${a})`;
};
const rainbow = ['#0a6cc2', '#fdb913', '#009ddc', '#10b981', '#8b5cf6', '#f43f5e', '#f97316', '#14b8a6', '#ec4899', '#84cc16'];

function build(el) {
    const spec = JSON.parse(el.dataset.chart);
    const o = spec.opts || {};
    const datasets = spec.datasets.map((d, i) => {
        const c = d.color || rainbow[i % rainbow.length];
        const base = { ...d };
        delete base.color;
        if (spec.type === 'line') {
            const ctx = el.getContext('2d');
            const g = ctx.createLinearGradient(0, 0, 0, el.height || 260);
            g.addColorStop(0, hex(c, 0.28));
            g.addColorStop(1, hex(c, 0));
            return { borderColor: c, backgroundColor: o.fill === false ? c : g, fill: o.fill !== false && i === 0, tension: 0.38, pointRadius: 3, pointHoverRadius: 5, pointBackgroundColor: '#fff', pointBorderWidth: 2, borderWidth: 2.5, ...base };
        }
        if (spec.type === 'bar') {
            const bg = o.rainbow ? spec.labels.map((_, j) => rainbow[j % rainbow.length]) : c;
            return { backgroundColor: bg, borderRadius: 6, maxBarThickness: 38, ...base };
        }
        if (spec.type === 'radar') {
            return { borderColor: c, backgroundColor: hex(c, 0.22), pointBackgroundColor: c, borderWidth: 2, ...base };
        }
        return { borderWidth: 2, borderColor: '#fff', hoverOffset: 6, ...base };
    });
    const scales = {};
    if (spec.type === 'bar' || spec.type === 'line') {
        scales.x = { stacked: !!o.stacked, grid: { display: false } };
        scales.y = { stacked: !!o.stacked, beginAtZero: true, grid: { color: '#eef2f7' }, ticks: { precision: 0 } };
        if (o.max) scales.y.max = o.max;
        if (o.money) scales.y.ticks.callback = (v) => (Math.abs(v) >= 1e6 ? `Rp${(v / 1e6).toLocaleString('id-ID', { maximumFractionDigits: 1 })} jt` : Math.abs(v) >= 1e3 ? `Rp${Math.round(v / 1e3)} rb` : `Rp${v}`);
        if (o.horizontal) [scales.x, scales.y] = [{ ...scales.y }, { ...scales.x }];
    }
    if (spec.type === 'radar') {
        scales.r = { beginAtZero: true, max: o.max || 100, ticks: { display: false }, grid: { color: '#e2e8f0' }, angleLines: { color: '#e2e8f0' }, pointLabels: { font: { size: 11 } } };
    }
    const plugins = [];
    if (o.threshold) {
        const at = typeof o.threshold === 'number' ? o.threshold : 70;
        plugins.push({ id: 'thr', afterDatasetsDraw(ch) {
            const { ctx, chartArea: a } = ch; const sc = o.horizontal ? ch.scales.x : ch.scales.y; const p = sc.getPixelForValue(at);
            ctx.save(); ctx.strokeStyle = '#f43f5e'; ctx.setLineDash([5, 4]); ctx.lineWidth = 1.5; ctx.beginPath();
            if (o.horizontal) { ctx.moveTo(p, a.top); ctx.lineTo(p, a.bottom); } else { ctx.moveTo(a.left, p); ctx.lineTo(a.right, p); }
            ctx.stroke(); ctx.restore();
        } });
    }
    const tt = {};
    if (o.money) tt.label = (c) => `${c.dataset.label || c.label}: Rp${Number(c.raw).toLocaleString('id-ID')}`;
    if (o.tooltipTitles) tt.title = (items) => o.tooltipTitles[items[0].dataIndex] || items[0].label;
    new Chart(el, {
        type: spec.type, plugins,
        data: { labels: spec.labels, datasets },
        options: {
            responsive: true, maintainAspectRatio: false, indexAxis: o.horizontal ? 'y' : 'x',
            cutout: spec.type === 'doughnut' ? '64%' : undefined,
            plugins: { legend: { display: o.legend ?? (datasets.length > 1 || spec.type === 'doughnut'), position: spec.type === 'doughnut' ? 'right' : 'bottom' },
                tooltip: { callbacks: tt } },
            scales,
        },
    });
}

document.addEventListener('DOMContentLoaded', () => document.querySelectorAll('canvas[data-chart]').forEach(build));

// Pemain soal: simpan otomatis jawaban.
window.plutoPlayer = (cfg) => ({
    answers: cfg.answers || {}, saving: {}, saved: {}, seq: 0, current: 0, left: cfg.secondsLeft ?? null, offline: false, confirmSubmit: false, done: false,
    init() {
        if (this.left !== null) setInterval(() => { if (this.left > 0) this.left--; if (this.left === 0 && !this.done) { this.done = true; this.confirmSubmit = true; this.$refs.submit?.click(); } }, 1000);
        window.addEventListener('online', () => { this.offline = false; this.flush(); });
        window.addEventListener('offline', () => { this.offline = true; });
    },
    fmt(s) { const m = Math.floor(s / 60); return `${m}:${String(s % 60).padStart(2, '0')}`; },
    answered() { return Object.values(this.answers).filter((v) => v !== null && v !== undefined && v !== '').length; },
    async choose(item, value) {
        this.answers[item] = value;
        this.saving[item] = true;
        this.seq++;
        try {
            const r = await fetch(cfg.saveUrl, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': cfg.csrf, Accept: 'application/json' },
                body: JSON.stringify({ item_id: item, value, client_seq: this.seq, idempotency_key: `${cfg.attempt}-${item}-${this.seq}` }) });
            const j = await r.json();
            this.saved[item] = r.ok;
            if (j.feedback) this.feedback = { ...(this.feedback || {}), [item]: j.feedback };
        } catch (e) { this.saved[item] = false; this.offline = true; }
        this.saving[item] = false;
    },
    feedback: {},
    flush() { Object.entries(this.answers).forEach(([k, v]) => { if (!this.saved[k]) this.choose(Number(k), v); }); },
});


// Slot gambar soal: unggah ke /media lalu simpan {url, alt} sebagai JSON di input tersembunyi.
window.imgSlot = (initial) => ({
    img: initial || null, alt: '', busy: false, err: '',
    async upload(ev) {
        const f = ev.target.files[0];
        if (!f) return;
        if (!this.alt.trim()) { this.err = 'Isi teks alternatif (deskripsi gambar) dulu.'; ev.target.value = ''; return; }
        this.busy = true; this.err = '';
        const fd = new FormData(); fd.append('image', f); fd.append('alt', this.alt);
        try {
            const r = await fetch('/media', { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, Accept: 'application/json' } });
            const j = await r.json();
            if (!r.ok) throw new Error(j.message || 'Gagal mengunggah');
            this.img = { url: j.url, alt: j.alt };
        } catch (e) { this.err = e.message; }
        this.busy = false; ev.target.value = '';
    },
    get json() { return this.img ? JSON.stringify(this.img) : ''; },
});

window.Alpine = Alpine;
Alpine.start();
