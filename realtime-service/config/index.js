import dotenv from 'dotenv';
dotenv.config();

export default {
    port: process.env.PORT || 3001,
    redis: {
        host: process.env.REDIS_HOST || '127.0.0.1',
        port: parseInt(process.env.REDIS_PORT || '6379'),
        password: process.env.REDIS_PASSWORD || null,
    },
    cors: {
        origin: process.env.CORS_ORIGIN || 'http://localhost:8000',
    },
    whatsapp: {
        apiKey: process.env.WHATSAPP_API_KEY || '',
        phoneNumber: process.env.WHATSAPP_PHONE_NUMBER || '',
        provider: process.env.WHATSAPP_PROVIDER || 'twilio', // twilio | qiscus
    },
    tableLockTTL: parseInt(process.env.TABLE_LOCK_TTL || '300'), // 5 minutes in seconds
};
