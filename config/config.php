<?php

declare(strict_types=1);
/**
 * 模块B - 商品管理模块配置
 * 程序员B负责
 */

return [
    'name' => '商品管理模块',
    'version' => '1.0.0',
    'developer' => '程序员B',
    'description' => '商品管理相关功能',
    'enabled' => true,
    
    // 模块路由前缀
    'route_prefix' => '/api/module-b',
    
    // 模块命名空间
    'namespace' => 'App\\Modules\\ModuleB',
    
    // 模拟数据配置
    'mock' => [
        'enabled' => true,
        'data_file' => __DIR__ . '/../mock/data.json',
        'fallback_to_real' => false,
    ],
    
    // 模块依赖
    'dependencies' => [
        // 可以依赖其他模块的服务
    ],
    
    // 模块中间件
    'middlewares' => [
        // 可以添加模块特定的中间件
    ],
    
    // 模块服务
    'services' => [
        'product_service' => 'App\\Modules\\ModuleB\\Services\\ProductService',
    ],
    
    // 数据库配置（如果需要）
    'database' => [
        'connection' => 'default',
        'tables' => [
            'products',
            'categories',
            'inventory_logs',
        ],
    ],
];
