<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('activities')) {
            Schema::create('activities', function (Blueprint $table) {
                $table->id();
                $table->string('type', 50);
                $table->string('message');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        } else {
            if (!Schema::hasColumn('activities', 'description')) {
                Schema::table('activities', function (Blueprint $table) {
                    $table->text('description')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};


