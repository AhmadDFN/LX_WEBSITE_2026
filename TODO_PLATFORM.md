# LX Web — Roadmap & TODO untuk AI

> **Status:** Draft backlog hasil brainstorming. **Belum ada coding dan belum menjadi persetujuan design doc.** User akan melengkapi detail roster dan memberi sinyal kapan mulai coding.
> **Tujuan dokumen:** setiap fase bisa dipanggil dan dikerjakan terpisah oleh AI tanpa menebak ulang keputusan, prioritas, atau batasan.
> **Project:** `D:\Luxury Elite\LX_WEB_NEW2026` — Laravel app di `_main_app/`.

---

## A. Visi & konteks

LX web akan menjadi platform komunitas Luxury Elite untuk:
1. promosi clan dan informasi publik;
2. pendataan roster dan pengelolaan tier member;
3. jadwal, kesiapan, dan catatan scrim;
4. rekrutmen member baru.

Kategori kompetitif yang ada: **Detonation**, **Operation**, dan **Warfare**. Komunitas memiliki member casual, competitive, dan trial. Semua member yang diberi akun dapat login dengan batas akses sesuai tier. Akun dibuat oleh admin; belum ada keputusan bahwa semua pemain roster harus punya akun.

### Prioritas produk yang disampaikan user
1. Sistem berjalan untuk **pendataan/member** terlebih dahulu, secukupnya.
2. Lanjutkan **schedule dan catatan scrim**.
3. Lalu **rekrutmen baru**.

### Batas eksplisit
- **Jangan coding** sampai user secara jelas meminta mulai coding dan design doc fase yang bersangkutan disetujui.
- Jangan menganggap detail roster final; user akan mengirim format lengkap nanti.
- Fitur draw room live/undian map **bukan fase awal**; simpan sebagai rencana berikutnya.
- Struktur khusus Warfare (fraksi dan perpindahan antar-team) **ditunda ke fase berikutnya**.
- Jangan menyalin kode, aset, teks, visual, atau desain SCP Alliance. Catatan referensi hanya pola fitur tingkat konsep.
- Jangan melakukan deploy, migrasi database produksi, atau aksi Git/push tanpa persetujuan dan instruksi fase yang jelas.

---

## B. Keputusan yang sudah disepakati

### Komunitas dan tier
- Tier member: **casual**, **trial**, **competitive**; staff terdiri dari peran pengurus.
- Trial adalah member casual yang mendaftar untuk mengikuti competitive.
- Status trial berada pada `player_profiles.player_type`; jalur yang diinginkan: casual → trial → competitive. Kode saat ini telah memiliki enum `competitive|casual|trial` serta alur promosi; jangan menambah ulang tanpa audit.
- Admin menyiapkan akun member saat diperlukan; roster import tidak otomatis membuat akun. Detail login tanpa email dan provisioning credential yang aman **belum diputuskan**. Jangan masukkan password ke chat, spreadsheet roster, atau file yang dibagikan.

### Publik vs akses scrim
- **Roster publik:** siapa pun boleh melihat roster sesuai persetujuan publikasi; tampilkan nickname/IGN dan foto hanya jika user/anggota menyetujui. Jangan tampilkan detail pribadi atau kontak.
- **Jadwal scrim/availability publik:** pengunjung tanpa login boleh melihat jadwal yang cukup untuk mengetahui tanggal LX tersedia, supaya tim lain dapat menilai kapan bisa mengajak scrim.
- **Detail internal scrim:** hanya pengurus dan pemain competitive yang bersangkutan. Jangan bocorkan kredensial room, catatan internal, lineup privat, atau informasi sensitif ke publik.
- Scrim boleh berisi **competitive dan trial**, termasuk lineup campuran; jangan membatasi scrim hanya kepada competitive.
- Pemain tidak selalu tersedia; RSVP/lineup harus mendukung attending/tentative/absent dan staff menyusun lineup sesuai ketersediaan.
- Alasan saat memilih absent: rekomendasi **opsional dan umum**, bukan wajib meminta detail urusan pribadi; masih usulan, perlu dikonfirmasi sebelum desain RSVP.
- **Trial yang dipilih masuk lineup** hanya boleh melihat informasi yang dibutuhkan untuk bermain; catatan internal lainnya tetap tersembunyi.
- Matriks akses casual/trial lainnya perlu ditanyakan sebelum fase terkait.

