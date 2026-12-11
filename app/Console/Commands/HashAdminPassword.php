<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

/**
 * Crea la versión cifrada de la contraseña del panel para pegarla en el .env del servidor.
 * La contraseña se escribe oculta y no se guarda en ningún lado.
 */
#[Signature('admin:hash')]
#[Description('Cifra la contraseña del panel /admin para pegarla en ADMIN_PASSWORD_HASH')]
class HashAdminPassword extends Command
{
    private const MIN_LENGTH = 16;

    public function handle(): int
    {
        $password = (string) $this->secret('Escribe la nueva contraseña del panel (no se verá mientras escribes)');

        if (mb_strlen($password) < self::MIN_LENGTH) {
            $this->error('La contraseña debe tener al menos '.self::MIN_LENGTH.' caracteres.');

            return self::FAILURE;
        }

        if ($password !== (string) $this->secret('Escríbela otra vez')) {
            $this->error('Las dos contraseñas no coinciden.');

            return self::FAILURE;
        }

        $this->info('Copia esta línea completa en el archivo .env del servidor, en lugar de ADMIN_PASSWORD:');
        $this->newLine();
        $this->line("ADMIN_PASSWORD_HASH='".Hash::make($password)."'");

        return self::SUCCESS;
    }
}
