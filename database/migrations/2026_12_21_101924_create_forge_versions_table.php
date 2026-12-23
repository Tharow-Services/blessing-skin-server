<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'launcher-metadata';
    public function up(): void
    {
        Schema::create('forge_versions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('clientSha1Hash')->nullable();
            $table->integer('clientSize')->nullable();
            $table->string('installerSha1Hash')->nullable();
            $table->integer('installerSize')->nullable();
            $table->string('minecraft');
            $table->string('rawVersion')->nullable();
            $table->boolean('recommended');
            $table->string('serverSha1Hash')->nullable();
            $table->integer('serverSize')->nullable();
            $table->string('universalSha1Hash')->nullable();
            $table->integer('universalSize')->nullable();
            $table->string('version');
            $table->boolean('legacy');
            $table->timestamps();//
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forge_versions');
    }
};
