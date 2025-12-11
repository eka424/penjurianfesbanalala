# APLIKASI WEBSITE PENJURIAN LOMBA - DOKUMENTASI SISTEM

## OVERVIEW SISTEM

Aplikasi penjurian lomba ini dirancang untuk mengelola kompetisi dengan sistem penilaian yang transparan dan real-time. Sistem mendukung 4 tipe user dengan peran dan hak akses yang berbeda.

## ALUR KERJA SISTEM

### 1. SETUP AWAL (ADMIN)

1. **Login sebagai Admin**
   - URL: `/login`
   - Default credentials: `admin@competition.com` / `password`

2. **Membuat Lomba**
   - Menu: Admin → Competitions → Create
   - Input: nama, deskripsi, tanggal, status aktif

3. **Menambah Juri**
   - Menu: Admin → Judges → Create
   - Pilih user dengan role "Juri"
   - Tentukan field/keahlian juri

4. **Membuat Kriteria Penilaian**
   - Menu: Admin → Criteria → Create
   - Input: nama kriteria, bobot (%), nilai maksimal
   - Hubungkan dengan juri tertentu jika diperlukan

5. **Menambah Peserta**
   - Menu: Admin → Participants → Create
   - Input: nama lengkap, nomor urut, institusi

### 2. OPERASIONAL LOMBA (PANITIA)

1. **Mengaktifkan Lomba**
   - Menu: Panitia → Dashboard
   - Set competition status ke "Active"

2. **Mengatur Peserta Aktif**
   - Menu: Panitia → Active Participant
   - Pilih peserta yang sedang tampil (set `is_current = true`)
   - Hanya satu peserta yang bisa aktif dalam satu waktu

3. **Memberikan Penalty**
   - Menu: Panitia → Penalties
   - Input: peserta, nilai pengurangan, alasan
   - Penalty akan mengurangi nilai akhir peserta

4. **Approval Komentar Juri**
   - Menu: Panitia → Comment Approval
   - Review komentar dari juri
   - Approve komentar yang boleh ditampilkan ke publik

5. **Monitoring Progress**
   - Menu: Panitia → Monitoring
   - Lihat progress penilaian per peserta
   - Track juri yang sudah/sedang menilai

### 3. PROSES PENJURIAN (JURI)

1. **Login sebagai Juri**
   - URL: `/login`
   - Default credentials: `juri1@competition.com` / `password`

2. **Melihat Dashboard**
   - Menu: Jury → Dashboard
   - Daftar lomba diikuti
   - Status peserta aktif

3. **Melakukan Penilaian**
   - Menu: Jury → Scoring
   - Pilih peserta yang sedang aktif
   - Input nilai untuk setiap kriteria
   - Tambahkan catatan per kriteria atau keseluruhan

4. **Validasi Nilai**
   - Sistem memastikan nilai dalam range (0 - max_score)
   - Menghitung nilai berbobot otomatis
   - Simpan nilai setelah selesai

### 4. TAMPILAN PUBLIK (JAMAAH)

1. **Halaman Ranking**
   - URL: `/`
   - Pilih lomba yang ingin dilihat
   - Tampilan ranking real-time dengan peringkat 1,2,3

2. **Detail Penilaian**
   - Klik "View Details" pada peserta
   - Lihat breakdown nilai per juri dan kriteria
   - Penalty yang diterapkan
   - Komentar juri yang sudah di-approve

## PERHITUNGAN NILAI

### Formula Perhitungan:

1. **Nilai Berbobot per Kriteria:**
   ```
   Weighted Score = (Raw Score / Max Score) × Weight (%)
   ```

2. **Total Nilai per Juri:**
   ```
   Judge Total = Σ Weighted Score (semua kriteria juri tersebut)
   ```

3. **Total Nilai Peserta:**
   ```
   Total Score = Σ Judge Total (semua juri)
   ```

4. **Nilai Akhir:**
   ```
   Final Score = Total Score - Total Penalty
   ```

### Contoh Perhitungan:

**Kriteria Vokal (Bobot 30%, Max 100):**
- Juri memberi nilai 85
- Weighted Score = (85/100) × 30% = 25.5

**Kriteria Teknik (Bobot 25%, Max 100):**
- Juri memberi nilai 90
- Weighted Score = (90/100) × 25% = 22.5

**Total Juri Vokal = 25.5 + 22.5 = 48.0**
**Total Juri Teknik = 40.0**
**Total Score = 48.0 + 40.0 = 88.0**
**Penalty = 5.0**
**Final Score = 88.0 - 5.0 = 83.0**

## KEAMANAN SISTEM

### Role-Based Access Control:
- **Admin**: Akses penuh ke semua fitur
- **Panitia**: Akses operasional (peserta aktif, penalty, approval)
- **Juri**: Hanya penilaian dan riwayat sendiri
- **Public**: Read-only ranking dan detail

### Validasi Input:
- Server-side validation untuk semua form
- Range validation untuk nilai (0 - max_score)
- Unique validation untuk nomor urut peserta
- Total weight validation untuk kriteria (max 100%)

### Business Rules:
- Juri hanya bisa menilai peserta yang status `is_current = true`
- Nilai tidak bisa diubah setelah peserta selesai dinilai
- Hanya komentar yang di-approve yang tampil di publik
- Penalty hanya bisa diberikan oleh panitia

## REAL-TIME FEATURES

### Auto Refresh:
- Public ranking refresh setiap 30 detik untuk lomba aktif
- Dashboard juri update saat peserta aktif berubah
- Progress monitoring real-time untuk panitia

### Status Indicators:
- Live indicator untuk kompetisi aktif
- Progress bar untuk penilaian
- Visual feedback untuk actions

## EXPORT & REPORTING

### Available Reports:
- Competition summary (Admin)
- Detailed scoring breakdown (Admin)
- Judge performance summary (Admin)
- Penalty reports (Panitia)

### Export Formats:
- CSV/Excel untuk data analysis
- PDF untuk official reports
- Print-friendly layouts

## MOBILE RESPONSIVENESS

### Responsive Design:
- Mobile-first approach
- Touch-friendly interfaces
- Optimized tables for small screens
- Collapsible navigation

### Mobile Features:
- Quick scoring interface for judges
- Swipe gestures for navigation
- Offline capability untuk basic features

## INTEGRATION POINTS

### External Systems:
- Display integration untuk live screens
- API endpoints untuk mobile apps
- Webhook notifications untuk updates

### Future Enhancements:
- Video recording integration
- Automated scoring with AI
- Multi-language support
- Advanced analytics dashboard

## TROUBLESHOOTING

### Common Issues:
1. **Juri tidak bisa menilai**: Pastikan peserta status `is_current = true`
2. **Nilai tidak tersimpan**: Check validation errors dan permissions
3. **Ranking tidak update**: Refresh browser atau check real-time settings
4. **Login gagal**: Verify user role dan password

### Debug Tools:
- Laravel Telescope untuk debugging
- Query logging untuk performance analysis
- Error tracking dengan Sentry
- Performance monitoring

---

*Last Updated: 2024*