### Struktur divisi (kebutuhan kompetisi yang disampaikan)
- **Detonation:** 7 pemain — 5 inti + 2 cadangan.
- **Operation:** 4 pemain — 3 inti + 1 cadangan.
- **Warfare:** roster 25 pemain — 20 inti + 5 cadangan.
- Setiap divisi boleh memiliki lebih dari satu team.
- Detail **Warfare** ditunda: satu fraksi terdiri dari 25 pemain; dibagi ke lima team dengan empat pemain tiap team (20 inti), dan lima cadangan dapat masuk team mana pun. User menyebut transfer/swap antar-team, termasuk pemindahan seluruh empat anggota Team 1 ke Team 4. Perlu klarifikasi model yang tepat sebelum fitur itu dibangun.

### Excel roster
- Import Excel hanya untuk **player roster** pada tahap awal, bukan jadwal atau hasil match.
- Tersedia juga input pemain satu per satu melalui admin.
- Excel template harus mengikuti format roster LX yang akan dilengkapi user; jangan finalisasi kolom sebelum menerima datanya.
- Import hanya membuat data `player_profiles`; akun login dibuat terpisah oleh admin.
- Pola import: **all-or-nothing**, preview/validasi dahulu, simpan hanya jika semua baris valid.
- Jika IGN/UID duplikat terhadap database atau antarbaris, tolak seluruh batch dan laporkan baris/alasannya; jangan menimpa data existing secara diam-diam.

---

## C. Temuan kode saat ini (perlu diverifikasi ulang sebelum tiap fase)

- Laravel **13.17**, PHP 8.3; app berada di `_main_app/`.
- `player_profiles` telah memiliki `ign`, `delta_force_uid`, `player_type` (`competitive|casual|trial`), `preferred_class`, `rank_tier`, `discord_tag`, `avatar_url`, `status` (`active|inactive|benched`). `ign` unik; UID nullable dan unik.
- Halaman `/management/players` sudah punya pencarian/filter, edit dossier, assign squad, dan promote trial. Namun belum ada form khusus tambah pemain satu per satu.
- Struktur squad/model dan scrim sudah ada. Migrasi scrim menyimpan tanggal/waktu, lawan, format, room ID/password, status, notes; RSVP dan tabel hasil juga tersedia. Audit controller dan Blade aktual untuk memastikan batas akses sebelum memakai fitur.
- Login saat ini berbasis email; migrasi `users.role` memakai nilai `superadmin|manager|coach|player|casual`, sehingga klaim/konvensi lain pada docs tidak boleh diasumsikan benar. Solusi login username tanpa email perlu desain kompatibel dengan akun staff yang ada.
- Ada password default `password123` pada alur approve rekrutmen yang perlu ditangani sebelum membuat akun member nyata.
- Layout masih memuat Tailwind CDN sementara `package.json` menyebut Tailwind 4/Vite. Tidak termasuk scope kecuali diperlukan oleh fase dan disetujui.
- SheetJS sudah dipakai di randomizer untuk ekspor dan contoh template; jangan menambah dependency Excel baru sebelum memeriksa aset/library yang sudah ada.
- `.env` ada secara lokal dan telah di-untrack di worktree sekarang serta aturan `.env` tersedia di `.gitignore`. **Karena pernah masuk riwayat Git, untrack tidak menghapus rahasia dari commit lama**. Rotasi kredensial terkait harus dipertimbangkan; jangan menampilkan, menyalin, atau mengirim nilainya.
- Status worktree saat pengecekan terakhir memuat perubahan `.env` staged deletion, `.gitignore` modified, dan dua dokumen catatan untracked. Jangan membuang atau me-reset perubahan ini.

---

## D. Fase roadmap (TODO)

### Phase 0 — Audit dan keamanan (ditunda sebagian)
**Status:** audit awal dilakukan; remediasi `.env` ditunda atas permintaan user agar diskusi fitur berlanjut. Tidak ada deploy atau operasi database produksi.
- [x] `.env` lokal tetap ada, di-ignore, tidak tracked pada index saat pemeriksaan.
- [x] `.env.example` dibersihkan dari detail koneksi produksi dan nilai password nonkosong yang diperiksa.
- [x] Tercatat `.env` pernah ada dalam 3 commit; ini tetap berisiko sampai kredensial aktif dirotasi.
- [ ] Rotasi kredensial yang pernah terpapar melalui panel layanan; **ditunda**, jangan mulai tanpa persetujuan/instruksi user.
- [ ] Penghapusan rahasia dari riwayat Git hanya setelah koordinasi; **ditunda**, jangan rewrite/force-push.
- [ ] Audit lengkap login/RBAC, routes, middleware, model dan test sebelum fase akun member.
- [ ] Tinjau status Git dan perubahan terdahulu sebelum aksi commit.

