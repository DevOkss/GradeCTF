const http = require('http');
const { WebSocketServer } = require('ws');
const mysql = require('mysql2/promise');

const PORT = 3001;

const DB_CONFIG = {
    host: 'localhost',
    port: 3309,
    user: 'root',
    password: 'r00tp@ss!!',
    database: 'gradectf',
    charset: 'utf8mb4'
};

let db;
let clients = new Set();

async function connectDB() {
    try {
        db = await mysql.createConnection(DB_CONFIG);
        console.log('[DB] Connected to MySQL');
    } catch (err) {
        console.error('[DB] Connection failed:', err.message);
        console.log('[DB] Retrying in 3 seconds...');
        setTimeout(connectDB, 3000);
    }
}

async function fetchLeaderboard() {
    if (!db) return [];
    try {
        const [rows] = await db.execute(`
            SELECT
                l.rank_position,
                t.team_name,
                l.total_points,
                l.challenges_solved,
                l.last_solve_time
            FROM leaderboard l
            JOIN teams t ON l.team_id = t.id
            WHERE t.is_active = 1
            ORDER BY l.rank_position IS NULL, l.rank_position ASC
            LIMIT 50
        `);
        return rows;
    } catch (err) {
        console.error('[DB] Query error:', err.message);
        return [];
    }
}

function broadcast(message) {
    const data = JSON.stringify(message);
    for (const client of clients) {
        if (client.readyState === 1) {
            client.send(data);
        }
    }
}

async function handleNotification() {
    console.log('[WS] Leaderboard update requested');
    const leaderboard = await fetchLeaderboard();
    broadcast({ type: 'leaderboard_update', data: leaderboard });
    console.log(`[WS] Broadcasted to ${clients.size} client(s)`);
}

// HTTP server for PHP notifications
const httpServer = http.createServer((req, res) => {
    if (req.method === 'POST' && req.url === '/notify') {
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end('{"ok":true}');
        handleNotification();
    } else if (req.method === 'GET' && req.url === '/health') {
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ clients: clients.size, db: !!db }));
    } else {
        res.writeHead(404);
        res.end('Not found');
    }
});

// WebSocket server
const wss = new WebSocketServer({ server: httpServer });

wss.on('connection', (ws) => {
    clients.add(ws);
    console.log(`[WS] Client connected (${clients.size} total)`);

    // Send current leaderboard immediately on connect
    fetchLeaderboard().then(data => {
        ws.send(JSON.stringify({ type: 'leaderboard_update', data }));
    });

    ws.on('close', () => {
        clients.delete(ws);
        console.log(`[WS] Client disconnected (${clients.size} total)`);
    });

    ws.on('error', () => {
        clients.delete(ws);
    });
});

// Start
connectDB().then(() => {
    httpServer.listen(PORT, () => {
        console.log(`[WS] WebSocket server running on ws://localhost:${PORT}`);
        console.log(`[HTTP] Notification endpoint: http://localhost:${PORT}/notify`);
        console.log(`[HTTP] Health check: http://localhost:${PORT}/health`);
        console.log('');
    });
});
