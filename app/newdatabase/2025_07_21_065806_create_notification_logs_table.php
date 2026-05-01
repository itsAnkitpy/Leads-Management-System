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
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            $table->string('recipient');
            $table->enum('type', ['email', 'whatsapp']);
            $table->unsignedBigInteger('template_id')->nullable();
            $table->text('content');
            $table->enum('status', ['sent', 'failed', 'pending']);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->foreign('template_id')->references('id')->on('notification_templates')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
