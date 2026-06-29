<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuditVerificationTable extends Migration
{
    public function up()
    {
        Schema::create('audit_verification', function (Blueprint $table) {
            $table->id();
            $table->string('vote_hash', 64);
            $table->string('block_hash', 64);
            $table->string('previous_hash', 64)->nullable();
            $table->integer('block_index');
            $table->timestamp('timestamp');
            $table->timestamps();
            
            $table->index('vote_hash');
            $table->index('block_hash');
        });
    }

    public function down()
    {
        Schema::dropIfExists('audit_verification');
    }
}