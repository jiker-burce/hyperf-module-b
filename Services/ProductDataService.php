<?php

declare(strict_types=1);

namespace App\Modules\ModuleB\Services;

use App\Interfaces\ProductDataInterface;

/**
 * 模块B的商品数据服务实现
 * 程序员B负责实现
 */
class ProductDataService implements ProductDataInterface
{
    private array $products = [];
    
    public function __construct()
    {
        $this->loadProducts();
    }
    
    /**
     * 加载商品数据（这里可以从数据库加载）
     */
    private function loadProducts(): void
    {
        // 模拟从数据库加载的商品数据
        $this->products = [
            [
                'id' => 1,
                'name' => 'iPhone 15 生产',
                'price' => 5999.00,
                'stock' => 100,
                'category' => '手机',
                'brand' => 'Apple',
                'status' => 'active',
                'created_at' => '2024-01-01 00:00:00',
                'updated_at' => '2024-01-01 00:00:00'
            ],
            [
                'id' => 2,
                'name' => 'MacBook Pro',
                'price' => 12999.00,
                'stock' => 50,
                'category' => '电脑',
                'brand' => 'Apple',
                'status' => 'active',
                'created_at' => '2024-01-01 00:00:00',
                'updated_at' => '2024-01-01 00:00:00'
            ],
            [
                'id' => 3,
                'name' => 'AirPods Pro',
                'price' => 1999.00,
                'stock' => 200,
                'category' => '耳机',
                'brand' => 'Apple',
                'status' => 'active',
                'created_at' => '2024-01-01 00:00:00',
                'updated_at' => '2024-01-01 00:00:00'
            ]
        ];
    }
    
    /**
     * 根据ID获取商品
     */
    public function getProduct(int $productId): ?array
    {
        foreach ($this->products as $product) {
            if ($product['id'] == $productId) {
                return $product;
            }
        }
        return null;
    }
    
    /**
     * 获取商品列表
     */
    public function getProducts(array $filters = []): array
    {
        $products = $this->products;
        
        // 应用过滤器
        if (isset($filters['category'])) {
            $products = array_filter($products, fn($product) => $product['category'] === $filters['category']);
        }
        
        if (isset($filters['status'])) {
            $products = array_filter($products, fn($product) => $product['status'] === $filters['status']);
        }
        
        return array_values($products);
    }
    
    /**
     * 搜索商品
     */
    public function searchProducts(string $keyword): array
    {
        if (empty($keyword)) {
            return $this->products;
        }
        
        return array_filter($this->products, function($product) use ($keyword) {
            return stripos($product['name'], $keyword) !== false || 
                   stripos($product['brand'], $keyword) !== false;
        });
    }
    
    /**
     * 检查商品是否存在
     */
    public function productExists(int $productId): bool
    {
        return $this->getProduct($productId) !== null;
    }
    
    /**
     * 检查库存
     */
    public function checkStock(int $productId, int $quantity): bool
    {
        $product = $this->getProduct($productId);
        return $product && ($product['stock'] >= $quantity);
    }
}
