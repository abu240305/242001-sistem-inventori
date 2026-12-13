<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permintaans', function (Blueprint $table) {
            $table->enum('status', [
                'diajukan',
                'diverifikasi',
                'disetujui',
                'ditolak',
                'selesai',
                'pengajuan_pengembalian',
                'dikembalikan',
            ])->default('diajukan')->change();

            $table->text('catatan_pengembalian')->nullable()->after('completed_at');
            $table->foreignId('return_requested_by')->nullable()->after('catatan_pengembalian')->constrained('users')->nullOnDelete();
            $table->timestamp('return_requested_at')->nullable()->after('return_requested_by');
            $table->foreignId('returned_by')->nullable()->after('return_requested_at')->constrained('users')->nullOnDelete();
            $table->timestamp('returned_at')->nullable()->after('returned_by');
        });
    }

    public function down(): void
    {
        Schema::table('permintaans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('returned_by');
            $table->dropConstrainedForeignId('return_requested_by');
            $table->dropColumn([
                'catatan_pengembalian',
                'return_requested_at',
                'returned_at',
            ]);

            $table->enum('status', [
                'diajukan',
                'diverifikasi',
                'disetujui',
                'ditolak',
                'selesai',
            ])->default('diajukan')->change();
        });
    }
};
