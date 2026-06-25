/**
 * GradeCTF - WebSocket Leaderboard Client
 * Connects to the WS server and updates the leaderboard table in real-time.
 */
(function () {
    const WS_URL = 'ws://localhost:3001';
    const RECONNECT_DELAY = 3000;

    let ws = null;
    let reconnectTimer = null;

    function getRankBadge(rank) {
        if (rank == 1) return '<span class="text-xl">&#x1F947;</span>';
        if (rank == 2) return '<span class="text-xl">&#x1F948;</span>';
        if (rank == 3) return '<span class="text-xl">&#x1F949;</span>';
        return '<span class="text-gray-400 font-mono">#' + rank + '</span>';
    }

    function getRankBadgeCompact(rank) {
        if (rank == 1) return '<span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-yellow-500/20 text-yellow-400 font-bold text-sm">1</span>';
        if (rank == 2) return '<span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-400/20 text-gray-300 font-bold text-sm">2</span>';
        if (rank == 3) return '<span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-orange-500/20 text-orange-400 font-bold text-sm">3</span>';
        return '<span class="text-gray-300 pl-2">' + rank + '</span>';
    }

    function getRowClass(rank) {
        if (rank == 1) return 'bg-yellow-500/5 border-l-4 border-yellow-400';
        if (rank == 2) return 'bg-gray-400/5 border-l-4 border-gray-300';
        if (rank == 3) return 'bg-orange-500/5 border-l-4 border-orange-400';
        return '';
    }

    function timeAgo(dateStr) {
        if (!dateStr) return '-';
        const now = new Date();
        const then = new Date(dateStr);
        const seconds = Math.floor((now - then) / 1000);
        if (seconds < 60) return seconds + 's ago';
        const minutes = Math.floor(seconds / 60);
        if (minutes < 60) return minutes + 'm ago';
        const hours = Math.floor(minutes / 60);
        if (hours < 24) return hours + 'h ago';
        const days = Math.floor(hours / 24);
        return days + 'd ago';
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Render the full leaderboard page table
    function renderFullLeaderboard(data) {
        const tbody = document.getElementById('leaderboard-tbody');
        const emptyState = document.getElementById('leaderboard-empty');

        if (!tbody) return;

        if (data.length === 0) {
            tbody.innerHTML = '';
            if (emptyState) emptyState.style.display = 'block';
            return;
        }

        if (emptyState) emptyState.style.display = 'none';

        tbody.innerHTML = data.map(function (entry, index) {
            const rank = entry.rank_position || (index + 1);
            const rowClass = getRowClass(rank);
            return '<tr class="' + rowClass + ' hover:bg-gray-800/50 transition-colors">' +
                '<td class="px-6 py-4">' + getRankBadge(rank) + '</td>' +
                '<td class="px-6 py-4"><span class="font-semibold text-gray-100">' + escapeHtml(entry.team_name) + '</span></td>' +
                '<td class="px-6 py-4 text-right"><span class="text-emerald-400 font-bold text-lg">' + entry.total_points + '</span></td>' +
                '<td class="px-6 py-4 text-center"><span class="text-gray-300">' + entry.challenges_solved + '/5</span></td>' +
                '<td class="px-6 py-4 text-right"><span class="text-gray-500 text-sm">' + timeAgo(entry.last_solve_time) + '</span></td>' +
                '</tr>';
        }).join('');
    }

    // Render the spectator dashboard compact table
    function renderSpectatorLeaderboard(data) {
        const tbody = document.getElementById('spectator-leaderboard-tbody');
        const emptyState = document.getElementById('spectator-leaderboard-empty');

        if (!tbody) return;

        if (data.length === 0) {
            tbody.innerHTML = '';
            if (emptyState) emptyState.style.display = 'block';
            return;
        }

        if (emptyState) emptyState.style.display = 'none';

        tbody.innerHTML = data.map(function (entry, index) {
            const rank = entry.rank_position || (index + 1);
            return '<tr class="border-b border-gray-800 hover:bg-gray-800/50 transition-colors">' +
                '<td class="py-3">' + getRankBadgeCompact(rank) + '</td>' +
                '<td class="py-3 text-gray-100 font-medium">' + escapeHtml(entry.team_name) + '</td>' +
                '<td class="py-3 text-emerald-400 font-semibold">' + entry.total_points + '</td>' +
                '<td class="py-3 text-gray-300">' + entry.challenges_solved + '/5</td>' +
                '<td class="py-3 text-gray-400 text-sm">' + timeAgo(entry.last_solve_time) + '</td>' +
                '</tr>';
        }).join('');
    }

    function updateStatus(status) {
        const el = document.getElementById('ws-status');
        if (!el) return;
        if (status === 'connected') {
            el.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-500/20 text-emerald-400';
            el.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> LIVE';
        } else if (status === 'disconnected') {
            el.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-400';
            el.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-red-400"></span> OFFLINE';
        } else {
            el.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-500/20 text-yellow-400';
            el.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span> CONNECTING...';
        }
    }

    function connect() {
        if (ws && (ws.readyState === 0 || ws.readyState === 1)) return;

        updateStatus('connecting');
        ws = new WebSocket(WS_URL);

        ws.onopen = function () {
            console.log('[WS] Connected to leaderboard server');
            updateStatus('connected');
            if (reconnectTimer) {
                clearTimeout(reconnectTimer);
                reconnectTimer = null;
            }
        };

        ws.onmessage = function (event) {
            try {
                const msg = JSON.parse(event.data);
                if (msg.type === 'leaderboard_update') {
                    renderFullLeaderboard(msg.data);
                    renderSpectatorLeaderboard(msg.data);
                }
            } catch (e) {
                console.error('[WS] Parse error:', e);
            }
        };

        ws.onclose = function () {
            console.log('[WS] Disconnected, reconnecting in ' + (RECONNECT_DELAY / 1000) + 's...');
            updateStatus('disconnected');
            scheduleReconnect();
        };

        ws.onerror = function () {
            ws.close();
        };
    }

    function scheduleReconnect() {
        if (reconnectTimer) return;
        reconnectTimer = setTimeout(function () {
            reconnectTimer = null;
            connect();
        }, RECONNECT_DELAY);
    }

    // Auto-connect on page load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', connect);
    } else {
        connect();
    }
})();
