<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(StoreSeeder::class);

        if (! User::where('is_admin', true)->exists()) {
            // Şifre kaynak koda yazılmaz: .env içindeki ADMIN_INITIAL_PASSWORD kullanılır, yoksa rastgele üretilir.
            $password = env('ADMIN_INITIAL_PASSWORD') ?: Str::password(14, symbols: false);
            User::create([
                'name' => 'Demo Yönetici',
                'email' => env('ADMIN_EMAIL', 'admin@vansporstore.test'),
                'password' => $password,
                'is_admin' => true,
                'must_change_password' => true,
            ]);
            if ($this->command) {
                $this->command->warn('Yönetici: '.env('ADMIN_EMAIL', 'admin@vansporstore.test').' / '.$password.' (ilk girişte değiştirilmesi istenir)');
            }
        }
    }
}
