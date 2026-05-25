<?php
namespace App\Controller;

use App\Entity\Product;
use App\Service\ShoppingCartManager;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ShoppingCartController extends AbstractController
{
    public function __construct(private ShoppingCartManager $shoppingCartManager) {}

    #[Route('/cart', name: 'app_cart')]
    public function index(): Response
    {
        $detailedItems = $this->shoppingCartManager->getDetailedCart();
        $grandTotal = $this->shoppingCartManager->calculateTotal($detailedItems);

        return $this->render('cart/index.html.twig', [
            'items' => $detailedItems,
            'total' => $grandTotal,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'app_cart_add', methods: ['POST'])]
    public function addToCart(Product $product, Request $request): Response
    {
        $qty = $request->request->getInt('quantity', 1);
        $this->shoppingCartManager->addProduct($product->getId(), $qty);
        
        $this->addFlash('success', sprintf('Le produit "%s" a été ajouté.', $product->getName()));
        
        return $this->redirectToRoute('app_product_details', ['id' => $product->getId()]);
    }

    #[Route('/cart/remove/{id}', name: 'app_cart_remove', methods: ['POST'])]
    public function removeFromCart(int $id): Response
    {
        $this->shoppingCartManager->removeProduct($id);
        $this->addFlash('success', 'Élément retiré du panier.');
        
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/clear', name: 'app_cart_clear', methods: ['POST'])]
    public function clearCart(): Response
    {
        $this->shoppingCartManager->emptyCart();
        $this->addFlash('success', 'Votre panier a été entièrement vidé.');
        
        return $this->redirectToRoute('app_cart');
    }
}
