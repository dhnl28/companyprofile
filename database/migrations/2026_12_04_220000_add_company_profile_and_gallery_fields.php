<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->string('name', 150)->nullable();
            $table->text('about')->nullable();
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();
            $table->string('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('logo')->nullable();
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->string('title')->nullable();
            $table->string('image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'about',
                'vision',
                'mission',
                'address',
                'phone',
                'email',
                'logo',
            ]);
        });

        Schema::table('galleries', function (Blueprint $table) {
            $table->dropColumn(['title', 'image']);
        });
    }
};
