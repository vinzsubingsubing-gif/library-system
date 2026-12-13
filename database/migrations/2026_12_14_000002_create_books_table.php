<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('books', function (Blueprint $t) {
            $t->id();
            $t->string('title', 150);
            $t->string('author', 100);
            $t->string('isbn', 20)->unique();
            $t->string('category', 50);
            $t->text('description')->nullable();
            $t->unsignedSmallInteger('copies')->default(1);
            $t->string('cover_path')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('books'); }
};
