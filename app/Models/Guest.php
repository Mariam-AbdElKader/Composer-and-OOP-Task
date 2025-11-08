<?php
namespace App\Models;

use App\Abstracts\Person;

class Guest extends Person
{
    public function getRole(): string
    {
        return "Guest";
    }
}