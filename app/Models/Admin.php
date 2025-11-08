<?php
namespace App\Models;

class Admin extends User
{
    public function getRole(): string
    {
        return 'Admin';
    }

    public function deleteUser(User $user): void
    {
        echo "Admin {$this->getName()} deleted {$user->getRole()} {$user->getName()}.<br>";
    }
}