**Selesai bila:** kredensial aktif dirotasi dan penanganan riwayat Git diputuskan bersama. Phase 0 belum dianggap tuntas.

### Phase 1 — Pendataan roster minimal (login member masih usulan untuk ditunda)
**Tujuan:** staff dapat menyimpan dan merawat data roster. Rekomendasi: jangan dulu membuat akun login massal; akun member dan dashboard dikerjakan setelah pendataan berjalan. Ini usulan AI, belum diputuskan user.
- [ ] Terima dan konfirmasi format data roster lengkap dari user sebelum menetapkan template Excel atau form.
- [ ] Rancang model hubungan pemain, divisi, team, starter/cadangan mengikuti data final. Pastikan satu pemain dapat ada dalam lebih dari satu squad/divisi hanya jika user menghendaki.
- [ ] Rancang form staff tambah pemain satu per satu; validasi unik IGN/UID dan semua enum/status.
- [ ] Rancang template Excel LX + petunjuk format/kolom wajib, nilai enum yang diterima, contoh satu baris, dan aturan foto/avatar.
- [ ] Rancang alur upload → validasi server-side → preview dengan ringkasan + error per baris → konfirmasi → transaksi atomik.
- [ ] Tolak seluruh import bila ada data invalid/duplikat; cegah file terlalu besar, MIME palsu, formula injection bila ekspor CSV/XLSX, dan penyalahgunaan upload.
- [ ] Rancang admin membuat akun member terpisah dan menautkannya ke player profile. Cara login (username/email), akun staff yang sudah ada, dan mekanisme akses/password awal yang aman masih perlu diputuskan. Jangan simpan atau kirim kredensial di roster, chat, atau dokumen proyek.
- [ ] Pertahankan login akun staff yang ada dan mencegah eskalasi hak akses.
- [ ] Halaman roster publik memperlihatkan foto + nickname/IGN; tentukan foto default dan aturan visibilitas foto bersama user.
- [ ] Buat member dashboard minimal sesuai matriks akses yang disetujui; jangan tampilkan detail scrim privat.
- [ ] Tambahkan test fitur untuk input satuan, import valid/invalid/duplikat/all-or-nothing, akun member, otorisasi per role, roster publik dan privasi.
- [ ] Dokumentasikan perubahan dan hasil verifikasi fase.

**Selesai bila:** staff bisa input satuan dan bulk import aman; invalid/duplikat tidak menyimpan sebagian data; akun dibuat manual dan bisa login; roster publik menampilkan foto+IGN; akses ditolak dengan benar di backend.

### Phase 2 — Schedule availability, scrim & catatan hasil
**Tujuan:** publik dapat melihat ketersediaan tanggal; pengurus dan pemain terkait mengelola detail scrim dengan aman.
- [ ] Bedakan data **availability publik** dari **detail scrim internal**; desain hanya mempublikasikan tanggal/jam/status available atau booked yang disetujui.
- [ ] Halaman schedule publik tanpa login, mobile-friendly, menampilkan tanggal/waktu dan status availability; tidak membocorkan room credential, catatan, lineup atau detail privat.
- [ ] Staff membuat/mengubah/membatalkan scrim dan menetapkan mode/divisi, lawan, jadwal serta pemain yang relevan.
- [ ] Dukungan lineup campuran competitive + trial dan ketersediaan tidak penuh.
- [ ] RSVP pemain berwenang: attending / tentative / absent; staff melihat ringkasan readiness dan dapat menyusun lineup.
- [ ] Detail scrim hanya untuk pengurus dan pemain competitive yang terkait; trial yang dilibatkan mendapat akses terbatas sesuai keputusan user. Casual tidak mendapat akses scrim secara otomatis.
- [ ] Lindungi room ID/password dan data internal dengan otorisasi server-side; jangan hanya menyembunyikan elemen di Blade/JS.
- [ ] Catat hasil scrim (score/maps, bukti atau VOD opsional sesuai konfirmasi) dan evaluasi coach; tentukan mana yang privat vs publik.
- [ ] Pertimbangkan audit trail perubahan jadwal, lineup, RSVP, dan hasil.
- [ ] Test akses guest, member casual, competitive terkait/tidak terkait, trial terkait/tidak terkait, coach, manager, superadmin.
- [ ] Dokumentasikan dan verifikasi fase.

