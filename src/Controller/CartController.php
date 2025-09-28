<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CartController extends AbstractController
{
    #[Route('/cart', name: 'cart')]
    public function index(Request $request, ProductRepository $productRepo): Response
    {
        $cart = $request->getSession()->get('cart', []);
        $cartItems = [];
        foreach ($cart as $productId => $quantity) {
            $product = $productRepo->find($productId);
            if ($product) {
                $cartItems[] = ['product' => $product, 'quantity' => $quantity];
            }
        }

        return $this->render('cart/index.html.twig', [
            'cartItems' => $cartItems,
        ]);
    }

    #[Route('/cart/add/{id}', name: 'cart_add')]
    public function add(int $id, Request $request, ProductRepository $productRepo): Response
    {
        $product = $productRepo->find($id);
        if (!$product) {
            throw $this->createNotFoundException('Product not found');
        }

        $cart = $request->getSession()->get('cart', []);
        $cart[$id] = ($cart[$id] ?? 0) + 1;
        $request->getSession()->set('cart', $cart);

        return $this->redirectToRoute('cart');
    }

    #[Route('/cart/remove/{id}', name: 'cart_remove')]
    public function remove(int $id, Request $request): Response
    {
        $cart = $request->getSession()->get('cart', []);
        unset($cart[$id]);
        $request->getSession()->set('cart', $cart);

        return $this->redirectToRoute('cart');
    }
}