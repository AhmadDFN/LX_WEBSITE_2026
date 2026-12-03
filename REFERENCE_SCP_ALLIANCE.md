# REFERENCE: S.C.P Alliance — catatan observasi fitur

> **Status:** Catatan observasi publik. Bukan salinan kode, CSS, atau desain.
> **Sumber:** https://www.scpalliance.com/ (studi fitur, Des 2026)
> **Hak cipta:** © 2026 S.C.P Alliance (ifairi). Situs menyatakan kode, desain, sistem draw, dan layar broadcast **proprietary**; menyalin/meniru tanpa izin tertulis dilarang (`/llms.txt`, `/legal/`). Catatan ini hanya mendeskripsikan **apa yang situs lakukan**, sebagai acuan konsep. Implementasi LX dibangun sendiri.

---

## 1. Ringkasan produk

Website komunitas **Delta Force Mobile** (Indonesia) yang menggabungkan:

- profil aliansi lintas clan (bukan satu clan tunggal),
- sistem turnamen + **draw room** (pengundian lawan/bracket yang terverifikasi),
- **broadcast overlay** untuk OBS,
- halaman member dengan sistem poin & penarikan reward.

Tech stack teramati: **static HTML + vanilla JS**, data di **Supabase** (Postgres + auth), tanpa framework frontend. Tiap fitur dimuat sebagai file JS terpisah (`draw-core.js`, `bracket-core.js`, `rooms.js`, `picker.js`, `schedule.js`, `protocol.js`, dll). CSS dipisah per modul (`tactical.css`, `hud.css`, `tournament-teaser.css`, ...). Semua aset pakai cache-busting `?v=<hash>`, dan ada sistem i18n (`i18n-data.js`, 53 KB string) — situs berbahasa Indonesia dengan lapisan terjemahan.

## 2. Peta halaman

| Path | Fungsi |
|---|---|
| `/` | Landing: hero, hasil scrim terbaru, profil aliansi, roster carousel, jadwal, protokol, mapping, teaser turnamen, statistik player, form pengajuan scrim |
| `/player/` | Login member (username + password, **tanpa email**), lihat poin, ajukan penarikan, "masuk sebagai admin" |
| `/tournament/` | Daftar match turnamen: statistik (total / belum draw / live / selesai), jadwal, blok "draw locked", form "Match baru", login admin, mode penonton + fullscreen |
| `/tournament/event.html?e=<nama>` | Detail satu event/turnamen (jadwal match, bracket, hasil draw) |
| `/news/` | Kabar |
| `/guide/` | Panduan (termasuk `guide_videos`) |
| `/legal/` | Syarat pakai & hak cipta |

Navigasi publik: Beranda, Kabar, Panduan, Tournament, Discord, Masuk, TikTok.

## 3. Model data teramati (nama tabel Supabase)

- `members` — anggota aliansi (roster)
- `teams` — tim/clan peserta (`team_a`, `team_b`, masing-masing + `_logo`)
- `matches` — match turnamen: `event_name`, `event_date`, `match_time`, `room_code`, `status`
- `game_results` — hasil per game: `result_image_path`, `stats`
- `schedule_entries` — jadwal rutin: `schedule_kind` (`weekly`), `weekday`, `start_time`, `end_time`, `open`, `operation_type`, `details`, `notes`, `published`, `sort_order`
- `draw_rooms` — ruang undian per match
- `draw_brackets` / `bracket_id` — bracket per event
- `draw_leagues` — liga
- `draw_state`, `draw_commit`, `draw_ints`, `draw_secret_new`, `draw_secret_reveal` — state mesin undian (seed, commit, reveal)
- `team_draws` — hasil undian per tim
- `player_accounts` — akun login member
- `reward_withdrawals` — pengajuan penarikan poin
- `news_posts` — berita
- `guide_videos` — video panduan
- `stats` — statistik player

## 4. Alur "Draw Room" (fitur paling khas)

Tujuan: dua tim mengundi map + sisi secara **adil dan tidak bisa dicurangi**, disiarkan live ke penonton.

Status room: `pending` ("Belum draw") → `drawing` ("Live") → `drawn` ("Siap main").

Mekanik teramati:
- Room terikat ke satu match (`room_code`, mis. `X1`), punya format dan `ban_count` (jumlah ban) — label UI: `BO3 · 3 BAN`.
- Per game: satu map dipilih dari map pool, plus **decider** (map penentu, hanya dimainkan bila skor 1-1) dan **sisi** serang/bertahan (`attacker` A/B → "X attack · Y defend").
- Veto/ban bergantian (BAN, PICK, SIDE).
- Perlindungan anti-curang: state undian disimpan dengan pola **commit → reveal** (`draw_secret_new`, `draw_secret_reveal`, `draw_commit`) — hasil undian di-lock sebelum terlihat, lalu dibuka.
- Setelah `drawn`: tombol admin `Atur / Lihat hasil / Draw ulang / Input skor`. Input skor hanya boleh saat room selesai draw.
- Penonton bisa menonton room (`mode penonton`, fullscreen); room yang belum selesai draw tidak bisa ditonton.
- Reset room menghapus hasil draw, bukan match.

## 5. Alur bracket & liga

- Bracket per event (`draw_brackets`), tahap: Quarterfinal → Semifinal → Final.
- Liga/group stage (`draw_leagues`, `Group A` / `Group B`), hasil undian per tim (`team_draws`).
- Bracket dan liga punya status publikasi — publik melihat "belum dipublikasikan" sampai admin publish.

## 6. Halaman member & reward

- Login **username + password saja** (tanpa email) — akun dibuat admin, password sementara diberikan manual. Ini pilihan privasi sadar: anggota tak perlu menyerahkan email.
- Isi halaman: poin kontribusi, ajukan penarikan, status pengajuan (`reward_withdrawals`).
- Ada pintu terpisah "masuk sebagai admin".

## 7. Jadwal rutin (schedule)

Entri jadwal mingguan: `schedule_kind=weekly`, `weekday` (0=Minggu), `start_time`/`end_time`, `open` (slot masih bisa diisi lawan), `operation_type` ("SCRIM MATCH"), `details` (lawan atau "belum ditentukan"), `notes` (map, tiebreaker, map banned, sisi awal), `published`, `sort_order`. Slot `open` = tantangan terbuka ("Lawan belum ditentukan", "Mencari lawan").

## 8. Catatan desain yang layak ditiru (konsep, bukan visual)

1. **Draw terverifikasi** lebih menarik daripada bracket yang di-generate otomatis — penonton melihat prosesnya live.
2. **Jadwal open slot** memungkinkan clan lain menantang tanpa form manual.
3. **Login tanpa email** menurunkan gesekan komunitas gaming.
4. **Data-driven**: semua konten (roster, jadwal, kabar, panduan) dari DB, HTML hanya kerangka; ada `data-runtime.js` sebagai satu lapisan akses data.
5. **Modular per fitur**: satu file JS + satu file CSS per kapabilitas, bukan satu bundel besar.
6. **Broadcast overlay** terpisah dari situs publik — layar OBS punya halaman sendiri, bukan screenshot halaman web.

## 9. Batas yang tidak boleh disalin

Kode, CSS, animasi, teks, dan desain visual S.C.P **tidak boleh** dipakai ulang. Yang boleh diambil untuk LX: **daftar fitur dan alur kerja** di atas, lalu dibangun sendiri di Laravel dengan bahasa desain LX (dark-gold `#020612`).