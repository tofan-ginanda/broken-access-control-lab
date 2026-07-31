# Skenario Pengujian

1. Akses tanpa autentikasi: guest membuka `/tickets/101` dan `/api/v1/tickets/101`.
2. Forced Browsing: `user_a` membuka `/admin/users`.
3. Horizontal Privilege Escalation: `user_a` membuka/mengubah profil `user_b`.
4. Vertical Privilege Escalation: `user_a` menjalankan route admin web.
5. IDOR: `user_a` membuka tiket 102 dan attachment 202.
6. BOLA: token `user_a` membuka API tiket 102 dan attachment 202.
7. BFLA: token `user_a` menjalankan `/api/v1/admin/users/2/role`.
8. Mass Assignment: token `user_a` mengubah `role`, `account_status`, `owner_id`, `assigned_staff_id`, dan `status`.
