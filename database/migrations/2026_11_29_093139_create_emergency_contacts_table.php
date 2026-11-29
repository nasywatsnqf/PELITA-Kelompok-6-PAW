<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('relation', 100)->nullable();
            $table->string('phone', 30)->nullable();
            $table->timestamps();
        });

        // Memindahkan kontak lama dari tabel users
        $users = DB::table('users')->get();

        foreach ($users as $user) {
            $name = trim($user->emergency_contact_name ?? '');
            $relation = trim($user->emergency_contact_relation ?? '');
            $phone = trim($user->emergency_contact_phone ?? '');

            if ($name !== '' || $relation !== '' || $phone !== '') {
                DB::table('emergency_contacts')->insert([
                    'user_id' => $user->id,
                    'name' => $name ?: null,
                    'relation' => $relation ?: null,
                    'phone' => $phone ?: null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_contacts');
    }
};