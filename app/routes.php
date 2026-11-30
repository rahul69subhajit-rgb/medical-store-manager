<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\PageController;
use App\Controllers\DashboardController;
use App\Controllers\CategoryController;
use App\Controllers\MedicineController;
use App\Controllers\InventoryController;
use App\Controllers\SupplierController;
use App\Controllers\PurchaseController;
use App\Controllers\CustomerController;
use App\Controllers\BillingController;
use App\Controllers\SalesController;
use App\Controllers\ReportController;
use App\Controllers\UserController;
use App\Controllers\ProfileController;
use App\Controllers\SettingsController;
use App\Controllers\ActivityController;

/**
 * Route map. Middleware callables run before the controller action.
 */
return static function (Router $router): void {
    $requireAuth = static function (): void {
        Auth::requireUser();
    };
    $requireAdmin = static function (): void {
        Auth::requirePermission('users.manage');
    };
    $requireBilling = static function (): void {
        Auth::requirePermission('billing.use');
    };

    $router->get('/', [HomeController::class, 'index']);
    $router->get('/terms', [PageController::class, 'terms']);
    $router->get('/privacy', [PageController::class, 'privacy']);

    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->post('/logout', [AuthController::class, 'logout']);

    $router->get('/dashboard', [DashboardController::class, 'index'], $requireAuth);

    $router->get('/medicines', [MedicineController::class, 'index'], $requireAuth);
    $router->get('/medicines/create', [MedicineController::class, 'create'], $requireAuth);
    $router->post('/medicines', [MedicineController::class, 'store'], $requireAuth);
    $router->get('/medicines/{id}/edit', [MedicineController::class, 'edit'], $requireAuth);
    $router->post('/medicines/{id}', [MedicineController::class, 'update'], $requireAuth);
    $router->post('/medicines/{id}/delete', [MedicineController::class, 'destroy'], $requireAuth);

    $router->get('/categories', [CategoryController::class, 'index'], $requireAuth);
    $router->post('/categories', [CategoryController::class, 'store'], $requireAuth);
    $router->post('/categories/{id}', [CategoryController::class, 'update'], $requireAuth);
    $router->post('/categories/{id}/delete', [CategoryController::class, 'destroy'], $requireAuth);

    $router->get('/inventory', [InventoryController::class, 'index'], $requireAuth);
    $router->get('/inventory/adjust', [InventoryController::class, 'adjustForm'], $requireAuth);
    $router->post('/inventory/adjust', [InventoryController::class, 'adjust'], $requireAuth);

    $router->get('/suppliers', [SupplierController::class, 'index'], $requireAuth);
    $router->post('/suppliers', [SupplierController::class, 'store'], $requireAuth);
    $router->post('/suppliers/{id}', [SupplierController::class, 'update'], $requireAuth);
    $router->post('/suppliers/{id}/delete', [SupplierController::class, 'destroy'], $requireAuth);

    $router->get('/purchases', [PurchaseController::class, 'index'], $requireAuth);
    $router->get('/purchases/create', [PurchaseController::class, 'create'], $requireAuth);
    $router->post('/purchases', [PurchaseController::class, 'store'], $requireAuth);

    $router->get('/customers', [CustomerController::class, 'index'], $requireAuth);
    $router->post('/customers', [CustomerController::class, 'store'], $requireAuth);
    $router->post('/customers/{id}', [CustomerController::class, 'update'], $requireAuth);
    $router->post('/customers/{id}/delete', [CustomerController::class, 'destroy'], $requireAuth);
    $router->get('/customers/{id}/history', [CustomerController::class, 'history'], $requireAuth);

    $router->get('/billing', [BillingController::class, 'index'], $requireBilling);
    $router->post('/billing', [BillingController::class, 'store'], $requireBilling);

    $router->get('/sales', [SalesController::class, 'index'], $requireAuth);
    $router->get('/sales/{id}', [SalesController::class, 'show'], $requireAuth);
    $router->get('/sales/{id}/print', [SalesController::class, 'printInvoice'], $requireAuth);

    $router->get('/reports', [ReportController::class, 'index'], $requireAuth);
    $router->get('/reports/export', [ReportController::class, 'export'], $requireAuth);

    $router->get('/users', [UserController::class, 'index'], $requireAdmin);
    $router->post('/users', [UserController::class, 'store'], $requireAdmin);
    $router->post('/users/{id}', [UserController::class, 'update'], $requireAdmin);
    $router->post('/users/{id}/delete', [UserController::class, 'destroy'], $requireAdmin);

    $router->get('/profile', [ProfileController::class, 'index'], $requireAuth);
    $router->post('/profile/password', [ProfileController::class, 'updatePassword'], $requireAuth);
    $router->post('/profile/animations', [ProfileController::class, 'updateAnimations'], $requireAuth);

    $router->get('/settings', [SettingsController::class, 'index'], $requireAdmin);
    $router->post('/settings', [SettingsController::class, 'update'], $requireAdmin);

    $router->get('/activity', [ActivityController::class, 'index'], $requireAdmin);

    $router->setFallback('App\Controllers\ErrorController@notFound');
};
