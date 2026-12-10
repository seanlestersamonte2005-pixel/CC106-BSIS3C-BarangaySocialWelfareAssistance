<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('assistance_records', function(Blueprint $table){ $table->id(); $table->foreignId('beneficiary_id')->constrained()->cascadeOnDelete(); $table->enum('assistance_type',['Financial','Medical','Burial','Educational','In-kind']); $table->text('description')->nullable(); $table->decimal('amount',12,2)->nullable(); $table->date('date_received'); $table->enum('status',['Pending','Approved','Released','Rejected'])->default('Pending'); $table->timestamps(); }); } public function down(): void { Schema::dropIfExists('assistance_records'); } };
