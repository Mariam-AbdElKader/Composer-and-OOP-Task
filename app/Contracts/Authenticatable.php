<?php
namespace App\Contracts;

interface Authenticatable
{
    public function login(string $email, string $password): bool;
    public function logout(): void;
}
