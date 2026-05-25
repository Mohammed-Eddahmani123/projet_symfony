<?php
namespace App\Cart;

use Symfony\Component\HttpFoundation\RequestStack;

class SessionCartProvider implements CartProviderInterface
{
    private const STORAGE_KEY = 'shopping_cart_data';

    public function __construct(private readonly RequestStack $requestContext) {}

    private function getActiveSession()
    {
        return $this->requestContext->getSession();
    }

    public function add(int $identifier, int $qty): void
    {
        $currentCart = $this->getItems();
        $currentCart[$identifier] = ($currentCart[$identifier] ?? 0) + $qty;
        
        $this->getActiveSession()->set(self::STORAGE_KEY, $currentCart);
    }

    public function remove(int $identifier): void
    {
        $currentCart = $this->getItems();
        
        if (isset($currentCart[$identifier])) {
            unset($currentCart[$identifier]);
            $this->getActiveSession()->set(self::STORAGE_KEY, $currentCart);
        }
    }

    public function getItems(): array
    {
        return $this->getActiveSession()->get(self::STORAGE_KEY, []);
    }

    public function clear(): void
    {
        $this->getActiveSession()->remove(self::STORAGE_KEY);
    }
}