**Selesai bila:** jadwal availability dapat dilihat publik; detail hanya terlihat pihak yang berhak; scrim campuran trial/competitive berjalan; catatan hasil tersimpan; skenario privasi/akses teruji.

### Phase 3 — Rekrutmen baru & jalur casual → trial
**Tujuan:** calon member mengajukan diri; staff meninjau dan meneruskan kandidat ke komunitas/competitive dengan alur akun yang aman.
- [ ] Audit form dan triage recruitment yang sudah ada, termasuk notifikasi Discord.
- [ ] Definisikan status aplikasi, data minimum, persetujuan privasi, dan retensi data kandidat.
- [ ] Tentukan apakah approval membuat player profile saja dahulu atau admin juga membuat akun (keputusan dasar: akun dibuat admin terpisah; jangan otomatis memberi password default).
- [ ] Approval untuk trial menghasilkan `player_type=trial` dan jalur evaluasi menuju competitive; penolakan tidak membuat akun.
- [ ] Hindari duplikasi berdasarkan IGN/UID dan tautkan aplikasi ke profil yang sudah ada dengan konfirmasi staff.
- [ ] Pastikan pengiriman kredensial/password awal aman dan password dapat diganti.
- [ ] Test approval/reject, data duplikat, akses staff, notifikasi gagal, dan pembuatan akun.
- [ ] Dokumentasikan dan verifikasi fase.

**Selesai bila:** calon member dapat mengajukan rekrutmen; staff memproses status; kandidat diterima tercatat sebagai trial tanpa akun/password default; promosi mengikuti persetujuan staff.

### Phase 4 — Operasi roster kompetitif & struktur formasi umum
**Tujuan:** manajemen squad/divisi konsisten untuk kebutuhan Detonation, Operation, dan bentuk roster Warfare yang disetujui.
- [ ] Implementasikan batas roster/divisi hanya setelah user mengonfirmasi apakah angka merupakan hard limit atau panduan.
- [ ] Dukung lebih dari satu team per divisi jika dikonfirmasi; starter/cadangan per divisi.
- [ ] Tentukan aturan satu pemain di beberapa divisi/team, transfer, swap, histori, dan konflik jadwal.
- [ ] Tambahkan aksi transfer/swap dengan validasi kapasitas dan konfirmasi sebelum perubahan; jangan memindahkan semua anggota lewat aksi ambigu.
- [ ] Tampilkan roster publik sesuai kebijakan foto/nickname; jangan bocorkan data login/kontak privat.
- [ ] Test kapasitas penuh, transfer, swap, cadangan dan rollback.

**Selesai bila:** struktur umum sesuai aturan final, tidak melebihi kapasitas yang disepakati, dan perubahan roster dapat dilacak.

### Phase 5 — Warfare faction/team khusus (ditunda)
**Tujuan:** menangani pembagian 25 anggota menjadi 20 pemain dalam lima team beranggotakan empat + 5 cadangan fleksibel.
- [ ] Klarifikasi makna “satu fraksi” dan hubungan fraksi ↔ team; catatan user saat ini masih ambigu.
- [ ] Klarifikasi apakah team kelima berisi empat pemain aktif atau jumlah lima team termasuk cadangan; angka awal menyebut 5 team × 4 = 20 inti, plus 5 reserve.
- [ ] Tetapkan apakah reserve ditugaskan sementara ke team saat match atau permanen.
- [ ] Definisikan transfer satu pemain, swap, dan perpindahan satu team penuh (contoh Team 1 ↔ Team 4), termasuk aturan kapasitas/otorisasi dan histori.
- [ ] Bangun hanya sesudah fase roster umum dan desain Warfare disetujui.

**Selesai bila:** aturan team/faction dikunci bersama user dan skenario reserve/transfer/swap lulus test.

### Phase 6 — Draw room live, bracket/fitur lanjutan (rencana masa depan)
- [ ] Hanya mulai bila user memanggil fase ini secara eksplisit.
- [ ] Brainstorming/desain independen: aturan veto/pick map, integritas undian, audit, akses penonton, skor, bracket, dan privasi.
- [ ] Implementasi LX orisinal, tidak menyalin sistem/kode/desain SCP Alliance.

