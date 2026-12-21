<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('name')->nullable();
            $table->string('status')->default('subscribed')->index(); // subscribed, unsubscribed, bounced
            $table->string('source')->nullable();
            $table->string('token', 64)->unique();
            $table->timestamp('subscribed_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('newsletters', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->string('preheader')->nullable();
            $table->string('template')->default('signature');
            $table->json('content')->nullable(); // builder blocks
            $table->string('status')->default('draft')->index(); // draft, scheduled, sending, sent
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->unsignedInteger('recipients_count')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('newsletter_sends', function (Blueprint $table) {
            $table->id();
            $table->foreignId('newsletter_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subscriber_id')->constrained()->cascadeOnDelete();
            $table->uuid('token')->unique();
            $table->string('status')->default('queued'); // queued, sent, failed
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->unsignedInteger('open_count')->default(0);
            $table->timestamp('clicked_at')->nullable();
            $table->unsignedInteger('click_count')->default(0);
            $table->text('error')->nullable();
            $table->timestamps();
            $table->unique(['newsletter_id', 'subscriber_id']);
        });

        Schema::create('newsletter_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('newsletter_send_id')->constrained()->cascadeOnDelete();
            $table->string('url', 1000);
            $table->timestamp('created_at')->useCurrent();
        });

        // Every outgoing email, so admins can see what was sent and whether it failed
        Schema::create('mail_logs', function (Blueprint $table) {
            $table->id();
            $table->string('to');
            $table->string('subject')->nullable();
            $table->string('type')->nullable(); // newsletter, enquiry, digest, test
            $table->string('status')->default('sent'); // sent, failed
            $table->text('error')->nullable();
            $table->nullableMorphs('related');
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        foreach (['mail_logs', 'newsletter_clicks', 'newsletter_sends', 'newsletters', 'subscribers'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
