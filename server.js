const express = require('express');
const { Pool } = require('pg');
const cors = require('cors');

const app = express();
app.use(cors());
app.use(express.json());

// ⚠️ PASTIKAN PASSWORD POSTGRESQL LAPTOPMU SUDAH BENAR
const pool = new Pool({
    user: 'postgres',         
    host: 'localhost',
    database: 'magang_db',    
    password: '140203', // <--- Ganti dengan password PostgreSQL laptopmu
    port: 5432,
});

// 1. CREATE: Tambah log baru dengan menyertakan NIM
app.post('/api/logs', async (req, res) => {
    const { user_nim, tanggal, kegiatan, detail } = req.body;
    try {
        const result = await pool.query(
            'INSERT INTO logbook (user_nim, tanggal, kegiatan, detail) VALUES ($1, $2, $3, $4) RETURNING *',
            [user_nim, tanggal, kegiatan, detail]
        );
        res.json(result.rows[0]);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

// 2. READ: Ambil data berdasarkan NIM tertentu
app.get('/api/logs/:nim', async (req, res) => {
    const { nim } = req.params;
    try {
        const result = await pool.query('SELECT * FROM logbook WHERE user_nim = $1 ORDER BY tanggal ASC', [nim]);
        res.json(result.rows);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

// 3. UPDATE: Edit data log berdasarkan ID
app.put('/api/logs/:id', async (req, res) => {
    const { id } = req.params;
    const { tanggal, kegiatan, detail } = req.body;
    try {
        const result = await pool.query(
            'UPDATE logbook SET tanggal = $1, kegiatan = $2, detail = $3 WHERE id = $4 RETURNING *',
            [tanggal, kegiatan, detail, id]
        );
        res.json(result.rows[0]);
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

// 4. DELETE: Hapus data log berdasarkan ID
app.delete('/api/logs/:id', async (req, res) => {
    const { id } = req.params;
    try {
        await pool.query('DELETE FROM logbook WHERE id = $1', [id]);
        res.json({ message: 'Log berhasil dihapus! ✨' });
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
});

app.listen(3000, () => {
    console.log('Server Multi-User berjalan imut di http://localhost:3000 🌸');
});