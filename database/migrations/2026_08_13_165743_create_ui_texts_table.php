
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ui_texts', function (Blueprint $table) {
            $table->id();
            $table->string('text_key')->unique();
            $table->string('group')->nullable();
            $table->text('text');
            $table->json('translations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ui_texts');
    }
};