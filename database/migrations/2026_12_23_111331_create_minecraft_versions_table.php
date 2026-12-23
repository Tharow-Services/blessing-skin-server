<?php

use App\Enums\MinecraftVersionType;
use App\Models\MinecraftVersion;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'launcher-metadata';
    public function up(): void
    {
        Schema::create('minecraft_versions', function (Blueprint $table) {
            $table->increments('id');
            $table->boolean('hasServer');
            $table->string('sha1Hash');
            $table->integer('size');
            $table->enum('type', MinecraftVersionType::cases())->default(MinecraftVersionType::EXPERIMENT);
            $table->string('url');
            $table->string('version');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('minecraft_versions');
    }
};
