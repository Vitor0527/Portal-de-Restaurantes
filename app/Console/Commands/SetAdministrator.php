<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetAdministrator extends Command
{
    protected $signature = 'user:admin {email} {--revoke}';

    protected $description = 'Atribuir ou retirar acesso de administrador a uma conta existente';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Conta não encontrada. Crie primeiro a conta no portal.');

            return self::FAILURE;
        }

        $user->is_admin = ! $this->option('revoke');
        $user->save();
        $this->info($user->is_admin ? 'Acesso de administrador atribuído.' : 'Acesso de administrador retirado.');

        return self::SUCCESS;
    }
}
