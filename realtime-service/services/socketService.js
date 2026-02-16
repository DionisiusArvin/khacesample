import { Server } from 'socket.io';
import Redis from 'ioredis';
import config from '../config/index.js';

let io;
let redisLock; // Separate Redis client for lock operations

export function initSocket(httpServer) {
    io = new Server(httpServer, {
        cors: {
            origin: config.cors.origin,
            methods: ['GET', 'POST'],
        },
    });

    // Redis client for table lock TTL keys
    try {
        redisLock = new Redis({
            host: config.redis.host,
            port: config.redis.port,
            password: config.redis.password,
            lazyConnect: true,
        });
        redisLock.connect().catch(err => {
            console.warn('⚠️  Redis lock client not available:', err.message);
            redisLock = null;
        });
    } catch (err) {
        console.warn('⚠️  Redis lock client not available:', err.message);
        redisLock = null;
    }

    io.on('connection', (socket) => {
        console.log(`🔌 Client connected: ${socket.id}`);

        // Client joins a room for a specific date (to receive table updates for that date)
        socket.on('join:floorplan', (data) => {
            const room = `floorplan:${data.date}`;
            socket.join(room);
            console.log(`📍 ${socket.id} joined room: ${room}`);
        });

        // Client is selecting a table — create a temporary 5-min lock
        socket.on('table:selecting', async (data) => {
            const { tableId, date, startTime, endTime } = data;
            const lockKey = `table_lock:${tableId}:${date}:${startTime}`;

            if (redisLock) {
                try {
                    await redisLock.set(lockKey, socket.id, 'EX', config.tableLockTTL);
                    console.log(`🔒 Table ${tableId} locked for ${config.tableLockTTL}s by ${socket.id}`);
                } catch (err) {
                    console.warn('Redis lock failed:', err.message);
                }
            }

            // Broadcast to other clients that this table is being processed
            const room = `floorplan:${date}`;
            socket.to(room).emit('table:processing', {
                tableId,
                date,
                startTime,
                endTime,
                lockedBy: socket.id,
            });
        });

        // Client deselects a table — remove the lock
        socket.on('table:deselecting', async (data) => {
            const { tableId, date, startTime } = data;
            const lockKey = `table_lock:${tableId}:${date}:${startTime}`;

            if (redisLock) {
                try {
                    await redisLock.del(lockKey);
                } catch (err) {
                    console.warn('Redis unlock failed:', err.message);
                }
            }

            const room = `floorplan:${date}`;
            socket.to(room).emit('table:released', { tableId, date });
        });

        socket.on('disconnect', () => {
            console.log(`❌ Client disconnected: ${socket.id}`);
        });
    });

    return io;
}

/**
 * Broadcast table status update to all clients viewing a specific date
 */
export function broadcastTableUpdate(date, data) {
    if (io) {
        io.to(`floorplan:${date}`).emit('table:updated', data);
    }
}

export function getIO() {
    return io;
}
