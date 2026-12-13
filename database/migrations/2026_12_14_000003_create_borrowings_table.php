<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('borrowings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->string('status', 10)->default('pending'); // pending|borrowed|returned|cancelled
            $t->date('due_date');
            $t->string('notes', 500)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('borrowings'); }
};
