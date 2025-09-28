<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Form\OrderType;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class OrderController extends AbstractController
{
    #[Route('/order', name: 'order_create')]
    public function create(Request $request, ProductRepository $productRepo, EntityManagerInterface $em): Response
    {
        $cart = $request->getSession()->get('cart', []);
        if (empty($cart)) {
            $this->addFlash('error', 'Your cart is empty');
            return $this->redirectToRoute('cart');
        }

        $order = new Order();
        $order->setUser($this->getUser())
              ->setCreatedAt(new \DateTimeImmutable())
              ->setStatus('pending');

        $total = 0;
        foreach ($cart as $productId => $quantity) {
            $product = $productRepo->find($productId);
            if ($product) {
                $orderItem = new OrderItem();
                $orderItem->setParentOrder($order)
                          ->setProduct($product)
                          ->setQuantity($quantity)
                          ->setPrice((string)$product->getPrice());
                $order->addItem($orderItem);
                $em->persist($orderItem);
                $total += $product->getPrice() * $quantity;
            }
        }
        $order->setTotal($total);

        $form = $this->createForm(OrderType::class, $order);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($order);
            $em->flush();
            $request->getSession()->set('cart', []); // Очистка корзины
            $this->addFlash('success', 'Order created successfully');
            return $this->redirectToRoute('home');
        }

        return $this->render('order/form.html.twig', [
            'form' => $form->createView(),
            'cart' => $cart,
            'productRepo' => $productRepo,
        ]);
    }
}