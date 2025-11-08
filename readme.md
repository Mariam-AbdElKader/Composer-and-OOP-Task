# PHP OOP Project

A simple PHP project demonstrating all major Object-Oriented Programming (OOP) principles, organized with namespaces inside an `app/` folder, and executed from `index.php`.

## 📁 Project Structure

```
project/
│
├── app/
│   ├── Abstracts/
│   │   └── Person.php
│   ├── Contracts/
│   │   └── Authenticatable.php
│   ├── Traits/
│   │   └── HasEmail.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Admin.php
│   │   └── Guest.php
│
├── index.php
└── composer.json (optional, for autoload)
```

## ⚙️ Features & Concepts Covered

| Concept            | Description                                                                 |
|--------------------|-----------------------------------------------------------------------------|
| Encapsulation      | Private/protected properties with getters and setters (Person, User).      |
| Inheritance        | Admin and Guest extend from base classes (User → Person).                  |
| Polymorphism       | Method overriding (getRole() and getName()).                               |
| Abstraction        | Person is an abstract class requiring getRole() implementation.            |
| Interface          | Authenticatable defines login/logout behavior.                             |
| Trait              | HasEmail handles email validation and accessors.                           |
| Namespace Usage    | All files inside App\ namespace for clean organization.                    |

## 🚀 How to Run

1. Clone or copy the project files.
2. Initialize Composer autoload:
    ```bash
    composer dump-autoload
    ```
3. Run the project in your local PHP server:
    ```bash
    php -S localhost:8000
    ```
4. Open your browser and visit:
    ```
    http://localhost:8000/index.php
    ```

## 🧠 Example Output

```
OOP Project Example
MARWA logged in successfully as User.
MARWA logged out.
MONA is an Admin.
Admin MONA deleted user MARWA.
Omar is a Guest.
```

## ✨ Author

**Mariam (aka Marmaz)**  
💻 PHP Developer & Learner  
📚 Practicing OOP
