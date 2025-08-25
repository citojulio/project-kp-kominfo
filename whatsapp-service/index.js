require('dotenv').config();
const { Client, LocalAuth } = require('whatsapp-web.js');
const qrcode = require('qrcode-terminal');
const express = require('express');
const bodyParser = require('body-parser');

// Inisialisasi Express
const app = express();
const PORT = process.env.PORT || 3000;

app.use(bodyParser.json());

// Inisialisasi WhatsApp Client dengan penyimpanan session
const client = new Client({
    authStrategy: new LocalAuth(),
    puppeteer: {
        headless: true,
        args: ['--no-sandbox', '--disable-setuid-sandbox'],
    }
});

// Tampilkan QR code saat client meminta autentikasi
client.on('qr', (qr) => {
    console.log('🔶 Scan QR ini dengan WhatsApp Web:');
    qrcode.generate(qr, { small: true });
});

// Tampilkan log saat client siap digunakan
client.on('ready', () => {
    console.log('✅ WhatsApp client is ready!');
});

// Tampilkan log saat client terhubung ulang
client.on('authenticated', () => {
    console.log('🔒 Client authenticated');
});

client.on('auth_failure', (msg) => {
    console.error('❌ Authentication failed:', msg);
});

client.on('disconnected', (reason) => {
    console.log('⚠️ Disconnected:', reason);
});

// Jalankan client
client.initialize();

// API endpoint untuk mengirim pesan WhatsApp
// app.post('/send-message', async (req, res) => {
//     const { number, message } = req.body;

//     if (!number || !message) {
//         return res.status(400).json({ status: false, message: 'Nomor dan pesan wajib diisi.' });
//     }

//     // Format nomor (misal: 08xxxxx jadi 628xxxxx)
//     const formattedNumber = number.replace(/^0/, '62');

//     try {
//         const send = await client.sendMessage(`${formattedNumber}@c.us`, message);
//         return res.json({
//             status: true,
//             message: 'Pesan berhasil dikirim',
//             info: send
//         });
//     } catch (error) {
//         console.error('❌ Error saat kirim pesan:', error);
//         return res.status(500).json({
//             status: false,
//             message: 'Gagal mengirim pesan',
//             error: error.message
//         });
//     }
// });
// app.post('/send-message', async (req, res) => {
//     const { number, message } = req.body;

//     const formattedNumber = number.replace(/^0/, '62') + '@c.us';

//     try {
//         const sentMessage = await client.sendMessage(formattedNumber, message);
//         res.status(200).json({ status: true, response: sentMessage });
//     } catch (err) {
//         res.status(500).json({ status: false, error: err.toString() });
//     }
// });

// 


function formatNumber(number) {
    let formatted = number.toString().replace(/\D/g, ''); // Hanya angka
    if (formatted.startsWith('0')) {
        formatted = '62' + formatted.slice(1);
    } else if (!formatted.startsWith('62')) {
        formatted = '62' + formatted;
    }
    return formatted + '@c.us';
}

// Endpoint kirim pesan
app.post('/send-message', async (req, res) => {
    const { number, message, messages } = req.body;

    try {
        // === Bulk messages ===
        if (Array.isArray(messages)) {
            const results = await Promise.all(messages.map(async (msg) => {
                try {
                    const formattedNumber = formatNumber(msg.number);
                    const sent = await client.sendMessage(formattedNumber, msg.message);
                    return { number: msg.number, status: 'success', response: sent };
                } catch (err) {
                    return { number: msg.number, status: 'failed', error: err.toString() };
                }
            }));

            return res.status(200).json({ status: true, results });
        }

        // === Single message ===
        if (!number || !message) {
            return res.status(400).json({ status: false, message: 'Nomor dan pesan wajib diisi.' });
        }

        const formattedNumber = formatNumber(number);
        const sentMessage = await client.sendMessage(formattedNumber, message);

        return res.status(200).json({ status: true, response: sentMessage });

    } catch (err) {
        console.error('❌ Error kirim pesan:', err);
        return res.status(500).json({ status: false, error: err.toString() });
    }
});


// Jalankan Express server
app.listen(PORT, () => {
    console.log(`🟢 WA Service listening on port ${PORT}`);
});
