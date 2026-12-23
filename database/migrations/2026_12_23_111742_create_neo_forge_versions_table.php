<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'launcher-metadata';
    public function up(): void
    {
        Schema::create('neo_forge_versions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('minecraft');
            $table->string('rawVersion')->nullable();
            $table->boolean('recommended');
            $table->string('version');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('neo_forge_versions');
    }
};
