<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('puja_lists', function (Blueprint $table) {
            $table->id();
            $table->string('puja_name');
            $table->date('offered_on')->nullable();
            $table->string('thali_items');
            $table->string('leader_name');
            $table->boolean('sankalpa')->default(false);
            $table->boolean('home')->default(false);
            $table->text('steps')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('puja_lists');
    }
};
