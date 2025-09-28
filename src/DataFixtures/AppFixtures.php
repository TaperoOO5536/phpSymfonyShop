<?php

namespace App\DataFixtures;

namespace App\DataFixtures;

use App\Entity\Brand;
use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\Category;
use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        $electronics = new Category();
        $electronics->setName('Electronics')
                    ->setSlug('electronics');
        $manager->persist($electronics);

        $smartphones = new Category();
        $smartphones->setName('Smartphones')
                    ->setSlug('smartphones')
                    ->setParent($electronics)
                    ->setCategory($electronics);
        $manager->persist($smartphones);

        $apple = new Brand();
        $apple->setName('Apple')
              ->setLogo('/uploads/brands/apple.png');
        $manager->persist($apple);

        $samsung = new Brand();
        $samsung->setName('Samsung')
                ->setLogo('/uploads/brands/samsung.png');
        $manager->persist($samsung);

        $products = [];
        for ($i = 0; $i < 10; $i++) {
            $product = new Product();
            $product->setName($faker->word)
                    ->setPrice($faker->randomFloat(2, 10, 100))
                    ->setDescription($faker->paragraph)
                    ->setImage('/uploads/products/product' . $i . '.jpg')
                    ->setCategory($faker->randomElement([$electronics, $smartphones]))
                    ->setBrand($faker->randomElement([$apple, $samsung]))
                    ->setIsNew($faker->boolean)
                    ->setIsSale($faker->boolean)
                    ->setSalesCount($faker->numberBetween(0, 100));
            $manager->persist($product);
            $products[] = $product;
        }

        $users = [];
        for ($i = 0; $i < 5; $i++) {
            $user = new User();
            $user->setEmail($faker->unique()->email)
                 ->setRoles(['ROLE_USER'])
                 ->setPassword($this->passwordHasher->hashPassword($user, 'password123'))
                 ->setFirstName($faker->firstName)
                 ->setAddress($faker->address);
            $manager->persist($user);
            $users[] = $user;
        }

        $admin = new User();
        $admin->setEmail('admin@example.com')
              ->setRoles(['ROLE_ADMIN'])
              ->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'))
              ->setFirstName('Admin')
              ->setAddress('Admin Address');
        $manager->persist($admin);

        foreach ($users as $user) {
            $cart = new Cart();
            $cart->setUser($user);
            $manager->persist($cart);

            for ($i = 0; $i < $faker->numberBetween(1, 3); $i++) {
                $cartItem = new CartItem();
                $cartItem->setCart($cart)
                         ->setProduct($faker->randomElement($products))
                         ->setQuantity($faker->numberBetween(1, 5));
                $manager->persist($cartItem);
            }
        }

        foreach ($users as $user) {
            $order = new Order();
            $order->setUser($user)
                  ->setTotal($faker->randomFloat(2, 50, 500))
                  ->setStatus($faker->randomElement(['pending', 'completed', 'cancelled']))
                  ->setCreatedAt(new \DateTimeImmutable());
            $manager->persist($order);

            for ($i = 0; $i < $faker->numberBetween(1, 3); $i++) {
                $orderItem = new OrderItem();
                $product = $faker->randomElement($products);
                $orderItem->setParentOrder($order)
                          ->setProduct($product)
                          ->setQuantity($faker->numberBetween(1, 5))
                          ->setPrice($product->getPrice());
                $manager->persist($orderItem);
            }
        }

        $manager->flush();
    }
}