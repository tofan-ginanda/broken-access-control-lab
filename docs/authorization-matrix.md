# Matriks Otorisasi

| Aktor | Secure Mode | Vulnerable Mode |
|---|---|---|
| Guest | Hanya login, submit login, asset publik. | Dapat membuka detail tiket dan download attachment tertentu untuk skenario akses tanpa autentikasi. |
| User | Dashboard user, profil sendiri, tiket milik sendiri, komentar/lampiran tiket sendiri. | Dapat melihat/mengubah profil dan tiket user lain, serta menyisipkan field sensitif. |
| Staff | Tiket yang ditugaskan, status tiket, komentar internal pada tiket tugas. | Role middleware meloloskan user login sehingga forced browsing dapat diuji. |
| Admin | Seluruh pengguna, seluruh tiket, penugasan staff aktif, audit log, ubah role/status. | Fungsi admin dapat dipanggil oleh user login untuk BFLA/BFLA web. |

Field sensitif secure: `role`, `account_status`, `owner_id`, `assigned_staff_id`, `status`.
