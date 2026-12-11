<?php

namespace Database\Seeders;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use Illuminate\Database\Seeder;

class ChatSeeder extends Seeder
{
    public function run(): void
    {
        $sessions = [
            [
                'session_token'   => 'seed-chat-operator-001',
                'visitor_name'    => 'Rina Marlina',
                'mode'            => 'operator',
                'status'          => 'open',
                'last_message_at' => now()->subMinutes(15),
                'messages'        => [
                    [
                        'sender_type'         => 'visitor',
                        'sender_name'         => 'Rina Marlina',
                        'message'             => 'Selamat pagi, saya ingin menanyakan syarat pengajuan Surat Keterangan Domisili.',
                        'is_read_by_operator' => true,
                    ],
                    [
                        'sender_type'         => 'operator',
                        'sender_name'         => 'Operator Desa',
                        'message'             => 'Selamat pagi Ibu Rina. Untuk Surat Keterangan Domisili, silakan siapkan KTP dan KK lalu ajukan melalui menu Layanan Surat setelah login menggunakan NIK dan PIN.',
                        'is_read_by_operator' => true,
                    ],
                    [
                        'sender_type'         => 'visitor',
                        'sender_name'         => 'Rina Marlina',
                        'message'             => 'Baik terima kasih, apakah proses verifikasinya bisa di hari yang sama?',
                        'is_read_by_operator' => false,
                    ],
                ],
            ],
            [
                'session_token'   => 'seed-chat-operator-002',
                'visitor_name'    => 'Agus Pratama',
                'mode'            => 'operator',
                'status'          => 'open',
                'last_message_at' => now()->subHours(2),
                'messages'        => [
                    [
                        'sender_type'         => 'visitor',
                        'sender_name'         => 'Agus Pratama',
                        'message'             => 'Halo admin, saya pelaku UMKM ingin mendaftarkan usaha kerajinan bambu ke katalog portal desa. Bagaimana caranya?',
                        'is_read_by_operator' => false,
                    ],
                ],
            ],
            [
                'session_token'   => 'seed-chat-model-001',
                'visitor_name'    => 'Pengunjung Portal',
                'mode'            => 'model',
                'status'          => 'open',
                'last_message_at' => now()->subHours(5),
                'messages'        => [
                    [
                        'sender_type'         => 'visitor',
                        'sender_name'         => 'Pengunjung Portal',
                        'message'             => 'Jam berapa pelayanan Kantor Desa Karombo buka?',
                        'is_read_by_operator' => true,
                    ],
                    [
                        'sender_type'         => 'model',
                        'sender_name'         => 'Asisten Desa',
                        'message'             => 'Kantor Desa Karombo melayani tatap muka setiap Senin - Jumat pukul 08:00 - 15:30 WITA. Pengajuan surat online tetap tersedia 24 jam melalui portal ini.',
                        'is_read_by_operator' => true,
                    ],
                ],
            ],
        ];

        foreach ($sessions as $item) {
            $messages = $item['messages'];
            unset($item['messages']);

            $session = ChatSession::updateOrCreate(
                ['session_token' => $item['session_token']],
                $item
            );

            if ($session->messages()->count() === 0) {
                foreach ($messages as $msg) {
                    ChatMessage::create([
                        'id_chat_session'     => $session->id_chat_session,
                        'sender_type'         => $msg['sender_type'],
                        'sender_name'         => $msg['sender_name'],
                        'message'             => $msg['message'],
                        'is_read_by_operator' => $msg['is_read_by_operator'],
                    ]);
                }
            }
        }
    }
}
