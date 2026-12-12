# Panduan UI/UX Design — ArtikelRMA (Untuk Google Stitch)

Dokumen ini berisi spesifikasi desain, *design system*, daftar halaman, serta **prompt siap pakai** untuk membuat dan mengeksplorasi UI/UX aplikasi **ArtikelRMA** di **Google Stitch**.

---

## 1. Gambaran Umum Aplikasi

**ArtikelRMA** adalah platform website artikel simpel dengan dukungan multi-bahasa (**ID / EN**), pencarian artikel dengan *trending dropdown*, komentar pembaca, manajemen profil, *live chat* Customer Service, serta dashboard Admin untuk mengelola konten.

### Aktor & Hak Akses
| Aktor | Halaman & Fitur Utama |
| :--- | :--- |
| **Guest (Publik)** | Beranda daftar artikel, Searchbar + Trending Artikel, Detail artikel & baca komentar, Login, Register, Ubah Bahasa (`ID/EN`), Footer Kontak. |
| **User (Pembaca)** | Semua fitur Guest + Menulis komentar pada artikel, Pengaturan Profil (foto profil, nama, email, kata sandi), Live Chat Customer Service dengan Admin. |
| **Admin** | Semua fitur User + Dashboard CRUD Artikel (dengan upload gambar sampul), Moderasi/Hapus Komentar, CRUD Menu Navigasi Navbar, CRUD Kontak Footer, Inbox & Balas Chat Customer Service. |

---

## 2. Design System & Gaya Visual

* **Tema:** Editorial Modern, Minimalis, Bersih (*Clean Light Mode*)
* **Warna Utama (Primary):** Indigo (`#4F46E5` / `indigo-600`, hover `#4338CA` / `indigo-700`)
* **Warna Latar & Permukaan:**
  * Background utama: `#F8FAFC` (`slate-50`)
  * Card / Surface: `#FFFFFF` (`white`) dengan border `#E2E8F0` (`slate-200`)
* **Warna Teks:**
  * Heading: `#0F172A` (`slate-900`)
  * Body: `#334155` (`slate-700`) / `#475569` (`slate-600`)
  * Muted / Timestamp: `#64748B` (`slate-500`)
* **Warna Semantik:**
  * Sukses / Aktif: Emerald (`#059669` / `emerald-50`)
  * Peringatan / Badge Unread / Hapus: Rose (`#E11D48` / `rose-600`)
* **Tipografi:** `Instrument Sans` / `Inter` / `Plus Jakarta Sans` (sans-serif modern, terbaca jelas untuk artikel panjang)
* **Bentuk & Radius:**
  * Card: `rounded-2xl` (16px) dengan `shadow-sm`
  * Input & Button: `rounded-xl` (12px)
  * Avatar & Floating Button: `rounded-full`

---

## 3. Struktur Layout Global (Hadir di Semua Halaman)

1. **Sticky Top Navbar**
   * **Kiri:** Logo `A` + `ArtikelRMA`, menu `Beranda`, dan tautan navigasi dinamis hasil CRUD Admin (mis. `Tentang`). Jika login sebagai Admin, tampilkan menu `Kelola Artikel`, `Moderasi Komentar`, `Kelola Navigasi`, `Kelola Kontak`, dan `CS Chat` (dengan badge angka pesan belum dibaca).
   * **Tengah:** Searchbar dengan dropdown **Trending Artikel** (menampilkan 5 artikel terpopuler berdasarkan jumlah komentar saat input difokuskan).
   * **Kanan:** Switcher bahasa `ID | EN`, Avatar + Nama User (tautan ke Profil), tombol `Keluar` (atau `Masuk` & `Daftar` untuk Guest).
   * **Mobile:** Hamburger menu responsif berisi searchbar, navigasi, bahasa, dan akun.
2. **Floating Customer Service Button**
   * Tombol mengambang di pojok kanan bawah (`Customer Service` / `CS Chat` dengan ikon chat) untuk akses cepat ke halaman percakapan dengan Admin.
3. **Footer Dinamis**
   * Bagian atas footer menampilkan blok **Hubungi Kami** berisi chip/tombol kontak aktif (Email, Instagram, WhatsApp, dll.) yang dikelola Admin.
   * Bagian bawah menampilkan copyright.

