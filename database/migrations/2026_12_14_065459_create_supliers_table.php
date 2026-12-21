<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('supliers')) {
            Schema::create('supliers', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('alamat')->nullable();
                $table->string('no_telp')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('supliers', function (Blueprint $table) {
            if (!Schema::hasColumn('supliers', 'nama')) {
                $table->string('nama')->nullable();
            }
            if (!Schema::hasColumn('supliers', 'alamat')) {
                $table->string('alamat')->nullable();
            }
            if (!Schema::hasColumn('supliers', 'no_telp')) {
                $table->string('no_telp')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('supliers')) {
            return;
        }

        Schema::table('supliers', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['nama', 'alamat', 'no_telp'],
                fn (string $column): bool => Schema::hasColumn('supliers', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};