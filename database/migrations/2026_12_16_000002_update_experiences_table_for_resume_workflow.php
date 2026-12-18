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
        Schema::table('experiences', function (Blueprint $table) {
            $table->string('city')->nullable()->change();
            $table->string('state')->nullable()->change();
            $table->text('roles_and_responsibilities')->nullable()->change();
            $table->string('ctc')->nullable()->change();
            $table->boolean('is_active')->default(true)->after('ctc');
            $table->boolean('show_description_on_resume')->default(true)->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'show_description_on_resume']);
            $table->string('city')->nullable(false)->change();
            $table->string('state')->nullable(false)->change();
            $table->text('roles_and_responsibilities')->nullable(false)->change();
            $table->string('ctc')->nullable(false)->change();
        });
    }
};
