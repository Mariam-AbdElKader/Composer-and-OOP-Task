<?php
require 'vendor/autoload.php';

use App\Models\User;
use App\Models\Admin;
use App\Models\Guest;

echo "<h2>OOP Project Example</h2>";

// Create normal user
$user = new User("Marwa", 22, "marwa@example.com", "12345");

if ($user->login("marwa@example.com", "12345")) {
    echo "{$user->getName()} logged in successfully as {$user->getRole()}.<br>";
}

$user->logout();

// Create admin
$admin = new Admin("Mona", 30, "mona@admin.com", "admin123");
echo "{$admin->getName()} is an {$admin->getRole()}.<br>";

// Admin deletes user
$admin->deleteUser($user);

// Guest user
$guest = new Guest("Omar", 19);
echo "{$guest->getName()} is a {$guest->getRole()}.<br>";
