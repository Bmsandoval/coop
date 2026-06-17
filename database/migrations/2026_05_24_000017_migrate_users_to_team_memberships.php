<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('current_organization_id')
                ->nullable()
                ->after('id')
                ->constrained('organizations')
                ->nullOnDelete();
        });

        DB::table('users')->orderBy('id')->each(function (object $user): void {
            DB::table('team_memberships')->insert([
                'user_id' => $user->id,
                'organization_id' => $user->organization_id,
                'role' => $user->role,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('users')
                ->where('id', $user->id)
                ->update(['current_organization_id' => $user->organization_id]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('organization_id');
            $table->dropColumn('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('organization_id')
                ->nullable()
                ->after('id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('role')->default('employee')->after('organization_id');
        });

        DB::table('users')->orderBy('id')->each(function (object $user): void {
            $membership = DB::table('team_memberships')
                ->where('user_id', $user->id)
                ->where('organization_id', $user->current_organization_id)
                ->first();

            if ($membership === null) {
                $membership = DB::table('team_memberships')
                    ->where('user_id', $user->id)
                    ->first();
            }

            if ($membership !== null) {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update([
                        'organization_id' => $membership->organization_id,
                        'role' => $membership->role,
                    ]);
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('current_organization_id');
        });
    }
};
