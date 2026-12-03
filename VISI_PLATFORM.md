# LX Web — Visi Platform Komunitas (Catatan Brainstorming)

> **Status:** Draft visi, dikunci bersama user (Des 2026). Akan dipecah jadi rencana eksekusi per fase.

## 1. Pernyataan visi (kata-kata user)

Web LX selain promosi & info clan, menjadi **platform manajemen komunitas clan**:

- management anggota (trial / casual / competitive),
- jadwal scrim & manage player,
- **semua member bisa login** untuk batasan akses (per tier),
- draw room live → **ditunda**, dicatat sebagai perencanaan nanti (bukan fase ini).

## 2. Tier keanggotaan

| Tier | Sifat |
|---|---|
| casual | anggota non-kompetitif |
| competitive | pemain roster utama (kompetitif) |
| trial | anggota casual yang mendaftar untuk mengikuti competitive |
| staff | superadmin, manager, coach |

> Teramati di kode: kolom `player_profiles.player_type` sudah punya `competitive | casual | trial`. Migrasi `users.role` masih memakai `superadmin | manager | coach | player | casual`; tabel `users.email` wajib dan unik. Jadi status trial sudah ada, tetapi login username tanpa email belum didukung.

## 3. Kesenjangan kode sekarang → visi

1. Login ada, tetapi belum ada dashboard member dengan batas akses tier yang disepakati.
2. RSVP scrim sudah ada; pembatasan akses dan jadwal berdasarkan tier belum ditetapkan.
3. `player_type` dan promosi trial → competitive sudah ada; pengelolaan akun member dan alur trial perlu dirapikan.
4. Docs (SPEC/DOCS) dan kode masih drift. `.env` pernah masuk Git; penghapusan dari commit saat ini tidak menghapus riwayat Git, jadi kredensialnya perlu dirotasi sebelum dianggap aman.

## 4. Keputusan terkunci (brainstorming)

- **Cara akun:** admin yang membuatkan (username + password manual, tanpa email — ala SCP).
- **Fase 1:** member dashboard + jadwal scrim + manajemen anggota staff (satu fase, saling bergantung).
- **Model trial:** status di `player_profiles` (`player_type = trial`); jalur casual → trial → competitive. Sudah ada di DB: `promoteTrial()` + `processApplication()` otomatis membuat `player_type='trial'`.
- **Skala:** fitur + bersihkan `.env` dari repo. ✅ `.env` sudah di-untrack + masuk `.gitignore`.
- **Input player:** dua jalur — **Excel bulk import** (template format LX) + **tambah 1 per 1**. Excel tahap awal hanya untuk **player roster**; jadwal dan hasil match bukan cakupan import tahap ini.

## 5. Rencana tertunda (studi SCP Alliance)

- Draw room live (undian map + side terverifikasi, mode penonton) — fase berikutnya.
- Jadwal slot terbuka "Mencari lawan" — kandidat fase kedua.

## 6. Temuan teknis penting (recon kode)

**Kabar baik:** fondasinya lebih lengkap dari dugaan.

- `player_profiles.player_type` enum `competitive|casual|trial` — sudah persis sesuai keputusan #3. Tidak perlu migrasi.
- `promoteTrial()` dan `processApplication()` sudah menaikkan trial → competitive.
- SheetJS (`xlsx.full.min.js`) **sudah dipakai** di `tools/randomizer.blade.php` untuk export/import Excel, lengkap dengan `Template_Roster_LuxuryElite.xlsx`. Pola import bisa diambil dari situ.
- Player directory staff (`/management/players`) sudah ada: filter tier, search, edit, assign squad, promote trial.

**Yang belum ada (celah nyata):**

1. **Tidak ada form "tambah player" sama sekali.** Hanya edit (`updatePlayer`) + pembuatan otomatis dari approve lamaran. Excel import tidak punya padanan manual.
2. Role login usang: migrasi `users.role` = `superadmin|manager|coach|player|casual`, tapi middleware & spec bicara `competitive_player|casual_member`. **Doc dan kode tidak sinkron di sini.**
3. Tidak ada kolom login member selain email (padahal keputusan: tanpa email → login pakai username).
4. `processApplication()` memakai password default hardcoded `password123`.
5. Layout pakai `cdn.tailwindcss.com` (Tailwind 3 JIT) padahal `package.json` Tailwind 4 + Vite. Vite tak terpakai.

## 7. Akses publik dan member

- Roster dapat dilihat publik; menampilkan nickname dan foto hanya dengan persetujuan publikasi. Detail pribadi dan kontak tidak ditampilkan.
- Jadwal availability scrim dapat dilihat publik agar tim lain tahu kapan LX tersedia.
- Detail scrim untuk pengurus dan pemain competitive terkait; trial yang dipilih ke lineup hanya melihat informasi yang diperlukan untuk bermain. Catatan internal tetap tersembunyi.
- Scrim dapat berisi lineup campuran competitive + trial.

## 8. Usulan dan pertanyaan terbuka

- Usulan: member login melihat profil dan jadwal sendiri; casual fokus aktivitas komunitas, bukan otomatis ikut scrim competitive. Belum disetujui.
- [ ] Detail akses casual/member di luar keputusan khusus di atas.
- [x] Excel import memakai **all-or-nothing**: validasi + preview lebih dulu; simpan seluruh batch hanya jika semua baris lolos. Bila ada error, tidak ada baris yang disimpan.
- [x] Excel import hanya membuat data roster (`player_profiles`); akun login dibuat admin terpisah sesuai kebutuhan, tidak otomatis per baris.
- [x] Jika `ign` atau `delta_force_uid` bentrok dengan data lama/antarbaris, tolak seluruh batch dan tampilkan baris penyebabnya. Tidak ada data yang berubah.