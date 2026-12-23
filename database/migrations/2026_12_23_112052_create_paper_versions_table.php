<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'launcher-metadata';
    public function up(): void
    {
        Schema::create('paper_versions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('channel');
            $table->string('downloadUrl');
            $table->string('filename');
            $table->boolean('promoted');
            $table->string('sha256');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paper_versions');
    }
};
