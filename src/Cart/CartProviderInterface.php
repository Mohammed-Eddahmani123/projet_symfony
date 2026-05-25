<?php
namespace App\Cart;

interface CartProviderInterface
{
    public function add(int $identifier, int $qty): void;
    public function remove(int $identifier): void;
    public function getItems(): array;
    public function clear(): void;
}
