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
        Schema::table('users', function (Blueprint $table) {
            
            $table->foreignId('id_apotek')->nullable()->constrained('apoteks')->nullOnDelete();
            $table->enum('role', [
                'Super Admin',
                'Admin',
                'Manager Gudang',
                'Apoteker',
                'Kasir',
                'Pending'
            ])->default('Pending');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['id_apotek']); 
            $table->dropColumn(['id_apotek', 'role']);
        });
    }
};