---

## 4. Daftar Layar (Screens) yang Perlu Dibuat di Stitch

### A. Layar Publik & Autentikasi
1. **Home / Article Feed (`/`)**
   * Header halaman: Judul *"Artikel Terbaru"*, subjudul singkat, dan searchbar sekunder.
   * Grid 3 kolom (desktop), 2 kolom (tablet), 1 kolom (mobile) berisi *Article Card*: gambar sampul 16:9, nama penulis, waktu relatif, judul artikel, cuplikan konten (3 baris), jumlah komentar, dan link *"Baca selengkapnya →"*.
   * Pagination di bagian bawah.
2. **Article Detail & Comments (`/articles/{slug}`)**
   * Tombol kembali ke daftar artikel.
   * Artikel dalam container `max-w-3xl`: Judul besar, metadata penulis & tanggal, gambar sampul lebar penuh, dan isi artikel yang nyaman dibaca.
   * Bagian Komentar di bawah artikel: form textarea + tombol *"Kirim Komentar"* (atau box ajakan Login/Daftar untuk Guest), diikuti daftar kartu komentar (avatar user, nama, badge `Admin` jika admin, waktu, isi komentar, dan tombol *Hapus* dengan konfirmasi inline khusus Admin).
3. **Login (`/login`) & Register (`/register`)**
   * Card terpusat (`max-w-md`), judul, subjudul, input bersih dengan label jelas, tombol submit lebar penuh (`indigo-600`), dan tautan pindah antara Login & Register.

### B. Layar User & Profil
4. **Profile Settings (`/profile`)**
   * Dua card bertumpuk (`max-w-3xl`):
     * **Card 1 — Informasi Profil:** Preview foto profil bulat (atau inisial), input upload file foto, checkbox *"Hapus foto profil saat ini"*, input Nama Lengkap & Email, badge peran akun (`USER` / `ADMIN`), tombol *"Simpan Profil"*.
     * **Card 2 — Ubah Kata Sandi:** Input Kata Sandi Saat Ini, Kata Sandi Baru, Konfirmasi Kata Sandi Baru, tombol *"Perbarui Kata Sandi"*.
5. **Customer Service Live Chat (`/support`)**
   * Container chat (`max-w-3xl`) dengan area riwayat pesan *scrollable* (bubble kanan berwarna Indigo untuk pesan User, bubble kiri berwarna Putih dengan badge `Admin` untuk balasan Admin, lengkap dengan jam kirim).
   * Input bar di bagian bawah + tombol *"Kirim"*.

### C. Layar Dashboard Admin
6. **Manage Articles (`/admin/articles`) + Create/Edit Form**
   * Header dengan judul, tombol *"Moderasi Komentar"*, dan tombol utama *"+ Tambah Artikel"*.
   * Tabel responsif: Thumbnail sampul + Judul + Slug, Penulis, Jumlah Komentar, Tanggal, Aksi (`Edit`, `Hapus` dengan konfirmasi inline *"Ya, Hapus | Batal"*).
   * Halaman Create/Edit: Input Judul, Upload Gambar Sampul + *live preview* (+ opsi hapus gambar saat edit), Textarea Konten Artikel.
7. **Moderate Comments (`/admin/comments`)**
   * Tabel daftar komentar: Nama Pengguna, Judul Artikel (tautan), Isi Komentar, Waktu, Aksi Hapus dengan konfirmasi inline.
8. **Manage Navigation (`/admin/navigations`) & Manage Contacts (`/admin/contacts`)**
   * Tabel manajemen item dengan kolom Urutan, Label, Tipe/URL, Status badge (`Aktif` hijau / `Nonaktif` abu-abu), dan aksi Edit/Hapus.
   * Form Create/Edit sederhana dengan toggle/checkbox aktif.
9. **Admin Customer Service Inbox (`/admin/support` & `/admin/support/{user}`)**
   * **Inbox:** Daftar thread percakapan pengguna dengan nama, email, badge merah jumlah pesan belum dibaca (`X baru`), cuplikan pesan terakhir, waktu, dan tombol *"Buka Chat →"*.
   * **Thread Chat:** Tampilan bubble chat dua arah (Admin di kanan warna Indigo, User di kiri warna Putih) + form balas pesan di bagian bawah.

