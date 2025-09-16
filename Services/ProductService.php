<?php

declare(strict_types=1);

namespace App\Modules\ModuleB\Services;

/**
 * 模块B - 商品服务
 * 程序员B负责
 */
class ProductService
{
    protected array $mockData = [];

    public function __construct()
    {
        $this->loadMockData();
    }

    /**
     * 加载模拟数据
     */
    protected function loadMockData()
    {
        $config = require __DIR__ . '/../config/config.php';
        $dataFile = $config['mock']['data_file'];
        
        if (file_exists($dataFile)) {
            $this->mockData = json_decode(file_get_contents($dataFile), true) ?? [];
        }
    }

    /**
     * 获取商品列表
     */
    public function getProducts(int $page = 1, int $limit = 10, string $category = ''): array
    {
        $products = $this->mockData['products'] ?? [];
        
        // 分类过滤
        if ($category) {
            $products = array_filter($products, fn($product) => $product['category'] === $category);
        }
        
        // 分页
        $total = count($products);
        $offset = ($page - 1) * $limit;
        $products = array_slice($products, $offset, $limit);
        
        return [
            'products' => $products,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => ceil($total / $limit)
            ]
        ];
    }

    /**
     * 根据ID获取商品
     */
    public function getProductById(int $id): ?array
    {
        $products = $this->mockData['products'] ?? [];
        
        foreach ($products as $product) {
            if ($product['id'] == $id) {
                return $product;
            }
        }
        
        return null;
    }

    /**
     * 创建商品
     */
    public function createProduct(array $data): array
    {
        $newProduct = [
            'id' => rand(1000, 9999),
            'name' => $data['name'] ?? '',
            'price' => $data['price'] ?? 0,
            'stock' => $data['stock'] ?? 0,
            'category' => $data['category'] ?? 'default',
            'brand' => $data['brand'] ?? '',
            'status' => $data['status'] ?? 'active',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        return $newProduct;
    }

    /**
     * 更新商品
     */
    public function updateProduct(int $id, array $data): ?array
    {
        $product = $this->getProductById($id);
        
        if (!$product) {
            return null;
        }
        
        // 更新字段
        foreach ($data as $key => $value) {
            if (isset($product[$key])) {
                $product[$key] = $value;
            }
        }
        
        $product['updated_at'] = date('Y-m-d H:i:s');
        
        return $product;
    }

    /**
     * 删除商品
     */
    public function deleteProduct(int $id): bool
    {
        $product = $this->getProductById($id);
        return $product !== null;
    }

    /**
     * 搜索商品
     */
    public function searchProducts(string $keyword, int $page = 1, int $limit = 10): array
    {
        $products = $this->mockData['products'] ?? [];
        
        if ($keyword) {
            $products = array_filter($products, function($product) use ($keyword) {
                return stripos($product['name'], $keyword) !== false || 
                       stripos($product['brand'], $keyword) !== false;
            });
        }
        
        $total = count($products);
        $offset = ($page - 1) * $limit;
        $products = array_slice($products, $offset, $limit);
        
        return [
            'products' => $products,
            'keyword' => $keyword,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => ceil($total / $limit)
            ]
        ];
    }

    /**
     * 更新库存
     */
    public function updateStock(int $id, int $quantity): ?array
    {
        $product = $this->getProductById($id);
        
        if (!$product) {
            return null;
        }
        
        $product['stock'] = $quantity;
        $product['updated_at'] = date('Y-m-d H:i:s');
        
        return $product;
    }

    /**
     * 检查库存
     */
    public function checkStock(int $id, int $quantity): bool
    {
        $product = $this->getProductById($id);
        
        if (!$product) {
            return false;
        }
        
        return $product['stock'] >= $quantity;
    }

    /**
     * 获取商品分类
     */
    public function getCategories(): array
    {
        $products = $this->mockData['products'] ?? [];
        $categories = [];
        
        foreach ($products as $product) {
            if (!in_array($product['category'], $categories)) {
                $categories[] = $product['category'];
            }
        }
        
        return $categories;
    }

    /**
     * 获取商品品牌
     */
    public function getBrands(): array
    {
        $products = $this->mockData['products'] ?? [];
        $brands = [];
        
        foreach ($products as $product) {
            if (!in_array($product['brand'], $brands)) {
                $brands[] = $product['brand'];
            }
        }
        
        return $brands;
    }
}
