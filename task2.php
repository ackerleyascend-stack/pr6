<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=utf-8');

class Cart
{
    private array $items = [];

    public function __construct(array $items = [])
    {
        foreach ($items as $name => $price) {
            $this->addItem($name, $price);
        }
    }

    public function addItem(string $name, float $price): void
    {
        if ($price < 0) {
            throw new InvalidArgumentException('Цена не может быть отрицательной');
        }
        $this->items[$name] = $price;
    }

    public function removeItem(string $name): void
    {
        unset($this->items[$name]);
    }

    public function getTotal(): float
    {
        return array_sum($this->items);
    }

    public function __destruct()
    {
        echo 'Корзина закрыта. Товаров: ' . count($this->items) . ", сумма: {$this->getTotal()} руб.<br>";
    }
}

$cart = new Cart(['Книга' => 500, 'Ручка' => 50]);
echo "Сумма: {$cart->getTotal()} руб.<br>";
$cart->addItem('Рюкзак', 2500);
echo "После добавления: {$cart->getTotal()} руб.<br>";
$cart->removeItem('Ручка');
echo "После удаления: {$cart->getTotal()} руб.<br>";

try {
    $cart->addItem('Ошибка', -10);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . '<br>';
}
