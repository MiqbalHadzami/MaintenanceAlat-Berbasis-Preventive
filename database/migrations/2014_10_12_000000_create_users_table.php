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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Data User
            $table->string('name');
            $table->string('email')->unique();

            // Google Login
            $table->string('google_id')->nullable();

            // Role
            // 1 = Admin
            // 2 = Petani
            $table->tinyInteger('role')->default(2);

            // Status Akun
            // 1 = Aktif
            // 0 = Nonaktif
            $table->tinyInteger('status')->default(1);

            // Informasi Tambahan
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();

            // Laravel Default
            $table->timestamp('email_verified_at')->nullable();

            // Nullable karena login menggunakan Google
            $table->string('password')->nullable();

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
