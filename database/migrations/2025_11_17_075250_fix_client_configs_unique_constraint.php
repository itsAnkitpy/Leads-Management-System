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
        Schema::table('client_configs', function (Blueprint $table) {
            // Drop the old unique constraint on form_type alone
            // This allows multiple clients to have the same form_type
            $table->dropUnique('client_configs_form_type_unique');
            
            // Add composite unique constraint on (client_id, menu_id, form_type)
            // This prevents duplicate entries for the same client/menu/form_type combination
            // but allows different clients to have the same form_type
            $table->unique(['client_id', 'menu_id', 'form_type'], 'client_configs_client_menu_form_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('client_configs', function (Blueprint $table) {
            // Drop the composite unique constraint
            $table->dropUnique('client_configs_client_menu_form_unique');
            
            // Restore the old unique constraint on form_type
            $table->unique('form_type', 'client_configs_form_type_unique');
        });
    }
};
