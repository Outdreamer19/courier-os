<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Users were unique on email across every courier, so one person could not
 * hold an account on two couriers with the same address. Uniqueness is now per
 * courier.
 *
 * Platform accounts (tenant_id null) are still checked in app code: most
 * databases let several NULLs sit in a unique index.
 *
 * Adding the new index cannot fail on existing data, because the old index
 * already guaranteed that email was unique, which implies (tenant_id, email) is.
 * Rolling back fails if two couriers now share an address.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_email_unique');
            $table->unique(['tenant_id', 'email']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'email']);
            $table->unique('email');
        });
    }
};
