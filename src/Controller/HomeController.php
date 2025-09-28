<?php

namespace App\Controller;

use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(ProductRepository $productRepo): Response
    {
        $newProducts = $productRepo->findBy(['isNew' => true], [], 10);
        $saleProducts = $productRepo->findBy(['isSale' => true], [], 10);
        $topProducts = $productRepo->findBy([], ['salesCount' => 'DESC'], 10);

        return $this->render('home/index.html.twig', [
            'newProducts' => $newProducts,
            'saleProducts' => $saleProducts,
            'topProducts' => $topProducts,
        ]);
    }
}
