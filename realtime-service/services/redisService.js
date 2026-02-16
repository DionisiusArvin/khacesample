import Redis from 'ioredis';
import config from '../config/index.js';
import { broadcastTableUpdate } from './socketService.js';
import { sendBookingConfirmation } from './whatsappService.js';

let subscriber;

export function initRedisSubscriber() {
    try {
        subscriber = new Redis({
            host: config.redis.host,
            port: config.redis.port,
            password: config.redis.password,
            lazyConnect: true,
        });

        subscriber.connect().then(() => {
            console.log('📡 Redis subscriber connected');

            // Subscribe to Laravel events
            subscriber.subscribe(
                'reservation:created',
                'reservation:cancelled',
                'payment:confirmed',
                (err, count) => {
                    if (err) {
                        console.error('Redis subscribe error:', err);
                    } else {
                        console.log(`📢 Subscribed to ${count} channels`);
                    }
                }
            );
        }).catch(err => {
            console.warn('⚠️  Redis subscriber not available:', err.message);
            console.warn('   Real-time features will work without Redis (no cross-service events)');
        });

        subscriber.on('message', (channel, message) => {
            console.log(`📨 Redis message on [${channel}]:`, message);

            try {
                const data = JSON.parse(message);

                switch (channel) {
                    case 'reservation:created':
                        handleReservationCreated(data);
                        break;
                    case 'reservation:cancelled':
                        handleReservationCancelled(data);
                        break;
                    case 'payment:confirmed':
                        handlePaymentConfirmed(data);
                        break;
                }
            } catch (err) {
                console.error('Failed to process Redis message:', err);
            }
        });

    } catch (err) {
        console.warn('⚠️  Redis not available:', err.message);
        console.warn('   The service will run without Redis Pub/Sub');
    }
}

function handleReservationCreated(data) {
    // Broadcast table status update to all clients viewing this date
    broadcastTableUpdate(data.date, {
        type: 'reservation_created',
        tableId: data.table_id,
        status: 'occupied',
        startTime: data.start_time,
        endTime: data.end_time,
    });
}

function handleReservationCancelled(data) {
    // Broadcast table release to all clients
    broadcastTableUpdate(data.date, {
        type: 'reservation_cancelled',
        tableId: data.table_id,
        status: 'available',
    });
}

function handlePaymentConfirmed(data) {
    // Trigger WhatsApp notification
    sendBookingConfirmation(data);

    // Also broadcast confirmed status
    broadcastTableUpdate(data.date, {
        type: 'payment_confirmed',
        tableId: data.table_id,
        bookingCode: data.booking_code,
    });
}
