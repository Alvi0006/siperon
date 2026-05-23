<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'created_by')) {
                $table->foreignId('created_by')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('bookings', 'role_input')) {
                $table->string('role_input')->nullable()->after('created_by');
            }
            if (! Schema::hasColumn('bookings', 'nama_admin_input')) {
                $table->string('nama_admin_input')->nullable()->after('role_input');
            }
            if (! Schema::hasColumn('bookings', 'locked_by')) {
                $table->foreignId('locked_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('bookings', 'locked_at')) {
                $table->timestamp('locked_at')->nullable()->after('locked_by');
            }
        });

        foreach ($this->adminAccounts() as $account) {
                $password = match ($account['email']) {
                'admin@perpustakaan.test' => 'admin123',
                'umum@perpustakaan.test' => 'dispersip2026',
                'anak@perpustakaan.test' => 'dispersip2026',
                'teater@perpustakaan.test' =>'dispersip2026',
                default => 'password123',
            };

            $exists = DB::table('users')->where('email', $account['email'])->first();

            if ($exists) {
                DB::table('users')->where('email', $account['email'])->update([
                    'name' => $exists->name ?: $account['name'],
                    'role' => $account['role'],
                    'updated_at' => now(),
                ]);

                continue;
            }

            DB::table('users')->insert([
                'name' => $account['name'],
                'email' => $account['email'],
                'password' => Hash::make('dispersip2026'),
                'role' => $account['role'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            foreach (['locked_at', 'locked_by', 'nama_admin_input', 'role_input', 'created_by'] as $column) {
                if (Schema::hasColumn('bookings', $column)) {
                    if (in_array($column, ['created_by', 'locked_by'], true)) {
                        $table->dropConstrainedForeignId($column);
                    } else {
                        $table->dropColumn($column);
                    }
                }
            }
        });
    }

    private function adminAccounts(): array
    {
        return [
            ['name' => 'Super Admin SIPERON', 'email' => 'admin@perpustakaan.test', 'role' => 'super_admin'],
            ['name' => 'Admin Layanan Umum', 'email' => 'umum@perpustakaan.test', 'role' => 'admin_umum'],
            ['name' => 'Admin Layanan Anak', 'email' => 'anak@perpustakaan.test', 'role' => 'admin_anak'],
            ['name' => 'Admin Layanan Teater', 'email' => 'teater@perpustakaan.test', 'role' => 'admin_teater'],
        ];
    }
};
