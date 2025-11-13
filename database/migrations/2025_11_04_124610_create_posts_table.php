<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories');
            $table->foreignId('user_id')->constrained('users');
            $table->string('title');
            $table->text('text');
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
        });
        DB::statement('ALTER TABLE posts ADD CONSTRAINT check_title_length CHECK (LENGTH(title) >= 3)');
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
