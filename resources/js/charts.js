import Chart from 'chart.js/auto';

const raw = document.getElementById('chart-data');

if (raw) {
    const data = JSON.parse(raw.textContent);

    const COLORS = {
        primary: '#3B82F6',
        success: '#10B981',
        warning: '#F59E0B',
        danger: '#EF4444',
        muted: '#94A3B8',
        border: '#263449',
        card: '#172337',
        bg: '#0B1120',
    };

    // Thème sombre global
    Chart.defaults.color = COLORS.muted;
    Chart.defaults.borderColor = COLORS.border;
    Chart.defaults.font.family = 'Figtree, ui-sans-serif, system-ui, sans-serif';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.tooltip.backgroundColor = COLORS.bg;
    Chart.defaults.plugins.tooltip.borderColor = COLORS.border;
    Chart.defaults.plugins.tooltip.borderWidth = 1;
    Chart.defaults.plugins.tooltip.padding = 10;

    const sum = (arr) => arr.reduce((a, b) => a + b, 0);

    // Affiche le graphique ou le message "Aucune donnée"
    const show = (id, hasData) => {
        document.getElementById(id)?.classList.toggle('hidden', !hasData);
        document.querySelector(`[data-empty="${id}"]`)?.classList.toggle('hidden', hasData);
        return hasData;
    };

    const intAxis = { beginAtZero: true, ticks: { precision: 0 }, grid: { color: COLORS.border } };

    // 1. Login Activity (ligne)
    const a = data.activity;
    if (show('chart-activity', sum(a.success) + sum(a.failed) > 0)) {
        new Chart(document.getElementById('chart-activity'), {
            type: 'line',
            data: {
                labels: a.labels,
                datasets: [
                    {
                        label: 'Successful',
                        data: a.success,
                        borderColor: COLORS.success,
                        backgroundColor: 'rgba(16,185,129,0.12)',
                        fill: true, tension: 0.35, pointRadius: 3,
                    },
                    {
                        label: 'Failed',
                        data: a.failed,
                        borderColor: COLORS.danger,
                        backgroundColor: 'rgba(239,68,68,0.12)',
                        fill: true, tension: 0.35, pointRadius: 3,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: { y: intAxis, x: { grid: { display: false } } },
            },
        });
    }

    // 2. Risk Distribution (doughnut)
    const r = data.risk;
    if (show('chart-risk', sum(r.values) > 0)) {
        new Chart(document.getElementById('chart-risk'), {
            type: 'doughnut',
            data: {
                labels: r.labels,
                datasets: [{
                    data: r.values,
                    backgroundColor: [COLORS.success, COLORS.warning, COLORS.danger, COLORS.primary],
                    borderColor: COLORS.card,
                    borderWidth: 3,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: { legend: { position: 'bottom' } },
            },
        });
    }

    // 3. Top Risky IPs (barres horizontales)
    const t = data.top;
    if (show('chart-top', t.ips.length > 0)) {
        const byStatus = {
            normal: COLORS.success,
            watched: COLORS.warning,
            blocked: COLORS.danger,
            whitelisted: COLORS.primary,
        };

        new Chart(document.getElementById('chart-top'), {
            type: 'bar',
            data: {
                labels: t.ips,
                datasets: [{
                    label: 'Score',
                    data: t.scores,
                    backgroundColor: t.statuses.map((s) => byStatus[s] ?? COLORS.muted),
                    borderRadius: 6,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            afterLabel: (ctx) => 'Status: ' + t.statuses[ctx.dataIndex],
                        },
                    },
                },
                scales: {
                    x: intAxis,
                    y: { grid: { display: false } },
                },
            },
        });
    }

    // 4. Detection Rules (barres)
    const u = data.rules;
    if (show('chart-rules', sum(u.values) > 0)) {
        new Chart(document.getElementById('chart-rules'), {
            type: 'bar',
            data: {
                labels: u.labels,
                datasets: [{
                    label: 'Triggers',
                    data: u.values,
                    backgroundColor: COLORS.primary,
                    borderRadius: 6,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: intAxis,
                    x: { grid: { display: false }, ticks: { maxRotation: 40, minRotation: 40 } },
                },
            },
        });
    }
}