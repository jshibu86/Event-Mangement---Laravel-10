<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contributors', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->text('description')->nullable();
            $t->boolean('status')->default(true);
            $t->timestamps();
        });
        Schema::table('events', function (Blueprint $t) {
            $t->decimal('per_head_amount', 12, 2)->nullable()->after('venue');
        });
        Schema::create('event_contributions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->foreignId('contributor_id')->constrained()->restrictOnDelete();
            $t->decimal('amount_due', 12, 2)->default(0);
            $t->decimal('amount_paid', 12, 2)->default(0);
            $t->string('payment_status')->default('not_paid');
            $t->timestamp('paid_at')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->unique(['event_id', 'contributor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_contributions');
        Schema::table('events', fn (Blueprint $t) => $t->dropColumn('per_head_amount'));
        Schema::dropIfExists('contributors');
    }
};
