<?php

require_once __DIR__ . '/CivitasAkademika.php';

class Dosen extends CivitasAkademika
{
    public function __construct(
        private string $nidn,
        string $nama,
        string $email
    ) {
        parent::__construct($nama, $email);
    }

    public function getNidn(): string
    {
        return $this->nidn;
    }

    // Override method parent
    public function labelIdentitas(): string
    {
        return 'NIDN ' . $this->nidn . ' - ' . $this->nama;
    }
}
