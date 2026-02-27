<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->string('message_id')->unique(); // WhatsApp message ID (wamid...)
            $table->string('from'); // Sender phone
            $table->timestamp('sent_at')->nullable(); // Converted timestamp
            $table->string('type'); // text, audio, image, etc.
            $table->json('content')->nullable(); // Flexible content storage
            $table->json('context')->nullable(); // Context info if reply/quoted
            $table->json('contacts')->nullable(); // Contact details
            $table->json('metadata')->nullable(); // Display phone, phone number ID
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_messages');
    }
};
