<?php

namespace App\Controller;

use App\Repository\BrandRepository;
use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CatalogController extends AbstractController
{
    #[Route('/catalog', name: 'catalog')]
    public function index(Request $request, ProductRepository $productRepo, CategoryRepository $categoryRepo, BrandRepository $brandRepo): Response
    {
        $categorySlug = $request->query->get('category');
        $priceMin = $request->query->getInt('price_min');
        $priceMax = $request->query->getInt('price_max');
        $brandId = $request->query->get('brand_id');

        $queryBuilder = $productRepo->createQueryBuilder('p');

        if ($categorySlug) {
            $category = $categoryRepo->findOneBy(['slug' => $categorySlug]);
            if ($category) {
                $queryBuilder->andWhere('p.category = :category')
                             ->setParameter('category', $category);
            }
        }
        
        if ($priceMin > 0) {
            $queryBuilder->andWhere('p.price >= :priceMin')
                         ->setParameter('priceMin', $priceMin);
        }

        if ($priceMax > 0) {
            $queryBuilder->andWhere('p.price <= :priceMax')
                         ->setParameter('priceMax', $priceMax);
        }

        $products = $queryBuilder->getQuery()->getResult();
        $categories = $categoryRepo->findAll();
        $brands = $brandRepo->findAll();

        return $this->render('catalog/index.html.twig', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
        ]);
    }
}