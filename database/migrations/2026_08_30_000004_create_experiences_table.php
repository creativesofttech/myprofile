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
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('city');
            $table->string('state');
            $table->string('worked_from_month');
            $table->unsignedSmallInteger('worked_from_year');
            $table->string('worked_to_month')->nullable();
            $table->unsignedSmallInteger('worked_to_year')->nullable();
            $table->boolean('is_present')->default(false);
            $table->string('designation');
            $table->text('roles_and_responsibilities');
            $table->string('ctc');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
