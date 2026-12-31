---
title: Kebijakan privasi
description: Data yang dikumpulkan TablePro, tujuan, penerima, masa penyimpanan, pilihan dan hak Anda.
updatedAt: "2027-01-01"
---

Kebijakan ini mencakup TablePro untuk Mac, Windows, Linux, iPhone dan iPad; tablepro.app; docs.tablepro.app; serta layanan akun, pembelian, dukungan dan newsletter. [Inventaris teknis](https://docs.tablepro.app/account/privacy) memuat kolom, tujuan jaringan dan kontrol. Kode ada di [repositori publik]({github}). Akun TablePro juga merupakan akun untuk OSMates, jadi kebijakan ini mencakup apa yang dikirim OSMates ke akun itu dan pembelian OSMates. [Kebijakan privasi OSMates](https://osmates.com/privacy) mencakup aplikasi dan situsnya.

## Ringkasan {#summary}

Kueri dan hasil biasa berjalan antara perangkat dan database Anda. Data penggunaan tidak memuat SQL, baris atau kredensial. Konten yang Anda pilih untuk disinkronkan dengan TablePro Sync atau diterbitkan ke Team Library berbeda: konten itu disimpan di server kami, atau di server organisasi Anda bila Anda memakainya. Konten TablePro Sync dikirim ke sana terenkripsi end-to-end, dan kami tidak dapat membacanya; kami tetap melihat metadata, seperti berapa banyak item dari tiap jenis yang Anda sinkronkan, perkiraan ukurannya dan kapan item itu berubah. Konten Team Library tetap dapat kami baca, kecuali kata sandinya, yang dikirim terenkripsi end-to-end. [Tautan berbagi](#shared-links) juga disimpan di server kami: kami dapat membacanya, dan siapa pun yang memiliki tautannya dapat membukanya, dengan kata sandi bila Anda menetapkannya. Konten yang Anda kirim ke dukungan atau bagikan ke AI dan alat eksternal diterima oleh pihak tersebut.

Data penggunaan Mac, Windows, dan Linux aktif secara bawaan, dengan sakelar untuk mematikannya. Versi Windows hingga 0.1.1 tidak mengirimnya. Aplikasi iPhone/iPad yang dirilis hanya mengirim setelah persetujuan. Analitik langsung dapat dikaitkan dengan akun dan pembelian. Mematikannya tidak menghentikan permintaan akun atau analitik server.

Situs mengukur kunjungan dan memuat Crisp di setiap halaman. Cookie Google Analytics memerlukan pilihan Anda. Newsletter mengukur pembukaan dan klik. Menghapus akun menyisakan beberapa catatan, termasuk di PostHog dan Crisp. Baca [penyimpanan](#retention) dan [hak](#rights). [Pengendali](#controller) menangani permintaan meski tanpa akun.

Satu akun TablePro melayani TablePro dan OSMates. Data akun kedua produk ada dalam satu database, peristiwa server menyebut produknya, dan ekspor serta penghapusan mencakup keduanya. Lihat [satu akun untuk kedua produk](#osmates).

<span id="contact"></span>

## Penanggung jawab {#controller}

{publisherName}, pengembang perorangan di {publisherCountry}, adalah pengendali data pribadi yang dijelaskan di sini. Hubungi [{email}](mailto:{email}). Kami tidak memiliki petugas perlindungan data. Untuk tim, kami mengendalikan catatan akun, undangan dan layanan. Konten Team Library diproses menurut instruksi tim; tim menentukan isi dan akses. {publisherName} juga membuat OSMates dan menjadi pengendali data OSMates di akun TablePro. Untuk laporan dari Mac milik tim OSMates, tim adalah pengendali dan kami pemrosesnya, seperti dijelaskan di [Laporan Mac ke tim OSMates](#osmates-team-macs).

<span id="lawful-basis"></span>

## Data dan tujuan {#data-use}

Untuk EEA dan Inggris, dasar hukum disebut per tujuan: kontrak (Pasal 6(1)(b)), kepentingan sah (6(1)(f)), persetujuan (6(1)(a)) atau kewajiban hukum (6(1)(c)). Kami tidak membuat keputusan otomatis dengan dampak hukum atau dampak penting serupa.

<span id="mac-account"></span>

### Akun dan perangkat {#account}

Penggunaan lokal gratis tidak memerlukan akun. Layanan akun memerlukan email. Kami menyimpan nama, bahasa, metode masuk, lisensi, pesanan, perangkat, peran dan seat tim. Pendaftaran perangkat Mac/Windows/Linux mengirim ID mesin, nama, platform dan versi aplikasi/sistem. Nama perangkat bisa memuat nama Anda. Ini terpisah dari data penggunaan. Tujuan dan dasarnya ialah menyediakan akun dan paket berdasarkan kontrak.

Masuk menggunakan tautan/kode email, passkey, Apple, GitHub atau Google. Catatan passkey memuat kunci publik, nama, status sinkronisasi dan tanggal penggunaan. Penyedia identitas memberikan ID dan email terverifikasi; Apple juga dapat memberikan nama. Token Apple dienkripsi dan dicabut saat dilepas atau akun dihapus. Perubahan akun dicatat dengan IP dan user agent. Kepentingan sahnya ialah mengamankan akun dan menyelidiki penyalahgunaan.

[Portal akun]({account}) menyediakan perubahan profil/metode masuk, pengelolaan perangkat, ekspor JSON dan penghapusan akun. Anda tidak bisa menghapus akun saat memiliki tim dengan anggota lain. Ekspor dan penghapusan mencakup TablePro dan OSMates: ekspor menandai setiap lisensi, perangkat dan seat dengan produknya, dan sebelum penghapusan portal menyebut setiap produk yang dimiliki akun. Penghapusan membatalkan setiap langganan aktif kedua produk, tanpa pengembalian dana. [Penyimpanan](#retention) menjelaskan sisanya.

### Satu akun untuk TablePro dan OSMates {#osmates}

Akun TablePro adalah satu akun untuk TablePro dan OSMates, di server yang sama. Data akun kedua produk ada dalam satu database. Profil, metode masuk dan keanggotaan tim berlaku untuk keduanya; lisensi, pesanan, perangkat dan seat masing-masing milik satu produk, dan seat di satu produk bukan seat di produk lain. Team Library, Pro untuk pelajar dan pengajar serta newsletter hanya milik TablePro.

Masuk di OSMates mendaftarkan Mac seperti dijelaskan di [akun](#account), dengan pengenal yang diturunkan dari UUID perangkat kerasnya, tidak pernah UUID itu sendiri. Mac lalu menerima lisensi OSMates-nya sebagai hak yang ditandatangani. Mac tanpa internet diaktifkan dengan file aktivasi yang dibuat untuk pengenalnya, berisi ID akun Anda dan lisensinya; kami menyimpan catatan setiap file. AWS KMS menandatangani hak dan file aktivasi OSMates, sehingga menerima isinya.

Akun dari layanan akun OSMates sebelumnya di account.osmates.com pindah ke akun TablePro menurut aturan berikut. Akun yang emailnya sama dengan email akun TablePro digabungkan ke akun itu jika kedua alamat terverifikasi. Akun tanpa kecocokan pindah sebagai akun tersendiri. Jika yang cocok hanya alamat yang belum terverifikasi atau cara masuk yang tertaut, kami menggabungkan akun itu ke akun tersebut secara manual atau meninggalkannya; akun yang ditinggalkan dihapus bersama basis data lama. Kami menyimpan ID akun lama yang terhubung ke akun untuk menemukannya saat dukungan, termasuk dari file aktivasi yang terbit sebelum perpindahan. Passkey untuk osmates.com tidak ikut pindah; buat yang baru di portal. Pemindahan dan penggabungan akun didasarkan pada kepentingan sah kami untuk menjaga satu akun per orang, beserta lisensi dan perangkatnya; Anda dapat menolaknya melalui [hak](#rights) Anda.

### Laporan Mac ke tim OSMates {#osmates-team-macs}

Pemilik dan admin tim OSMates dapat menyalakan laporan harian dari Mac tim. Mac hanya melapor jika menjalankan aplikasi OSMates resmi yang masuk dengan akun yang memiliki seat di tim itu, profil konfigurasi organisasi menyebut tim tersebut di Mac itu, dan pemilik atau admin menyetujui Mac itu di halaman Macs tim di portal. Sebelum itu Mac hanya meminta, dan tim melihat nama perangkatnya serta nama atau email anggotanya.

Laporan berisi versi, kanal dan edisi aplikasi; model, versi macOS, memori dan ruang kosong Mac, serta apakah kunci masuknya berada di Secure Enclave; setiap pengaturan terkelola yang berlaku, menurut nama dengan hash SHA-256 nilainya; hari dan hasil ekspor audit harian terakhir; jumlah mesin sementara; dan, untuk hingga 256 mesin lain, ID buram, sistem dan versi, asal pembuatannya, pengaturan jaringan, berbagi folder, clipboard dan sandbox, serta prosesor, memori dan ukuran disk. Laporan tidak berisi nama mesin, nama perangkat, path file, isi dari dalam mesin atau penggunaan. [Daftar OSMates](https://osmates.com/privacy/macs) menyebut setiap kolom.

Untuk laporan ini, tim menentukan apa yang dikumpulkan dan untuk apa, jadi tim adalah pengendali dan kami pemrosesnya. Kami menyimpannya di server OVH kami, menampilkannya kepada pemilik dan admin tim sesuai instruksi tim, dan tidak menggunakannya untuk hal lain. Laporan tidak pernah sampai ke PostHog atau Crisp, tidak pernah dikirim lewat email, dan tidak termasuk ekspor akun karena merupakan catatan tim. Peristiwa audit tim mencatat kapan Mac meminta, disetujui atau keluar, tanpa isi laporan. [Masa penyimpanan](#retention) menjelaskan kapan laporan dihapus.

### Pembelian {#purchases}

{merchant} (Polar Software, Inc.) adalah merchant of record dan penjual kembali. Mereka mengumpulkan nama, email, alamat tagihan dan pembayaran menurut ketentuannya. Mereka menangani pembayaran, pajak, kuitansi dan sengketa. Kami tidak pernah menerima detail kartu lengkap. {merchant} menjual TablePro dan OSMates. Mereka menyimpan satu catatan pelanggan per akun, dan satu per tim, untuk kedua produk, dan portal pelanggannya menampilkan pesanan keduanya.

Kami mengirim pembelian, bahasa, sumber kunjungan dan IP untuk checkout, pajak dan mata uang. Kami menerima detail pembeli/tagihan, jumlah, ID pesanan/langganan, perpanjangan, pembatalan dan pengembalian dana. Pesanan menyimpan email, negara, jumlah dan atribusi. Pembelian tamu membuat akun belum terverifikasi untuk email itu bila belum ada. Alasan/komentar pembatalan diteruskan ke {merchant} dan disimpan pada langganan. Pemrosesan memenuhi kontrak; catatan pajak/akuntansi memenuhi kewajiban hukum. Tanpa data wajib, checkout tidak selesai. Kelola tagihan di [portal {merchant}]({portal}); baca [ketentuan](/id/terms) dan [pengembalian dana](/id/refund-policy). Pembelian OSMates memerlukan akun yang sudah masuk; [ketentuan](https://osmates.com/terms) dan [kebijakan pengembalian dana](https://osmates.com/refund) OSMates berlaku untuknya.

### Pro untuk pelajar dan pengajar {#education}

Saat Anda mengajukan Pro untuk pelajar dan pengajar, kami menanyakan kelompok usia Anda (di bawah 13, 13 sampai 15, 16 sampai 17 atau 18 ke atas) dan, bila di bawah 18, apakah orang tua atau wali Anda setuju. Kami menyimpan kelompok usia dan jawaban itu, tidak pernah tanggal lahir, dan menolak siapa pun di bawah 13 tahun. Kami mencocokkan alamat email akun Anda dengan daftar publik domain sekolah, mengirim kode konfirmasi ke alamat itu, dan mencatat pada Lisensi domain sekolah yang memenuhi syarat. PostHog menerima domain itu, tidak pernah alamat Anda.

Jika alamat Anda tidak dapat diperiksa dengan cara itu, Anda dapat mengirim dokumen sekolah mulai usia 16 tahun. Kami menyimpan peran Anda (pelajar atau pengajar), nama lengkap, nama dan situs web sekolah, nomor induk pelajar hanya sebagai hash berkunci yang tidak dapat dibaca kembali, dokumen atau tautan ke halaman staf Anda, negara yang dilaporkan Cloudflare untuk permintaan itu, serta waktu dan versi teks persetujuan Anda. Kami menggunakannya untuk memutuskan apakah Anda memenuhi syarat, atas permintaan Anda, sebelum memberikan Lisensi; dasarnya ialah langkah yang Anda minta sebelum kontrak (Pasal 6(1)(b)), dan Anda juga memberikan persetujuan dalam formulir. Kami membandingkan sidik jari dokumen dan hash nomor induk pelajar dengan pengajuan akun lain untuk mencegah penyalahgunaan.

File menunggu di bucket Cloudflare R2 tersendiri, yang tidak di-backup, sampai kami memutuskan, lalu dihapus saat keputusan dibuat, atau setelah 14 hari bila belum ada yang meninjaunya. File tidak pernah masuk ke database, log, email atau backup kami. Jangan kirim kartu identitas nasional, paspor atau kartu bank; bila ada yang terkirim, kami menolaknya dan langsung menghapusnya. [Penyimpanan](#retention) menjelaskan catatan keputusan.

### Tim dan konten bersama {#library}

Pengundang memberikan email, peran dan seat. Pemilik/admin melihat nama/email, undangan dan perubahan tim termasuk alamat undangan, tetapi bukan IP atau browser audit. Anggota melihat tim, paket, jumlah seat dan peran sendiri. Catatan digunakan untuk layanan tim berdasarkan kontrak.

Di Mac dan Windows, menerbitkan ke Team Library mengirim pengaturan koneksi dan kueri tersimpan ke server untuk anggota berizin. Isinya host, port, database, nama pengguna, SSH/SSL, perintah awal, Tunnel Command dan AI. Kueri memuat nama, SQL, kata kunci dan folder. Kami dapat membacanya. Kata sandi koneksi, kata sandi SSH dan rahasia TOTP dikirim terenkripsi end-to-end dengan kunci tim, yang sampai ke anggota setelah pemilik atau admin mengonfirmasi anggota itu; kami menyimpannya sebagai ciphertext. Semua itu hanya dikirim selama tim menyinkronkan kata sandi, dan mematikannya menghapus kata sandi tim yang tersimpan dari server kami. Frasa sandi kunci tetap di komputer Anda. Rahasia yang diketik dalam SQL atau teks bebas lain tidak dihapus dan tetap dapat dibaca. Pustaka menunjukkan pengubah terakhir. Anggota juga melihat kapan kunci anggota lain berubah dan siapa mengonfirmasi siapa. Keluar dari tim tidak menghapus kontennya. Lihat [waktu penghapusan](#retention). Team Catalog menulis file ke folder bersama pilihan Anda.

### Tautan berbagi {#shared-links}

Tautan berbagi menaruh kueri atau hasil di server kami. Siapa pun yang memiliki tautan itu, dan kata sandinya bila Anda menetapkannya, dapat membukanya tanpa akun. Kami menyimpan judul, catatan, jenis database, SQL dan tanggal berakhir yang Anda pilih, serta baris dan nama kolom dari hasil. SQL disimpan meskipun **Hide SQL** aktif. Kolom dihapus atau disamarkan di komputer Anda: nilai kolom yang dihapus tidak pernah sampai ke kami, dan nilai kolom yang disamarkan hanya sebagaimana disisakan penyamaran. Isi tautan tidak terenkripsi end-to-end, dan kami dapat membacanya. Kami menyimpan kata sandinya sebagai hash.

Kami menghitung berapa kali tautan dibuka dan menyimpan waktu tampilan terakhir, tanpa catatan per pengunjung. Log server tetap mencatat alamat IP, user agent dan halaman dari setiap permintaan, seperti di [situs](#website) kami. Tujuan dan dasarnya ialah menyediakan tautan yang Anda buat berdasarkan kontrak.

**Report this link** mengirimkan alasan Anda kepada kami, beserta detail dan email kontak bila Anda memberikannya. Kami menyimpannya untuk meninjau tautan, dengan hash berkunci dari alamat IP Anda sebagai pengganti alamatnya. Formulir memuat Cloudflare Turnstile. Kepentingan sah kami ialah mencegah penyalahgunaan. Lihat [waktu penghapusan](#retention).

### TablePro Sync {#sync}

TablePro Sync mati sampai Anda memilihnya di aplikasi Mac atau Windows, dan memerlukan Pro, seat Team atau seat di server organisasi Anda. TablePro Sync mengirim apa yang Anda sinkronkan ke server kami, atau ke server organisasi Anda bila Anda masuk ke server itu. Organisasi itu menjalankan servernya dan menentukan berapa lama data disimpan di sana; bagian ini membahas server kami.

TablePro Sync menyinkronkan koneksi, grup dan tag, proyek, profil SSH dan profil kredensial, kueri tersimpan beserta foldernya, favorit, folder tabel, pengaturan dan riwayat kueri. Koneksi yang Anda tandai Local only tetap di perangkat. Kata sandi ikut disinkronkan kecuali Anda mematikannya: kata sandi koneksi, SSH dan profil kredensial, frasa sandi kunci dan rahasia TOTP.

Semua yang disinkronkan TablePro Sync dienkripsi end-to-end di perangkat Anda, dengan kunci yang dipegang perangkat Anda yang disetujui dan dapat dipulihkan dengan kunci pemulihan Anda: koneksi beserta host, nama pengguna dan jalur filenya, profil, kueri tersimpan beserta SQL-nya, pengaturan, favorit, kata sandi dan rahasia lain, serta riwayat kueri. Kami menyimpannya sebagai ciphertext dengan ID yang tidak menamai apa pun, dan kami tidak dapat membacanya. Versi beta sebelum 0.89.0-beta.6 mengirim item ini, kecuali kata sandi dan riwayat, dalam bentuk yang dapat dibaca; kami telah menghapus salinan itu dari server kami, dan [cadangan](#retention) mungkin masih menyimpannya. Agar layanan berjalan, kami tetap melihat hal berikut. Siapa dan kapan: akun Anda, keanggotaan tim dan peran; perangkat Anda beserta nama, platform dan versi aplikasinya; waktu dan alamat IP setiap sinkronisasi; permintaan persetujuan perangkat beserta platform dan waktunya, serta reset kunci yang tertunda dan pembatalannya; sidik jari kunci yang mengaitkan setiap permintaan dengan perangkat; serta akun dan perangkat mana yang terakhir mengubah setiap catatan. Kunci: kunci publik Anda dan kapan kunci itu berubah, misalnya saat Anda menghapus perangkat, memulihkan akun, mengganti kunci pemulihan atau mengatur ulang kunci; perangkat mana yang dipertahankan setiap versi kunci Anda; dan dalam tim, siapa mengonfirmasi siapa dan kapan, serta siapa yang mengganti setiap kunci tim. Bentuk data Anda: jenis setiap item, jadi berapa banyak item dari tiap jenis yang Anda miliki dan kapan masing-masing berubah; item mana yang memuat jenis rahasia apa, misalnya koneksi mana yang punya kata sandi, dan item mana pemilik setiap rahasia; versi kunci dan perkiraan ukuran setiap item, rahasia dan entri riwayat; serta jumlah entri riwayat Anda, ukurannya dan kapan dikirim. ID entri riwayat acak dan dikirim secara berkelompok, sehingga tidak menunjukkan kapan Anda menjalankan kueri. Sesi yang sudah masuk tetapi belum disetujui dapat membaca detail kunci yang sama. Log server mencatat alamat IP dan user agent setiap permintaan, dan tindakan penting seperti menyetujui perangkat atau mengatur ulang kunci dicatat bersama keduanya dalam peristiwa audit akun Anda.

Tujuan dan dasarnya ialah menyediakan layanan sinkronisasi yang Anda pilih berdasarkan kontrak. Data yang disinkronkan tetap disimpan sampai Anda menghapusnya, mengatur ulang kunci atau menghapus akun, termasuk setelah paket Anda berakhir; lihat [penyimpanan](#retention). Ekspor akun di portal tidak mencakup data yang disinkronkan; perangkat Anda yang menyimpannya.

### Analitik penggunaan dan layanan {#analytics}

Kepentingan sah kami ialah memahami penggunaan, memperbaiki masalah dan mengukur pembelian. Mac/Windows/Linux mengirim data di [Aplikasi](#apps). Server mengirim peristiwa masuk, pembelian, perangkat dan tim ke PostHog dengan ID akun, tanpa nama/email. ID menghubungkan aplikasi dan layanan. Peristiwa server mencakup TablePro dan OSMates: setiap peristiwa tentang satu produk menyebutnya, dan akun yang memakai keduanya adalah satu orang di PostHog. Sakelar menghentikan peristiwa aplikasi, bukan permintaan wajib atau peristiwa server. Gunakan [hak](#rights) untuk menolak atau meminta penghapusan.

### Newsletter dan email {#newsletter}

Amazon SES mengirim kode, undangan, pemberitahuan dan newsletter. Email masuk, akun dan lisensi mencakup TablePro dan OSMates; newsletter hanya milik TablePro. Email layanan memenuhi layanan yang diminta. Pendaftaran newsletter baru memerlukan konfirmasi dan persetujuan. Kami menyimpan alamat, bahasa, tanggal pendaftaran/konfirmasi, IP, user agent, halaman dan versi persetujuan.

Setiap newsletter mengukur pembukaan/klik setiap penerima melalui gambar dan `links.news.tablepro.app`. Amazon SES menerima waktu, tautan, IP dan user agent lalu meneruskannya ke server untuk menghitung. Memblokir gambar menghentikan pengukuran pembukaan, bukan klik. Tautan berhenti berlangganan dan email tidak dilacak. Tidak ada sakelar pengukuran tersendiri. Berhenti lewat newsletter atau kontrol satu klik aplikasi email; tidak ada email konfirmasi setelahnya. Mendaftar lagi perlu konfirmasi. Pantulan permanen dan laporan spam menghentikan pengiriman. Minta penghapusan alamat lewat [kontak](#controller).

Daftar lama memindahkan semua alamat yang belum berhenti, sudah dikonfirmasi atau belum, termasuk pembeli, pemegang lisensi dan pendaftar beta. Alamat berhenti tetap begitu; pantulan/keluhan masuk daftar penekanan. Lihat [penyimpanan](#retention).

### Dukungan {#support}

Pesan, lampiran dan diagnostik diterima kami dan layanan pilihan Anda. Isinya dapat mencakup data atau rahasia yang Anda sertakan. Crisp menerima IP, browser dan halaman saat chat dimuat di situs/portal. IP disimpan bila Anda memulai percakapan. Kami memberikan bahasa dan, di portal setelah masuk, email/ID akun. Di portal, chat juga membawa produk halaman itu, TablePro atau OSMates. Chat pada setiap halaman melayani kepentingan sah untuk dukungan. Percakapan yang Anda mulai berdasarkan persetujuan.

## Aplikasi Anda {#apps}

| Aplikasi dan versi | Data penggunaan | Kontrol |
| --- | --- | --- |
| Mac 0.86.0, mulai 0.86.0-beta.1 | Langsung ke PostHog; aktif | Settings > General > Privacy |
| Windows hingga 0.1.1 | Tidak dikirim oleh aplikasi | Tidak perlu |
| Windows setelah 0.1.1 | Langsung ke PostHog; aktif secara bawaan | Settings > General > Privacy |
| Linux mulai 0.1.0-beta.1 | Langsung ke PostHog; aktif | Preferences > General > Privacy |
| iPhone/iPad yang dirilis | Laporan lewat server; mati sampai disetujui | Settings > Privacy |

<span id="mac-local"></span>

### Data di perangkat {#local-data}

Log lokal dan tab tetap di perangkat. Daftar koneksi dan riwayat kueri juga tetap di sana kecuali Anda mengaktifkan [TablePro Sync](#sync), yang mengirim keduanya terenkripsi end-to-end, atau memilih fitur berbagi. Lalu lintas database menuju server pilihan. Kata sandi memakai penyimpanan kredensial platform; TablePro Sync dan Team Library juga mengirimnya, terenkripsi end-to-end. Mac merujuk kunci SSH di lokasi disk. Analitik tidak memuat host, pengguna, SQL, baris atau kredensial. TablePro Sync, Team Library, [tautan berbagi](#shared-links), [integrasi](#integrations) dan dukungan memiliki pengecualian yang dijelaskan.

### Mac {#mac-app}

Analitik langsung dan perilaku akun ini dimulai pada 0.86.0, termasuk 0.86.0-beta.1. Masuk mendaftarkan Mac dan mengambil paket. Token akun tetap di Rantai Kunci Mac itu, tidak pernah disinkronkan ke iCloud Rantai Kunci. Kunci lisensi yang ada ditukar menjadi sesi masuk lalu dihapus lokal.

#### Data penggunaan Mac {#mac-usage-report}

Aktif secara bawaan, tanpa bertanya sebelum peristiwa pertama. Matikan **Share usage data** di **Settings > General > Privacy**. Memulai saat mati tidak menjalankan pustaka PostHog. Tidak ada laporan crash otomatis; perekam crash PostHog dinonaktifkan.

Peristiwa mencakup penggunaan harian dengan jenis/jumlah koneksi terbuka, percobaan, keberhasilan dan kueri pertama menurut jenis database, pembatasan fitur berbayar beserta alasan, klik upgrade, metode masuk/keluar dan permintaan pembelian lisensi beserta jawaban. PostHog menambah konteks perangkat, layar, jaringan, sesi, aplikasi dan sistem. IP diterima untuk memperkirakan lokasi. Sebelum masuk, ID instalasi acak tanpa profil orang. Sesudah masuk, ID akun dengan profil versi, arsitektur, bahasa dan lokasi. Keluar membuat ID baru. Lihat [kolom dan tujuan](https://docs.tablepro.app/account/usage-data).

#### Pembaruan dan plugin {#mac-updates}

Feed pembaruan/katalog berasal dari GitHub melalui updates.tablepro.app. Unduhan dan jumlahnya juga mencapai GitHub. Permintaan memuat IP/user agent. Matikan **Automatically check for updates** di **Settings > General > Software Update** untuk menghentikan pemeriksaan otomatis. Katalog tidak memiliki sakelar. [Detail teknis](https://docs.tablepro.app/account/usage-data#older-versions) mencakup feed lama.

#### Mac versi lama {#mac-license}

Sebelum 0.86.0, sakelar aktif yang sama mengontrol laporan ke server. Isinya ID mesin hash, detail sistem/aplikasi, jenis/jumlah koneksi, status lisensi dan tanggal percobaan/keberhasilan pertama. Pengaturan pembaruan yang dikirim dibuang. Server kini meneruskan ke PostHog dengan negara Cloudflare, tanpa IP/kunci atau profil orang. ID dapat menghubungkan perangkat akun. Tidak ada riwayat heartbeat khusus sekarang, tetapi job, log, backup dan arsip lama bisa menyimpan data. Lihat [penyimpanan](#retention).

Versi lama menghubungi lisensi hanya setelah kunci dimasukkan. Pemeriksaan mengirim kunci, ID, nama Mac dan versi. Perangkat milik akun; aktivasi/deaktivasi diaudit dengan IP/user agent. [Inventaris](https://docs.tablepro.app/account/usage-data#older-versions) memuat kolom dan jadwal.

### Windows {#windows-app}

Masuk mendaftarkan komputer menurut [akun](#account), dengan ID yang diturunkan dari ID mesin Windows, tidak pernah ID itu sendiri. Kata sandi dan sesi masuk Anda tetap di Windows Credential Manager. Setelah crash, aplikasi menyimpan laporan di komputer Anda dan menawarkan untuk menampilkannya. Aplikasi tidak pernah mengirim laporan itu.

Saat Anda memakai AI, aplikasi mengambil daftar model AI dari updates.tablepro.app. Versi 0.1.0 juga meminta file pembaruan dari alamat itu saat dimulai dan sekali sehari. Permintaan ini membawa alamat IP Anda.

Aplikasi dan pembaruannya berasal dari Microsoft Store, menurut [pernyataan privasi Microsoft](https://privacy.microsoft.com/privacystatement). Microsoft memberi kami, sebagai penerbit, laporan tentang pemasangan, dengan negara, kelompok usia dan gender bila tersedia, dan kode kampanye dari tautan yang mengarah ke halaman Store kami; tentang penggunaan, seperti perangkat aktif, sesi dan pencopotan; dan tentang crash, dengan model perangkat dan build Windows, dan kadang stack trace atau file diagnostik. Pengaturan privasi perangkat Anda dapat membatasi data crash. Kami membaca laporan ini berdasarkan kepentingan sah kami untuk memahami penggunaan dan memperbaiki masalah. Microsoft menentukan berapa lama laporan itu disimpan.

#### Data penggunaan Windows {#windows-usage-data}

Aktif secara bawaan pada versi setelah 0.1.1; versi hingga 0.1.1 tidak mengirimnya. Saat versi yang mengirimnya pertama kali dijalankan, sebuah bilah memberitahukannya sampai Anda menutupnya. Matikan **Share usage data** di **Settings > General > Privacy**. Organisasi Anda juga dapat mematikannya.

Peristiwa langsung ke PostHog EU. Cakupannya penggunaan harian dengan jenis/jumlah koneksi terbuka, percobaan, keberhasilan dan kueri pertama menurut jenis database, pembatasan fitur berbayar beserta alasan, klik upgrade, metode masuk/keluar dan permintaan pembelian lisensi beserta jawaban. Peristiwa memuat ID instalasi atau akun serta versi aplikasi dan Windows. PostHog menerima IP dan memperkirakan lokasi. Sebelum masuk, ID instalasi acak tanpa profil orang. Sesudah masuk, ID akun dengan profil versi, arsitektur, bahasa tampilan dan lokasi, yang menghubungkan penggunaan dan pembelian. Keluar membuat ID baru. Akun di server perusahaan tidak pernah dikirim. Tanpa hostname, SQL, baris atau kredensial. Lihat [kolom dan tujuan](https://docs.tablepro.app/account/usage-data).

Mematikan menghentikan kiriman baru. Permintaan berjalan bisa selesai. Tidak menghapus peristiwa lama atau menghentikan akun/analitik server. Lihat [penyimpanan](#retention) dan [hak](#rights).

### iPhone dan iPad {#ios-app}

Aplikasi yang dirilis tidak melapor sebelum **Share Usage Data** diaktifkan saat awal atau di **Settings > Privacy**. Dasarnya persetujuan. Laporan harian lewat server ke PostHog tanpa IP, dengan negara Cloudflare dan tanpa profil. Isinya ID Apple hash, platform, versi, arsitektur, bahasa, jenis/jumlah koneksi dan tanggal percobaan, keberhasilan serta kueri pertama. Selalu melaporkan tanpa lisensi; tidak ada pengaturan pembaruan. Tidak memeriksa akun, lisensi, pembaruan atau plugin.

Database/SSH, iCloud opsional dan masuk Microsoft Entra untuk SQL Server mengirim ke layanan itu. Kata sandi/kunci ditempel tetap di Rantai Kunci; sertifikat/riwayat lokal. Koneksi masuk indeks Spotlight lokal. Live Activity dapat menampilkan SQL di layar terkunci kecuali Hide Query aktif. Secara terpisah, Share With App Developers Apple bisa memberi kami crash/statistik lewat App Store Connect. Aplikasi tidak punya pelapor crash atau pustaka analitik pihak ketiga. Lihat [iOS](https://docs.tablepro.app/ios/security).

### Linux {#linux-app}

Mulai 0.1.0-beta.1, masuk mendaftarkan perangkat menurut [akun](#account). Rahasia memakai keyring desktop. Pembaruan pengelola paket mengikuti distributor pilihan. Tidak ada laporan crash otomatis.

#### Data penggunaan Linux {#linux-usage-data}

Aktif secara bawaan mulai 0.1.0-beta.1. Matikan Share usage data di Preferences > General > Privacy. Langsung ke PostHog EU: penggunaan harian dengan jenis/jumlah koneksi, percobaan/keberhasilan dan kueri pertama menurut jenis, masuk/keluar, klik upgrade, tampilan pertanyaan lisensi/jawaban Buy. Memuat ID instalasi/akun, versi, arsitektur, bahasa dan metadata SDK. PostHog menerima IP dan memperkirakan lokasi. Sebelum masuk ID acak tanpa profil; sesudahnya profil menghubungkan penggunaan/pembelian. Keluar mengatur ulang ID. Tanpa hostname, SQL, baris atau kredensial. Pendaftaran perangkat memuat hostname secara terpisah.

Mematikan menghentikan kiriman baru. Permintaan berjalan bisa selesai. Tidak menghapus peristiwa lama atau menghentikan akun/analitik server. Lihat [penyimpanan](#retention), [hak](#rights) dan [inventaris](https://docs.tablepro.app/account/usage-data).

<span id="mac-third-parties"></span>

## Layanan pilihan {#integrations}

Penyedia database, SSH dan proxy menerima lalu lintas pilihan langsung. Layanan masuk menerima autentikasi bila diatur. Apple Maps menyediakan peta; DuckDB ekstensi kueri. Helper koneksi/AI yang diunduh menghubungi penyedianya. Ketentuan mereka berlaku.

### iCloud dan Handoff {#icloud}

iCloud Sync opsional menyimpan koneksi, grup, tag, pengaturan, kueri dan profil SSH di CloudKit pribadi. Di Mac, sinkronisasi juga mencakup favorit dan folder tabel/database, serta nama profil kredensial, nama pengguna dan mode kata sandi, bukan kata sandi profil. Apple menghosting; kami tidak bisa membacanya. Sinkronisasi kata sandi terpisah, mati secara bawaan, memakai iCloud Rantai Kunci terenkripsi end-to-end. Di Mac termasuk rahasia lain yang ditulis di sana, misalnya kunci AI/lisensi lama. Token akun tidak pernah sinkron. Mac perlu Pro atau Team; iOS gratis. Handoff meneruskan ID koneksi dan nama tabel, atau nama/host bila tanpa tabel, antarperangkat Apple tanpa kredensial. Lihat [kontrol](https://docs.tablepro.app/account/sync).

### AI dan alat eksternal {#ai-tools}

AI mengirim langsung ke penyedia atau model lokal pilihan. Prompt, skema, SQL dan percakapan dapat dikirim. Melampirkan baris grid mati secara bawaan. Hasil alat kueri AI berizin juga masuk percakapan dan penyedia, terlepas dari sakelar lampiran. GitHub Copilot mengunduh helper dari npm dan memulai dengan Send telemetry to GitHub aktif.

MCP mati secara bawaan dan tidak dapat berjalan saat mati, termasuk lewat bridge/pemasangan. Saat aktif, klien terautentikasi meminta data sesuai izin Anda. Klien AI bisa mengirim hasil ke layanannya. Server MCP eksternal menerima argumen disetujui. Lihat [kontrol AI/MCP](https://docs.tablepro.app/account/privacy#ai).

## Situs dan penyimpanan browser {#website}

Server dan Cloudflare menerima IP, user agent dan halaman. Cloudflare Web Analytics menghitung kunjungan, perujuk, waktu muat, kategori browser/sistem/perangkat dan negara tanpa penyimpanan browser atau fingerprint. Kepentingan sah ialah memahami dan merawat situs.

Google Analytics memuat dalam Consent Mode. Sebelum Allow, ia mengirim sinyal tanpa cookie/ID tersimpan. Persetujuan mengaktifkan cookie dan pengukuran kunjungan, unduhan serta checkout. Penyimpanan iklan, personalisasi dan data iklan selalu ditolak. Google menyatakan GA4 tidak menyimpan IP.

Crisp memuat di semua situs/portal seperti [dukungan](#support). Menunjuk atau Tab ke Buy memuat skrip {merchant} dari jsDelivr yang menerima IP/browser; klik membuka checkout. Memulai formulir memuat Turnstile untuk mencegah penyalahgunaan, kepentingan sah. Negara/zona waktu membantu saran bahasa/diskon wilayah berdasarkan kepentingan sah; permintaan tanpa cookie dan jawaban tidak disimpan di halaman.

Kunjungan pertama membuat `tablepro:attribution` selama 90 hari: tag/perujuk, halaman masuk dan tanggal. Saat checkout, server memberikan sumber ke {merchant} sebagai metadata, menyimpannya pada pesanan dan mengirim ke PostHog dengan checkout/pembayaran. Halaman/tanggal tidak disimpan. Dasarnya kepentingan sah mengukur sumber pembelian. Permintaan publik newsletter, checkout dan diskon tanpa kredensial serta tidak memasang cookie portal. Portal tanpa skrip analitik, tetapi server mengirim peristiwa.

### Situs dokumentasi {#docs}

Mintlify menghosting docs.tablepro.app dan menerima IP serta data browser pada setiap permintaan halaman. Jumlah bintang mengirim data yang sama ke GitHub. PostHog di UE menghitung kunjungan docs. Di sana PostHog tidak memasang cookie dan tidak menyimpan ID di browser Anda. IP dan data browser dipakai untuk membedakan kunjungan dalam satu hari. Kepentingan sah kami adalah mengetahui halaman mana yang dipakai.

### Cookie dan penyimpanan {#cookies}

Cloudflare Web Analytics tidak menyimpan apa pun di browser. Halaman publik tidak memasang cookie sendiri. Masa berikut terpisah dari penyimpanan penyedia. Penyimpanan wajib menjaga masuk/pilihan; tujuan persetujuan dan kepentingan sah dijelaskan di sini.

| Nama/layanan | Tujuan dan pemicu | Masa dan kontrol |
| --- | --- | --- |
| `_ga`, `_ga_<ID>` | Google Analytics setelah persetujuan | Hingga 2 tahun; menolak menghapus |
| `tablepro:analytics-consent` | Pilihan wajib, terpisah situs/docs | Sampai dihapus |
| `tablepro:attribution` | Sumber awal bersama checkout; kepentingan sah | 90 hari |
| `theme`, `tablepro:language`, `tablepro:campaign-closed`, `tablepro:linux-install` | Tampilan, bahasa dipilih/ditutup, promo ditutup, metode instal Linux dipilih; kepentingan sah | Sampai dihapus; tema portal terpisah |
| `mintlify_anonymous_id` | ID docs setelah persetujuan di sana | Sampai dihapus/ditolak |
| Cookie `crisp-client/` | Kelanjutan chat setelah dimuat tiap halaman; kepentingan sah | 6 bulan, diperbarui saat kembali |
| `__Host-tp_session` | Masuk portal yang diperlukan | 30 hari masuk; paling lama 10 menit saat proses; keluar menghapus |
| `locale`, `context`, `sign-in-return-to` | Bahasa, tampilan Personal/tim, halaman kembali; kepentingan sah | Dua pertama sampai dihapus; kembali 15 menit |

Ubah persetujuan dengan Cookie settings di footer atau di sini:

<cookie-settings></cookie-settings>

## Penerima {#sharing}

| Penerima | Data dan tujuan |
| --- | --- |
| [OVH]({ovhPrivacy}) | Server, catatan layanan, data TablePro Sync dan laporan Mac tim OSMates |
| [Cloudflare]({cloudflarePrivacy}) | DNS/proxy, R2/backup, dokumen sekolah yang menunggu tinjauan, Turnstile, Cloudflare Web Analytics |
| [Amazon Web Services]({awsPrivacy}) | Email Amazon SES, pengiriman dan interaksi; tautan CloudFront, peristiwa SNS/SQS; KMS menandatangani hak dan file aktivasi OSMates |
| [PostHog EU]({posthogPrivacy}) | Analitik aplikasi/server/docs; ID tanpa nama/email; permintaan langsung memuat IP; peristiwa server menyebut TablePro atau OSMates |
| [{merchant}]({merchantPrivacy}) | Merchant of record independen; checkout, tagihan dan pembelian; menjual TablePro dan OSMates |
| [Crisp]({crispPrivacy}) | Chat, browser/halaman, identitas akun masuk; produk pada chat portal |
| [Google]({googlePrivacy}) | Analitik situs; masuk opsional |
| [Mintlify]({mintlifyPrivacy}) | Hosting docs |
| [GitHub]({githubPrivacy}) | Unduhan, pembaruan, plugin, bintang, issue publik dan masuk opsional |
| [Apple]({applePrivacy}) | Masuk opsional; layanan/diagnostik pada aplikasi/integrasi |
| [Microsoft](https://privacy.microsoft.com/privacystatement) | Pemasangan, pembaruan, laporan penggunaan dan diagnostik Microsoft Store pada aplikasi |
| [jsDelivr]({jsdelivrPrivacy}) | Skrip checkout dengan IP/browser |

Anggota menerima konten/detail sesuai peran. Integrasi menerima data yang Anda arahkan. Kami tidak menjual data atau membagikannya untuk iklan. Pengungkapan lain hanya jika hukum mewajibkan. Kebijakan penyedia juga berlaku.

## Lokasi pemrosesan {#transfers}

OVH dan Amazon SES di Singapura (`ap-southeast-1` untuk SES). Kunci AWS KMS yang menandatangani hak OSMates juga di sana. PostHog di UE; Crisp berbasis di Prancis. {publisherName} beroperasi dari Vietnam. Penyedia AS termasuk {merchant}, Google, GitHub, Cloudflare, Amazon Web Services dan Mintlify memproses di AS. Penyimpanan/backup dapat melibatkan negara lain. Perlindungan EEA/Inggris memakai klausul kontrak standar atau mekanisme disetujui milik penyedia; Google juga memakai EU-US Data Privacy Framework. Minta informasi melalui [kontak](#controller).

## Masa penyimpanan {#retention}

Kami belum menetapkan batas bila tabel menyatakan demikian. Menghapus akun tidak menghapus PostHog atau Crisp. Email melalui [kontak](#controller) untuk penghapusan di penyedia tersebut atas permintaan.

| Catatan | Penyimpanan dan penghapusan |
| --- | --- |
| Analitik PostHog | Belum ada batas. Mematikan menyisakan peristiwa lama. Minta penghapusan. |
| Job dan log server | Job menyimpan laporan saat kirim/ulang. Log untuk keamanan/diagnosis. Belum ada batas keseluruhan; tidak menjanjikan nol salinan. |
| Perangkat | Termasuk yang dilepas, sampai akun dihapus |
| Akun dan audit | Akun, cara masuk, perangkat, catatan file aktivasi, lisensi dan keanggotaan dihapus. Ini mencakup kedua produk dan ID lama akun OSMates yang dipindahkan. Audit tetap tanpa batas; kolom email dan IP/user agent pelaku dihapus, alamat dalam teks bebas bisa tetap. |
| Pesanan dan notifikasi penyedia | Pesanan pajak/akuntansi tanpa batas. Tautan akun/email dihapus. Peristiwa {merchant}, Amazon SES dan Apple tetap; data pribadi pembelian dan penerima/interaksi email dibersihkan untuk akun yang dihapus. |
| TablePro Sync | Catatan tersinkron dan riwayat kueri disimpan sampai Anda menghapusnya, mengatur ulang kunci atau menghapus akun, termasuk setelah paket berakhir. Item yang dihapus meninggalkan penanda tanpa isinya, sehingga perangkat Anda yang lain juga menghapusnya. Pengaturan ulang kunci yang dimulai kosong menghapus catatan tersinkron dan riwayat Anda. Menghapus akun menghapus semuanya segera, beserta kunci dan perangkat Anda; perubahan Anda pada pustaka tim tetap di tim tanpa nama Anda. Backup menyimpan salinan sebelumnya. |
| Team Library | Item dihapus mempertahankan versi terakhir untuk sync. Penghapusan tim biasa menghapus pustaka setelah 30 hari, dapat dipulihkan sebelumnya. Menghapus akun pemilik tunggal menghapus keduanya segera. Lisensi berakhir tidak menghapus. |
| Tautan berbagi | Tautan disimpan sampai tanggal berakhirnya atau sampai dicabut. Mencabut hasil menghapus barisnya segera, kecuali ada laporan tentang tautan itu yang masih terbuka. Sisanya, termasuk SQL, dihapus setelah 7 hari. Tautan kedaluwarsa dihapus beserta barisnya 7 hari setelah kedaluwarsa. Tautan yang kami tarik dihapus setelah 180 hari. Laporan dihapus bersama tautannya. Menghapus akun pembuat menghapus tautan segera. Tautan milik tim yang dihapus segera berhenti berfungsi dan dihapus bersama timnya. Backup menyimpan salinan sebelumnya. |
| Laporan Mac OSMates | Satu laporan per Mac, diganti oleh setiap laporan baru, dengan jam kedatangannya. Dihapus saat pemilik atau admin tim mengeluarkan Mac atau mematikan laporan, saat anggotanya keluar dari akun atau kehilangan seat, saat paket tim tidak lagi mencakup laporan atau profil menyebut tim lain, dan saat akun atau tim dihapus. Catatan setiap penghapusan (ID perangkat dan tim, alasan dan waktu) disimpan tanpa batas waktu, agar pemulihan menghapus laporan itu lagi. Backup menyimpan salinan sebelumnya. |
| Autentikasi | Link/kode kedaluwarsa 15 menit, dihapus 7 hari kemudian. Sesi 30 hari. Token kedaluwarsa 90 hari setelah dipakai, dihapus 30 hari kemudian. Job email menyimpan teks biasa sampai pembersihan: sehari setelah kirim atau 7 hari setelah menyerah. |
| Newsletter | Alamat baru belum dikonfirmasi dihapus setelah 30 hari. Terkonfirmasi/migrasi sampai diminta atau akun dengan alamat itu dihapus. Berhenti tetap menyimpan alamat sebagai berhenti. |
| Penekanan kirim | Alamat pantulan/keluhan dan tanggal pertama/terakhir tetap setelah akun/langganan dihapus untuk mencegah kiriman. Tanpa batas. |
| Google Analytics | Data pengguna/peristiwa: 2 bulan; laporan total standar terpisah |
| Cloudflare Web Analytics | Total enam bulan terakhir tersedia |
| Dukungan | Crisp dan kotak surat sampai dihapus, termasuk atas permintaan. Tanpa batas. |
| Pro untuk pelajar dan pengajar | Dokumen sekolah dihapus saat kami memutuskannya, atau 14 hari setelah dikirim bila belum ditinjau, dan tidak pernah masuk backup. Catatan keputusan (nama, sekolah, peran, kelompok usia, hash nomor induk pelajar, sidik jari dokumen, negara permintaan, persetujuan dan keputusan) disimpan sampai 12 bulan setelah Lisensi yang diberikan berakhir, atau 12 bulan setelah penolakan, dan dihapus bersama akun. Kelompok usia disimpan sampai akun dihapus. |
| Backup dan arsip migrasi | Tanpa batas. Penghapusan akun tidak menghapus salinan. Arsip database lama lengkap memuat nama/email, lisensi, pesanan, tim, nama perangkat, pelanggan, beta, email, laporan penggunaan dan log lisensi dengan IP. Database akun OSMates sebelumnya dihapus 14 hari setelah akunnya pindah; satu salinan akhir tetap bersama backup. |

## Pilihan dan hak {#rights}

Gunakan sakelar, Cookie settings situs dan berhenti newsletter. Penarikan persetujuan berlaku ke depan, tidak membatalkan pemrosesan sebelumnya. Sakelar tidak menghapus data lama atau menghentikan analitik server. Di [Settings portal]({account}) ekspor/hapus akun; ini tidak mencakup setiap catatan tersimpan. Ekspor tidak menyertakan data TablePro Sync, yang disimpan di perangkat Anda.

Menurut tempat tinggal, minta akses, koreksi, penghapusan, pembatasan, portabilitas atau penolakan kepentingan sah. Tanpa akun pun: email [kontak](#controller). Kami dapat meminta detail untuk menemukan catatan, seperti ID instalasi. Jangan pernah mengirim kunci lisensi teks biasa lewat email. Kami menjawab dalam satu bulan. Anda dapat mengadu ke otoritas perlindungan data. Kewajiban hukum dapat membatasi penghapusan.

### Hak regional {#regional-rights}

**Penduduk California.** California Consumer Privacy Act memberi Anda hak untuk mengetahui informasi pribadi yang kami kumpulkan, meminta penghapusannya, menolak penjualannya, serta tidak diperlakukan berbeda karena menggunakan hak tersebut. Kami tidak menjual informasi pribadi.

## Anak-anak {#children}

Akun TablePro ditujukan bagi orang berusia 13 tahun ke atas. Di bawah 18 tahun, atau di bawah usia dewasa di tempat tinggal Anda, orang tua atau wali harus menyetujuinya, sebagaimana disebutkan dalam [ketentuan](/id/terms#account). Pro untuk pelajar dan pengajar menanyakan kelompok usia Anda terlebih dahulu, hanya menyimpan kelompok itu, menolak siapa pun di bawah 13 tahun, dan menerima dokumen sekolah hanya mulai usia 16 tahun. Bila Anda yakin anak di bawah 13 tahun telah memberi kami data pribadi, hubungi kami dan kami akan menghapusnya.

## Keamanan {#security}

Layanan memakai HTTPS. TablePro Sync mengenkripsi semua yang disinkronkannya, dan Team Library mengenkripsi kata sandi, di perangkat Anda sebelum data itu keluar dari perangkat. Akun tidak memiliki kata sandi. Kredensial masuk/token API tim disimpan sebagai hash, kecuali job email sementara pada [penyimpanan](#retention). Akses terbatas untuk {publisherName} dan [penerima](#sharing). Tidak ada sistem sempurna aman. Laporkan celah lewat [halaman keamanan](/id/security#report).

## Perubahan {#changes}

Halaman menunjukkan tanggal pembaruan. Versi lama tetap di [riwayat repositori web publik]({webGithub}/commits/main/resources/data/legal/en/privacy.md). Kami memperbarui sebelum tujuan baru, memberi tahu langsung bila hukum mewajibkan dan meminta persetujuan baru bila perlu.
