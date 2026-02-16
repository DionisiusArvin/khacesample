import express from 'express';
import http from 'http';
import cors from 'cors';
import config from './config/index.js';
import { initSocket } from './services/socketService.js';
import { initRedisSubscriber } from './services/redisService.js';

const app = express();
const server = http.createServer(app);

// Middleware
app.use(cors({ origin: config.cors.origin }));
app.use(express.json());

// Health check
app.get('/health', (req, res) => {
    res.json({
        status: 'ok',
        service: 'khace-realtime-service',
        timestamp: new Date().toISOString(),
    });
});

// Initialize Socket.io
initSocket(server);

// Initialize Redis Subscriber
initRedisSubscriber();

// Start server
server.listen(config.port, () => {
    console.log(`\n🚀 KHACE Real-time Service running on port ${config.port}`);
    console.log(`   Health: http://localhost:${config.port}/health`);
    console.log(`   Socket.io: ws://localhost:${config.port}`);
    console.log('');
});
