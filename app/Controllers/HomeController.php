<?php
namespace App\Controllers;
use App\Models\Restaurant;
class HomeController extends Controller
{
    public function index(): void
    {   
        global $PDO;
        $restaurants = [];
        $dbError = false;
        $q = trim((string)($_GET['q'] ?? ''));
        $type = trim((string)($_GET['type'] ?? ''));
        $area = trim((string)($_GET['area'] ?? ''));
        $restaurantModel = new Restaurant($PDO);
        $restaurants = $restaurantModel->getFeaturedRestaurants($q, $type, $area);
        $this->sendPage('index', [
            'restaurants' => $restaurants,
            'restaurantModel' => $restaurantModel,
            'q' => $q,
            'area' => $area,
            'type' => $type,
            'dbError' => $dbError
        ]);
    }
}