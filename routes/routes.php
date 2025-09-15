<?php

declare(strict_types=1);
/**
 * 模块B - 商品管理模块路由
 * 程序员B负责
 */

use Hyperf\HttpServer\Router\Router;

// 商品管理路由
Router::addGroup('/api/module-b', function () {
    // 模块信息
    Router::get('/', 'App\\Modules\\ModuleB\\Controllers\\ModuleController@info');
    
    // 商品列表
    Router::get('/products', 'App\\Modules\\ModuleB\\Controllers\\SimpleProductController@index');
    
    // 创建商品
    Router::post('/products', 'App\\Modules\\ModuleB\\Controllers\\SimpleProductController@create');
    
    // 商品搜索 - 必须在 /products/{id} 之前定义
    Router::get('/products/search', 'App\\Modules\\ModuleB\\Controllers\\SimpleProductController@search');
    
    // 商品详情 - 变量路由放在静态路由之后
    Router::get('/products/{id}', 'App\\Modules\\ModuleB\\Controllers\\SimpleProductController@show');
    
    // 更新库存
    Router::put('/products/{id}/stock', 'App\\Modules\\ModuleB\\Controllers\\SimpleProductController@updateStock');
    
    // 库存日志
    Router::get('/products/{id}/inventory-logs', 'App\\Modules\\ModuleB\\Controllers\\ProductController@getInventoryLogs');
    
    // 商品分类管理
    Router::get('/categories', 'App\\Modules\\ModuleB\\Controllers\\ProductController@getCategories');
    Router::post('/categories', 'App\\Modules\\ModuleB\\Controllers\\ProductController@createCategory');
});
