<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('unit_kerja_id')->nullable()->after('email');
            $table->boolean('is_aktif')->default(true)->after('unit_kerja_id');
            $table->timestamp('last_login_at')->nullable()->after('is_aktif');

            $table->foreign('unit_kerja_id')
                  ->references('id')
                  ->on('unit_kerja')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['unit_kerja_id']);
            $table->dropColumn(['unit_kerja_id', 'is_aktif', 'last_login_at']);
        });
    }
};
