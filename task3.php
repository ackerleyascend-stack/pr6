<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

class Employee
{
    public function __construct(protected string $name, protected float $salary) {}

    public function getInfo(): string
    {
        return "{$this->name}, зарплата {$this->salary} руб.";
    }
}

class Manager extends Employee
{
    public function __construct(string $name, float $salary, private string $department)
    {
        parent::__construct($name, $salary);
    }

    public function getInfo(): string
    {
        return parent::getInfo() . ", отдел: {$this->department}";
    }

    public function __destruct()
    {
        echo "Менеджер {$this->name} освобождён от должности<br>";
    }
}

$staff = [
    new Employee('Олег', 60000),
    new Manager('Анна', 90000, 'Продажи'),
    new Manager('Иван', 95000, 'Разработка'),
];
foreach ($staff as $person) {
    echo $person->getInfo() . '<br>';
}
