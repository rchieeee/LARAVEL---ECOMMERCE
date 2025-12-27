<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

return new class extends Migration
{
    public function up(): void
    {
        // USERS COLLECTION
        Schema::connection('mongodb')->create('users', function (Blueprint $collection) {
            $collection->unique('email');        // ✅ FIXED
            $collection->index('google_id');
            $collection->index('created_at');
        });

        // PASSWORD RESET TOKENS COLLECTION
        Schema::connection('mongodb')->create('password_reset_tokens', function (Blueprint $collection) {
            $collection->index('email');
            $collection->index('created_at');
        });

        // SESSIONS COLLECTION
        Schema::connection('mongodb')->create('sessions', function (Blueprint $collection) {
            $collection->index('user_id');
            $collection->index('last_activity');
        });
    }

    public function down(): void
    {
        Schema::connection('mongodb')->dropIfExists('users');
        Schema::connection('mongodb')->dropIfExists('password_reset_tokens');
        Schema::connection('mongodb')->dropIfExists('sessions');
    }
};
