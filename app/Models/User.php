<?php
namespace App\Models;

use App\Abstracts\Person;
use App\Contracts\Authenticatable;
use App\Traits\HasEmail;

class User extends Person implements Authenticatable
{
    use HasEmail;

    protected string $password;

    public function __construct(string $name, int $age, string $email, string $password)
    {
        parent::__construct($name, $age);
        $this->setEmail($email);
        $this->password = $password;
    }

    public function getRole(): string
    {
        return 'User';
    }

    public function login(string $email, string $password): bool
    {
        return $this->email === $email && $this->password === $password;
    }

    public function logout(): void
    {
        echo "{$this->name} logged out.<br>";
    }

    // Polymorphism (override method)
    public function getName(): string
    {
        return strtoupper($this->name);
    }
}
