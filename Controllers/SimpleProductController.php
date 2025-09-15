<?php

declare(strict_types=1);
/**
 * 模块B - 简化商品控制器
 * 程序员B负责
 */

namespace App\Modules\ModuleB\Controllers;

class SimpleProductController
{
    /**
     * 获取商品列表
     */
    public function index()
    {
        return [
            'success' => true,
            'message' => '获取商品列表成功',
            'data' => [
                'products' => [
                    ['id' => 1, 'name' => 'iPhone 15', 'price' => 5999, 'stock' => 100],
                    ['id' => 2, 'name' => 'MacBook Pro', 'price' => 12999, 'stock' => 50],
                    ['id' => 3, 'name' => 'AirPods Pro', 'price' => 1999, 'stock' => 200],
                ],
                'pagination' => [
                    'page' => 1,
                    'limit' => 10,
                    'total' => 3,
                    'pages' => 1
                ]
            ],
            'module' => 'module-b',
            'timestamp' => time()
        ];
    }

    /**
     * 创建商品
     */
    public function create()
    {
        return [
            'success' => true,
            'message' => '创建商品成功',
            'data' => [
                'id' => rand(1000, 9999),
                'name' => '新商品',
                'price' => 999,
                'stock' => 100,
                'created_at' => date('Y-m-d H:i:s')
            ],
            'module' => 'module-b',
            'timestamp' => time()
        ];
    }

    /**
     * 获取商品详情
     */
    public function show($id)
    {
        return [
            'success' => true,
            'message' => '获取商品详情成功',
            'data' => [
                'id' => $id,
                'name' => '商品' . $id,
                'price' => 999,
                'stock' => 100,
                'category' => '电子产品',
                'brand' => 'Apple',
                'status' => 'active',
                'created_at' => '2024-01-01 10:00:00'
            ],
            'module' => 'module-b',
            'timestamp' => time()
        ];
    }

    /**
     * 搜索商品
     */
    public function search()
    {
        return [
            'success' => true,
            'message' => '搜索商品成功',
            'data' => [
                'products' => [
                    ['id' => 1, 'name' => 'iPhone 15', 'price' => 5999, 'stock' => 100],
                ],
                'keyword' => 'iPhone',
                'pagination' => [
                    'page' => 1,
                    'limit' => 10,
                    'total' => 1,
                    'pages' => 1
                ]
            ],
            'module' => 'module-b',
            'timestamp' => time()
        ];
    }

    /**
     * 更新库存
     */
    public function updateStock($id)
    {
        return [
            'success' => true,
            'message' => '更新库存成功',
            'data' => [
                'id' => $id,
                'stock' => 150,
                'updated_at' => date('Y-m-d H:i:s')
            ],
            'module' => 'module-b',
            'timestamp' => time()
        ];
    }
}
