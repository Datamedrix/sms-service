<?php

declare(strict_types=1);

use DMX\Support\Database\Schema\Blueprint;
use DMX\Support\Database\Migrations\Migration;

class SmsCreateFoundationTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        $this->schema->create('sms_log', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('gateway', 255)->index();
            $table->string('from', 255)->nullable()->index();
            $table->string('recipient', 255)->index();
            $table->string('text', 480);
            $table->enum('status', ['UNK', 'SENT', 'FAILED', 'ERROR'])->default('UNK')->index();
            $table->json('gateway_response')->nullable();
            $table->text('messages')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        $this->schema->dropIfExists('sms_log');
    }
}
