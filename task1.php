<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

class User
{
    public function __construct(public string $login, private string $password, public string $email) {}

    public function showInfo(): void
    {
        $mask = str_repeat('*', strlen($this->password));
        echo "Логин: {$this->login}<br>Пароль: $mask<br>Email: {$this->email}<br><br>";
    }

    public function __destruct()
    {
        echo "Пользователь {$this->login} удалён из системы<br>";
    }
}

$first = new User('ivan_petrov', 'qwerty', 'ivan@example.com');
$second = new User('maria_s', 'secret', 'maria@example.com');
$first->showInfo();
$second->showInfo();

unset($first);
echo 'Конец скрипта<br>';
