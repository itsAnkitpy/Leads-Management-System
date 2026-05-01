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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name')->required();
            $table->string('email')->unique()->required();
            $table->string('password')->nullable();
            $table->string('code')->nullable();
            $table->integer('role_id')->required();
            $table->string('phone')->required();
            $table->string('address')->required();
            $table->string('city')->required();
            $table->string('state')->required();
            $table->string('country')->required();
            $table->string('pin_code')->required();
            $table->string('gst_number')->required();
            $table->string('tin_number')->required();
            $table->string('pan_number')->required();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
