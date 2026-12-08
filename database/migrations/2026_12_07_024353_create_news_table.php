<?php

use App\Enums\NewsType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->increments('id');
            $table->longText('content');
            $table->string('imageUrl')->nullable();
            $table->text('title');
            $table->string('url')->nullable();
            $table->enum('type', NewsType::cases())->default(NewsType::General);
            $table->foreignId('user_id')->constrained('users', 'uid');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
