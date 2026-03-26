<?php

namespace App\Services;

class LicenseService
{
    private $licensePath;

    public function __construct()
    {
        $this->licensePath =
            base_path('licdata/license.json');
    }

    public function isValid()
    {
        if (!file_exists($this->licensePath)) {
            return false;
        }

        $data = json_decode(
            file_get_contents($this->licensePath),
            true
        );

        if (!$data) {
            return false;
        }

        if (!isset($data['expiry'])) {
            return false;
        }

        $expiry = strtotime($data['expiry']);

        if (time() > $expiry) {
            return false;
        }

        return true;
    }
}