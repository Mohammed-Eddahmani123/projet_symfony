<?php
namespace App\Service;

use App\Cart\CartProviderInterface;
use App\Cart\SessionCartProvider;
use App\Repository\ProductRepository;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class ShoppingCartManager
{
    public function __construct(
        #[Autowire(service: SessionCartProvider::class)]
        private CartProviderInterface $cartProvider,
        private ProductRepository $productRepository
    ) {}

    public function addProduct(int $id, int $qty = 1): void {
        $this->cartProvider->add($id, $qty);
    }

    public function removeProduct(int $id): void {
        $this->cartProvider->remove($id);
    }

    public function emptyCart(): void {
        $this->cartProvider->clear();
    }

    public function getDetailedCart(): array {
        $details = [];
        $items = $this->cartProvider->getItems();

        foreach ($items as $id => $qty) {
            $product = $this->productRepository->find($id);
            if ($product) {
                $details[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'subtotal' => $product->getPrice() * $qty
                ];
            }
        }

        return $details;
    }

    public function calculateTotal(array $detailedCart): float {
        $total = 0.0;
        foreach ($detailedCart as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }
}
