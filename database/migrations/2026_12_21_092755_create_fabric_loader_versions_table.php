<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    protected $connection = 'launcher-metadata';
    public function up(): void
    {
        Schema::create('fabric_loader_versions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('build');
            $table->json('clientJson');
            $table->json('serverJson');
            $table->boolean('stable');
            $table->string('version');
            $table->boolean('legacy');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fabric_loader_versions');
    }
};
