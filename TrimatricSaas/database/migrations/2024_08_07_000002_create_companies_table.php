<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id()->comment('Company/Tenant ID');
            $table->unsignedBigInteger('country_id')->comment('FK to country');
            $table->string('name', 150)->unique()->comment('Company or tenant name');
            $table->string('description', 255)->nullable()->comment('Details about the company');
            $table->string('address', 255)->nullable()->comment('Address of the company');
            $table->string('contact_no', 255)->nullable()->comment('Contact No of the company');
            $table->string('logo', 255)->nullable()->comment('Path or URL to company logo');
            $table->unsignedBigInteger('created_by')->nullable()->comment('User who created this company');
            $table->unsignedBigInteger('updated_by')->nullable()->comment('User who last updated this company');
            $table->timestamps();
            $table->softDeletes();

            $table->unique('name', 'uq_company_name');
            $table->index('deleted_at', 'idx_company_deleted_at');
            $table->index('created_by', 'idx_company_created_by');
            $table->index('updated_by', 'idx_company_updated_by');

            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
