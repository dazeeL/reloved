<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'username' => fn (Blueprint $table) => $table->string('username', 40)->nullable(),
            'phone' => fn (Blueprint $table) => $table->string('phone', 20)->nullable(),
            'birth_date' => fn (Blueprint $table) => $table->date('birth_date')->nullable(),
            'gender' => fn (Blueprint $table) => $table->string('gender', 1)->nullable(),
            'bio' => fn (Blueprint $table) => $table->string('bio', 160)->nullable(),
            'recipient_name' => fn (Blueprint $table) => $table->string('recipient_name', 100)->nullable(),
            'recipient_phone' => fn (Blueprint $table) => $table->string('recipient_phone', 20)->nullable(),
            'province' => fn (Blueprint $table) => $table->string('province', 100)->nullable(),
            'district' => fn (Blueprint $table) => $table->string('district', 100)->nullable(),
            'postal_code' => fn (Blueprint $table) => $table->string('postal_code', 5)->nullable(),
            'address' => fn (Blueprint $table) => $table->string('address', 500)->nullable(),
            'bank_name' => fn (Blueprint $table) => $table->string('bank_name', 50)->nullable(),
            'bank_account' => fn (Blueprint $table) => $table->string('bank_account', 20)->nullable(),
            'bank_holder' => fn (Blueprint $table) => $table->string('bank_holder', 100)->nullable(),
            'payment_method' => fn (Blueprint $table) => $table->string('payment_method', 30)->nullable(),
            'photo_url' => fn (Blueprint $table) => $table->string('photo_url', 500)->nullable(),
        ];

        foreach ($columns as $name => $addColumn) {
            if (! Schema::hasColumn('users', $name)) {
                Schema::table('users', $addColumn);
            }
        }
    }

    public function down(): void
    {
        $columns = [
            'username', 'phone', 'birth_date', 'gender', 'bio', 'recipient_name', 'recipient_phone',
            'province', 'district', 'postal_code', 'address', 'bank_name', 'bank_account', 'bank_holder',
            'payment_method', 'photo_url',
        ];

        foreach ($columns as $name) {
            if (Schema::hasColumn('users', $name)) {
                Schema::table('users', fn (Blueprint $table) => $table->dropColumn($name));
            }
        }
    }
};
