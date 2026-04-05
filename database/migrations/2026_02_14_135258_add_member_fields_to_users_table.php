<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {

        // HAPUS BARIS ROLE
        // $table->string('role')->default('member');

        $table->date('expired_at')->nullable();
        $table->integer('device_limit')->default(1);
        $table->integer('device_used')->default(0);

    });
}
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'expired_at',
                'device_limit',
                'device_used'
            ]);

        });
    }
};
