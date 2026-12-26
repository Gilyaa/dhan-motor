<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('finance_rates', function (Blueprint $table) {
            $table->foreignId('provider_id')->nullable()->constrained('finance_providers')->nullOnDelete()->after('id');
            $table->string('nama_paket')->nullable()->after('provider_id');
            $table->decimal('min_dp_persen', 5, 2)->nullable()->after('nama_paket');
            $table->integer('tenor_min')->nullable()->after('min_dp_persen');
            $table->integer('tenor_max')->nullable()->after('tenor_min');
            $table->decimal('rate_flat', 8, 2)->nullable()->after('tenor_max');
            $table->decimal('margin_syariah', 8, 2)->nullable()->after('rate_flat');
            $table->decimal('admin_fee', 15, 2)->nullable()->after('margin_syariah');
            $table->decimal('asuransi', 15, 2)->nullable()->after('admin_fee');
        });
    }

    public function down(): void
    {
        Schema::table('finance_rates', function (Blueprint $table) {
            $table->dropConstrainedForeignId('provider_id');
            $table->dropColumn([
                'nama_paket',
                'min_dp_persen',
                'tenor_min',
                'tenor_max',
                'rate_flat',
                'margin_syariah',
                'admin_fee',
                'asuransi',
            ]);
        });
    }
};