<?php

declare(strict_types=1);
/**
 * 模块B - 模块信息控制器
 * 程序员B负责
 */

namespace App\Modules\ModuleB\Controllers;

class ModuleController
{
    /**
     * 获取模块信息
     */
    public function info()
    {
        $config = require __DIR__ . '/../config/config.php';
        
        return [
            'success' => true,
            'message' => '模块信息获取成功',
            'data' => [
                'name' => $config['name'],
                'version' => $config['version'],
                'developer' => $config['developer'],
                'description' => $config['description'],
                'enabled' => $config['enabled'],
                'route_prefix' => $config['route_prefix'],
                'namespace' => $config['namespace'],
                'mock_enabled' => $config['mock']['enabled'],
                'dependencies' => $config['dependencies'],
                'services' => array_keys($config['services']),
                'endpoints' => [
                    'GET /api/module-b/products' => '获取商品列表',
                    'POST /api/module-b/products' => '创建商品',
                    'GET /api/module-b/products/{id}' => '获取商品详情',
                    'PUT /api/module-b/products/{id}' => '更新商品',
                    'DELETE /api/module-b/products/{id}' => '删除商品',
                    'GET /api/module-b/products/search' => '搜索商品',
                    'PUT /api/module-b/products/{id}/stock' => '更新库存',
                ]
            ],
            'module' => 'module-b',
            'timestamp' => time()
        ];
    }
}
