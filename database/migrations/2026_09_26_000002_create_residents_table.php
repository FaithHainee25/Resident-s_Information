<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('residents', function (Blueprint $table) {
            $table->id();

            // Identity
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name')->index();
            $table->string('suffix', 10)->nullable();
            $table->string('sex', 6);
            $table->date('birthdate');
            $table->string('civil_status', 20);

            // Contact & address
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('house_no', 20)->nullable();
            $table->string('street')->nullable();
            $table->string('purok')->nullable()->index();

            // Socio-economic
            $table->string('occupation')->nullable();
            $table->boolean('is_voter')->default(false);
            $table->boolean('is_pwd')->default(false);
            $table->boolean('is_4ps')->default(false);
            $table->boolean('is_indigent')->default(false);

            // Household
            $table->foreignId('household_id')->nullable()->constrained()->nullOnDelete();
            $table->string('relationship_to_head', 30)->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
