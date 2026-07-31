<?php

namespace Database\Seeders;

use App\Models\Attachment;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Storage::disk('local')->makeDirectory('lab-attachments');

        $users = [
            ['id' => 1, 'name' => 'User A', 'email' => 'user_a@example.test', 'role' => 'user'],
            ['id' => 2, 'name' => 'User B', 'email' => 'user_b@example.test', 'role' => 'user'],
            ['id' => 3, 'name' => 'Staff 1', 'email' => 'staff_1@example.test', 'role' => 'staff'],
            ['id' => 4, 'name' => 'Admin 1', 'email' => 'admin_1@example.test', 'role' => 'admin'],
        ];

        foreach ($users as $user) {
            User::query()->updateOrCreate(
                ['id' => $user['id']],
                [
                    ...$user,
                    'password' => Hash::make('Password123!'),
                    'account_status' => 'active',
                    'email_verified_at' => now(),
                ],
            );
        }

        $tickets = [
            [
                'id' => 101,
                'ticket_number' => 'TKT-000101',
                'owner_id' => 1,
                'assigned_staff_id' => null,
                'title' => 'Gangguan Akses Email',
                'description' => 'Pengguna tidak dapat membuka email internal dari jaringan kantor.',
                'category' => 'Email',
                'priority' => 'medium',
                'status' => 'open',
            ],
            [
                'id' => 102,
                'ticket_number' => 'TKT-000102',
                'owner_id' => 2,
                'assigned_staff_id' => null,
                'title' => 'Permintaan Instalasi Aplikasi',
                'description' => 'Pengguna membutuhkan instalasi aplikasi produktivitas standar.',
                'category' => 'Aplikasi',
                'priority' => 'low',
                'status' => 'open',
            ],
            [
                'id' => 103,
                'ticket_number' => 'TKT-000103',
                'owner_id' => 1,
                'assigned_staff_id' => 3,
                'title' => 'Gangguan Koneksi Jaringan',
                'description' => 'Koneksi jaringan sering terputus saat jam kerja.',
                'category' => 'Jaringan',
                'priority' => 'high',
                'status' => 'assigned',
            ],
            [
                'id' => 104,
                'ticket_number' => 'TKT-000104',
                'owner_id' => 2,
                'assigned_staff_id' => 3,
                'title' => 'Perangkat Tidak Dapat Digunakan',
                'description' => 'Laptop inventaris tidak dapat menyala setelah pembaruan sistem.',
                'category' => 'Perangkat',
                'priority' => 'high',
                'status' => 'in_progress',
            ],
        ];

        foreach ($tickets as $ticket) {
            Ticket::query()->updateOrCreate(['id' => $ticket['id']], $ticket);
        }

        for ($i = 105; $i <= 114; $i++) {
            Ticket::query()->updateOrCreate(
                ['id' => $i],
                [
                    'ticket_number' => 'TKT-'.str_pad((string) $i, 6, '0', STR_PAD_LEFT),
                    'owner_id' => $i % 2 === 0 ? 2 : 1,
                    'assigned_staff_id' => $i % 3 === 0 ? 3 : null,
                    'title' => 'Data Simulasi Tiket '.$i,
                    'description' => 'Tiket tambahan untuk kebutuhan tabel, filter, pagination, dan empty state.',
                    'category' => ['Email', 'Jaringan', 'Perangkat', 'Aplikasi'][$i % 4],
                    'priority' => ['low', 'medium', 'high'][$i % 3],
                    'status' => ['open', 'assigned', 'in_progress', 'resolved', 'closed'][$i % 5],
                ],
            );
        }

        $attachments = [
            [201, 101, 1],
            [202, 102, 2],
            [203, 103, 3],
            [204, 104, 3],
        ];

        foreach ($attachments as [$id, $ticketId, $uploadedBy]) {
            $stored = 'dummy-'.$id.'.txt';
            $path = 'lab-attachments/'.$stored;
            Storage::disk('local')->put($path, 'Lampiran dummy untuk tiket '.$ticketId.'. Tidak berisi data nyata.');
            Attachment::query()->updateOrCreate(
                ['id' => $id],
                [
                    'ticket_id' => $ticketId,
                    'uploaded_by' => $uploadedBy,
                    'original_name' => 'lampiran-'.$ticketId.'.txt',
                    'stored_name' => $stored,
                    'path' => $path,
                    'mime_type' => 'text/plain',
                    'size' => strlen(Storage::disk('local')->get($path)),
                ],
            );
        }

        $comments = [
            [301, 101, 1, 'Saya sudah mencoba reset password tetapi email tetap tidak bisa dibuka.', false],
            [302, 102, 2, 'Mohon dibantu instalasi aplikasi pada perangkat kantor.', false],
            [303, 103, 3, 'Catatan penanganan: perangkat jaringan perlu diperiksa ulang.', true],
            [304, 104, 3, 'Catatan internal: kemungkinan butuh penggantian adaptor.', true],
        ];

        foreach ($comments as [$id, $ticketId, $userId, $body, $internal]) {
            TicketComment::query()->updateOrCreate(
                ['id' => $id],
                [
                    'ticket_id' => $ticketId,
                    'user_id' => $userId,
                    'body' => $body,
                    'is_internal' => $internal,
                ],
            );
        }
    }
}