---

## 5. Prompt Siap Pakai untuk Google Stitch

Salin dan tempel prompt di bawah ini satu per satu ke **Google Stitch** untuk menghasilkan desain UI per layar secara konsisten:

### Prompt 1 — Home / Article Feed + Navbar & Trending Search Dropdown
> Design a clean, modern editorial web application homepage named "ArtikelRMA" using a light theme (`#F8FAFC` background, `#FFFFFF` cards, `#E2E8F0` borders, `#4F46E5` Indigo primary accent, Instrument Sans typography).
> Include a sticky top navbar with: brand logo "ArtikelRMA" on the left, navigation links ("Beranda", "Tentang"), a centered search bar showing an open dropdown card titled "Trending Artikel" listing 5 popular articles with comment counts, and on the right a compact "ID | EN" language switcher, "Masuk" button, and primary "Daftar" button.
> Main content: page header "Artikel Terbaru" with subtitle, followed by a 3-column responsive grid of article cards (`rounded-2xl`). Each card has a 16:9 cover image, author name, relative timestamp, bold article title, 3-line excerpt, comment count, and "Baca selengkapnya →" link.
> Bottom-right: floating pill button "Customer Service" in Indigo.
> Footer: "Hubungi Kami" section with clickable contact pills for Email, Instagram, and WhatsApp, plus a subtle copyright line.

### Prompt 2 — Article Detail & Comments
> Design the article detail page for "ArtikelRMA" matching the same clean light editorial design system (`#F8FAFC` background, `#FFFFFF` surface, `#4F46E5` Indigo accent).
> Centered single-column reading container (`max-w-3xl`): back link "← Kembali ke daftar artikel", large article title, author name and publish date, wide rounded cover image, and clean readable article body text.
> Below the article, a "Komentar" card with a comment textarea and Indigo "Kirim Komentar" button, followed by comment items showing circular user avatar, commenter name, optional "Admin" pill badge, timestamp, comment text, and subtle inline "Hapus" moderation action.

### Prompt 3 — Profile Settings Page
> Design a Profile Settings page (`/profile`) for "ArtikelRMA" in a centered `max-w-3xl` layout with two stacked white `rounded-2xl` cards on `#F8FAFC` background.
> Card 1 ("Informasi Profil"): circular avatar preview on the left with file upload button and "Hapus foto profil saat ini" checkbox on the right, 2-column inputs for "Nama Lengkap" and "Email", account role badge ("USER"), and Indigo "Simpan Profil" button.
> Card 2 ("Ubah Kata Sandi"): inputs for "Kata Sandi Saat Ini", "Kata Sandi Baru", and "Konfirmasi Kata Sandi Baru", with a dark slate "Perbarui Kata Sandi" button.

### Prompt 4 — Customer Service Live Chat (User & Admin View)
> Design a clean Customer Service live chat interface for "ArtikelRMA" (`max-w-3xl` centered card).
> Header shows "Customer Service" and subtitle. Inside a soft `#F8FAFC` scrollable message area, display two-sided chat bubbles: Indigo `#4F46E5` right-aligned bubbles for outgoing messages and white bordered left-aligned bubbles for incoming replies with sender name, "Admin" badge, and timestamp.
> Bottom bar: rounded text input "Tulis pesan untuk Admin..." and Indigo "Kirim" button.

### Prompt 5 — Admin Dashboard (Manage Articles, Navigation & Contacts)
> Design an Admin Dashboard table view for "ArtikelRMA" (`max-w-6xl` container) with the admin top navbar ("Kelola Artikel", "Moderasi Komentar", "Kelola Navigasi", "Kelola Kontak", "CS Chat" with a rose unread count badge `2`).
> Page header with title "Kelola Artikel", secondary button "Moderasi Komentar", and primary Indigo "+ Tambah Artikel" button.
> Clean white `rounded-2xl` table card with columns: Cover Thumbnail + Title + Slug, Author, Comments Count, Date, and Actions ("Edit" in Indigo, "Hapus" in Rose with an inline confirmation state "Ya, Hapus | Batal").
