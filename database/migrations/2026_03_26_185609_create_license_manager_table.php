<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('license_manager', function (Blueprint $table) {
            $table->id();
            $table->text('license_key');            // Encrypted license key from your company
            $table->string('client_id')->nullable(); // Client identifier
            $table->timestamp('activated_at')->nullable(); // When client entered the key
            $table->timestamp('expires_at')->nullable();   // When license expires (1 year)
            $table->boolean('is_active')->default(false);  // true = working, false = blocked
            $table->string('plan')->default('standard');   // License plan name
            $table->timestamps();                          // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('license_manager');
    }
};