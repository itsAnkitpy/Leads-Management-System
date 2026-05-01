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
        Schema::create('client_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade');
            $table->string('form_type')->required();
            $table->timestamps();
            
            // Composite unique constraint: (client_id, menu_id, form_type)
            // Allows multiple clients to have the same form_type
            // Prevents duplicate entries for the same client/menu/form_type combination
            $table->unique(['client_id', 'menu_id', 'form_type'], 'client_configs_client_menu_form_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_configs');
    }
};
