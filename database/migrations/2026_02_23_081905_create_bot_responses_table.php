<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bot_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bot_id')->constrained()->onDelete('cascade');
            $table->string('keyword');
            $table->text('response');
            $table->integer('priority')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('bot_responses'); }
};
