<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uposatha_days', function (Blueprint $table) {
            $table->id();
            $table->string('observance');
            $table->date('falls_on')->nullable();
            $table->string('tradition');
            $table->boolean('gather')->default(false);
            $table->string('country');
            $table->string('lunar_label');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uposatha_days');
    }
};
