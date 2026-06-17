<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->string('invite_code', 16)->nullable()->after('slug');
        });

        DB::table('organizations')->orderBy('id')->each(function (object $organization): void {
            DB::table('organizations')
                ->where('id', $organization->id)
                ->update(['invite_code' => $this->generateInviteCode()]);
        });

        Schema::table('organizations', function (Blueprint $table) {
            $table->unique('invite_code');
        });
    }

    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropUnique(['invite_code']);
            $table->dropColumn('invite_code');
        });
    }

    private function generateInviteCode(): string
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (DB::table('organizations')->where('invite_code', $code)->exists());

        return $code;
    }
};
