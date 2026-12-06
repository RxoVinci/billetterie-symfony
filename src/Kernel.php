<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    /**
     * @return list<string> An array of allowed values for APP_ENV
     */
    private function getAllowedEnvs(): array
    {
        return ['prod', 'dev', 'test'];
    }

    // on met l'heure de Paris pour que les dates (réservation, inscription...) soient justes
    public function boot(): void
    {
        date_default_timezone_set('Europe/Paris');
        parent::boot();
    }
}
