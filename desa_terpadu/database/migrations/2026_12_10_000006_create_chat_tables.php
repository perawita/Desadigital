<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id('id_chat_session');
            $table->string('session_token', 64)->unique();
            $table->unsignedBigInteger('id_user')->nullable()->index();
            $table->string('visitor_name', 120)->default('Warga / Pengunjung');
            $table->string('mode', 20)->default('model'); // model | operator
            $table->string('status', 20)->default('open'); // open | closed
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id('id_chat_message');
            $table->unsignedBigInteger('id_chat_session')->index();
            $table->string('sender_type', 20); // visitor | model | operator
            $table->string('sender_name', 120)->nullable();
            $table->text('message');
            $table->boolean('is_read_by_operator')->default(false);
            $table->timestamps();

            $table->foreign('id_chat_session')
                ->references('id_chat_session')
                ->on('chat_sessions')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_sessions');
    }
};
