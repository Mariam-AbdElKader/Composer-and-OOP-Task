<?php
namespace App\Traits;

trait HasEmail
{
    protected string $email;

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("Invalid email format.");
        }
        $this->email = $email;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
