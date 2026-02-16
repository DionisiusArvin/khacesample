import config from '../config/index.js';

/**
 * WhatsApp Notification Service (Stub)
 *
 * This is a stub implementation ready to be connected to a real
 * WhatsApp Business API provider (Twilio or Qiscus).
 *
 * To activate:
 * 1. Set WHATSAPP_API_KEY in .env
 * 2. Set WHATSAPP_PHONE_NUMBER in .env
 * 3. Choose provider: WHATSAPP_PROVIDER=twilio (or qiscus)
 */

export async function sendBookingConfirmation(data) {
    const { guest_name, guest_phone, booking_code, date, start_time, end_time, table_number, amount } = data;

    const message = `
🎉 *Reservasi KHACE Dikonfirmasi!*

Halo *${guest_name}*,
Reservasi Anda telah berhasil dikonfirmasi.

📋 *Detail Booking:*
• Kode: *${booking_code}*
• Tanggal: ${date}
• Waktu: ${start_time} - ${end_time}
• Meja: ${table_number}
• Total: Rp ${new Intl.NumberFormat('id-ID').format(amount)}

Sampai jumpa di KHACE! ☕
    `.trim();

    if (!config.whatsapp.apiKey) {
        console.log('📱 [WhatsApp STUB] Would send to:', guest_phone);
        console.log('📱 [WhatsApp STUB] Message:', message);
        return { success: true, stub: true };
    }

    // --- Real Implementation (uncomment when ready) ---
    try {
        if (config.whatsapp.provider === 'twilio') {
            return await sendViaTwilio(guest_phone, message);
        } else if (config.whatsapp.provider === 'qiscus') {
            return await sendViaQiscus(guest_phone, message);
        }
    } catch (err) {
        console.error('WhatsApp send failed:', err.message);
        return { success: false, error: err.message };
    }
}

/**
 * Twilio WhatsApp API (stub — fill in when credentials are available)
 */
async function sendViaTwilio(phone, message) {
    // const accountSid = process.env.TWILIO_ACCOUNT_SID;
    // const authToken = process.env.TWILIO_AUTH_TOKEN;
    // const client = require('twilio')(accountSid, authToken);
    //
    // const result = await client.messages.create({
    //     body: message,
    //     from: `whatsapp:${config.whatsapp.phoneNumber}`,
    //     to: `whatsapp:+62${phone.replace(/^0/, '')}`,
    // });
    //
    // return { success: true, sid: result.sid };

    console.log(`📱 [Twilio] Would send WhatsApp to ${phone}`);
    return { success: true, stub: true, provider: 'twilio' };
}

/**
 * Qiscus WhatsApp API (stub — fill in when credentials are available)
 */
async function sendViaQiscus(phone, message) {
    // const response = await fetch('https://api.qiscus.com/whatsapp/v1/messages', {
    //     method: 'POST',
    //     headers: {
    //         'Authorization': `Bearer ${config.whatsapp.apiKey}`,
    //         'Content-Type': 'application/json',
    //     },
    //     body: JSON.stringify({
    //         to: `62${phone.replace(/^0/, '')}`,
    //         type: 'text',
    //         body: message,
    //     }),
    // });
    //
    // return { success: response.ok };

    console.log(`📱 [Qiscus] Would send WhatsApp to ${phone}`);
    return { success: true, stub: true, provider: 'qiscus' };
}
