<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Example cart data (replace with actual data from database or session)
        $cartItems = [
            [
                'name' => 'Bike for Kids Girl With Front Basket',
                'variation' => 'Purple-18inch',
                'price' => 2299,
                'quantity' => 1,
                'image' => 'https://via.placeholder.com/80',
            ],
        ];

        $totalPrice = array_reduce($cartItems, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        return view('user.dashboard', [
            'cartItems' => $cartItems,
            'totalPrice' => $totalPrice,
        ]);
    }

    public function profile()
    {
        $user = Auth::user() ?? (object) [
            'id' => 1,
            'name' => 'Sample User',
            'email' => 'user@awati.com',
            'created_at' => now(),
            'updated_at' => now(),
            'email_verified_at' => now(),
        ];
        return view('user.profile', ['user' => $user]);
    }

    public function purchase()
    {
        // Example purchase data (replace with actual data from database or session)
        $allPurchases = [
            [
                'name' => 'Handwoven Mangyan Basket',
                'variation' => 'Large, Natural',
                'price' => 453,
                'original_price' => 798,
                'status' => 'COMPLETED',
                'image_url' => 'https://via.placeholder.com/90x90/D7CCC8/6D4C41?text=Product',
            ],
            [
                'name' => 'Bamboo Craft Decor',
                'variation' => 'Small, Set of 3',
                'price' => 350,
                'original_price' => 550,
                'status' => 'TO_SHIP',
                'image_url' => 'https://via.placeholder.com/90x90/EFEBE9/6D4C41?text=Product',
            ],
            [
                'name' => 'Abaca Eco Bag',
                'variation' => 'Medium, Natural',
                'price' => 550,
                'original_price' => 850,
                'status' => 'TO_RECEIVE',
                'image_url' => 'https://via.placeholder.com/90x90/D7CCC8/6D4C41?text=Product',
            ],
        ];

        // Organize purchases by status
        $completedOrders = collect($allPurchases)->filter(fn($item) => $item['status'] === 'COMPLETED');
        $toPayOrders = collect($allPurchases)->filter(fn($item) => $item['status'] === 'TO_PAY');
        $toShipOrders = collect($allPurchases)->filter(fn($item) => $item['status'] === 'TO_SHIP');
        $toReceiveOrders = collect($allPurchases)->filter(fn($item) => $item['status'] === 'TO_RECEIVE');
        $cancelledOrders = collect($allPurchases)->filter(fn($item) => $item['status'] === 'CANCELLED');
        $refundOrders = collect($allPurchases)->filter(fn($item) => $item['status'] === 'REFUND');

        return view('user.purchase', [
            'allPurchases' => collect($allPurchases),
            'completedOrders' => $completedOrders,
            'toPayOrders' => $toPayOrders,
            'toShipOrders' => $toShipOrders,
            'toReceiveOrders' => $toReceiveOrders,
            'cancelledOrders' => $cancelledOrders,
            'refundOrders' => $refundOrders,
        ]);
    }
}