---

## E. Keputusan dan pertanyaan terbuka — jangan tebak

### Sudah dikunci
- [x] Platform promosi + komunitas + manajemen member/scrim/rekrutmen.
- [x] Prioritas: pendataan/member secukupnya → scrim/schedule → recruitment.
- [x] Admin menyiapkan akun member saat diperlukan; roster Excel tidak membuat akun otomatis.
- [x] Roster publik menampilkan foto + nickname/IGN.
- [x] Jadwal availability scrim dapat dilihat publik.
- [x] Detail scrim hanya untuk pengurus dan pemain competitive yang bersangkutan; scrim boleh campuran trial.
- [x] Trial yang dipilih masuk lineup hanya melihat detail yang dibutuhkan untuk bermain; catatan internal lain tetap tersembunyi.
- [x] Excel roster all-or-nothing; preview/validasi; duplicate IGN/UID menolak seluruh batch.
- [x] Draw room live bukan fase awal.
- [x] Struktur khusus Warfare ditunda.

### Belum terkunci — kumpulkan sebelum fase terkait
- [ ] Format lengkap player roster/kolom Excel dan arti tiap nilai.
- [ ] Akses casual dan detail akses member di luar keputusan spesifik di atas.
- [ ] Cara login member (username/email), dampak ke akun staff yang sudah ada, dan mekanisme provisioning/reset akun.
- [ ] Detail availability publik (belum diputuskan; jangan tebak): apakah menampilkan slot available saja atau semua status, tanggal saja atau tanggal+jam, serta cara tim lawan menghubungi LX.
- [ ] Apakah jadwal scrim selesai atau hasil tertentu boleh tampil publik.
- [ ] Data hasil scrim yang perlu disimpan dan mana yang boleh dipublikasi.
- [ ] Aturan kapasitas roster: hard limit vs target, serta divisi/team yang bisa berbagi pemain.
- [ ] Makna final struktur Warfare, reserve, transfer/swap.
- [ ] Skala foto/avatar, unggah lokal vs URL, persetujuan tampil publik.
- [ ] Rotasi kredensial yang pernah berada dalam riwayat `.env`.
- [x] User mengonfirmasi TBX adalah Luxury Elite sebelum berganti nama.
- [x] Arahan konten landing: siapkan blok legacy orisinal “TBX → Luxury Elite”; belum implementasi karena coding ditunda.
- [ ] Konfirmasi detail klaim prestasi (event/tanggal/tim/placement) sebelum publikasi; halaman lama bukan verifikasi independen.
- [ ] Konfirmasi aset sertifikat/foto yang akan dipakai.
- [ ] Jangan menyalin otomatis roster pemain TBX; gunakan roster LX terkini yang sudah dikonfirmasi.

---

## F. Aturan kerja AI per fase

Saat user meminta fase tertentu:
1. Identifikasi nomor/nama fase dan cakupan; jangan memulai fase lain.
2. Baca ulang dokumen ini, `VISI_PLATFORM.md`, `REFERENCE_SCP_ALLIANCE.md`, instruksi `AGENTS.md`, dan kode yang disentuh.
3. Muat skill yang relevan. Untuk perubahan produk, brainstorming dan design doc/approval berlaku sebelum coding; jangan menganggap backlog ini sebagai approval design.
4. Jika keputusan terbuka mengubah implementasi, tanyakan satu per satu atau catat terbuka saat user minta berhenti. Jangan mengarang jawaban.
5. Sebelum coding: tampilkan desain fase tersebut dan minta approval eksplisit. User menyatakan akan berpindah ke model lebih tinggi sebelum coding.
6. Setelah disetujui: buat plan fase, implementasikan hanya scope fase, tes dengan output nyata, audit keamanan/akses, dan update dokumentasi.
7. Jangan deploy, commit/push, atau mengubah data produksi tanpa instruksi jelas untuk tindakan itu.
8. Setelah fase: laporkan perubahan, pengujian, sisa pekerjaan; tandai TODO hanya setelah kriterianya benar-benar terverifikasi.

**Cara memanggil nanti:** “Jalankan Phase 1 dari `TODO_PLATFORM.md`; mulai dari review dan design dulu, jangan coding sampai saya setujui.”