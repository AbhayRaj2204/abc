<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

$productModel = new Product();
$categoryModel = new Category();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        switch ($action) {
            case 'featured':
                $products = $productModel->getFeatured();
                echo json_encode(['success' => true, 'data' => $products]);
                break;
                
            case 'by-category':
                $categorySlug = $_GET['category'] ?? '';
                $category = $categoryModel->getBySlug($categorySlug);
                if ($category) {
                    $products = $productModel->getByCategoryId($category['id']);
                    echo json_encode(['success' => true, 'data' => $products]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Category not found']);
                }
                break;
                
            case 'search':
                $query = $_GET['q'] ?? '';
                $categoryId = $_GET['category_id'] ?? null;
                $products = $productModel->search($query, $categoryId);
                echo json_encode(['success' => true, 'data' => $products]);
                break;
                
            case 'single':
                $id = $_GET['id'] ?? 0;
                $product = $productModel->getById($id);
                if ($product) {
                    echo json_encode(['success' => true, 'data' => $product]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Product not found']);
                }
                break;
                
            default:
                $products = $productModel->getActive();
                echo json_encode(['success' => true, 'data' => $products]);
                break;
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}
?>
