<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define all permissions grouped by module
        $permissions = [
            // Dashboard
            'dashboard' => [
                'view-dashboard',
                'analytics'
            ],

            // Users Management
            'users' => [
                'view-users',
                'create-users',
                'edit-users',
                'delete-users',
                'manage-user-roles',
                'view-user-profile',
                'edit-user-profile',
                'reset-user-password',
                'activate-deactivate-users',
            ],

            // Roles & Permissions
            'roles' => [
                'view-roles',
                'create-roles',
                'edit-roles',
                'delete-roles',
                'assign-permissions-to-roles',
            ],
            'permissions' => [
                'view-permissions',
                'create-permissions',
                'edit-permissions',
                'delete-permissions',
            ],

            // Sellers Management
            'sellers' => [
                'view-sellers',
                'create-sellers',
                'edit-sellers',
                'delete-sellers',
                'approve-sellers',
                'suspend-sellers',
                'view-seller-applications',
                'approve-seller-applications',
                'delete-seller-applications',
                'reject-seller-applications',
                'view-verification-documents',
                'approve-verification-documents',
                'reject-verification-documents',
                "view-seller-accounts",
                "update-seller-accounts",

            ],

            // Products Management
            'products' => [
                'view-products',
                'create-products',
                'edit-products',
                'delete-products',
                'publish-products',
                'unpublish-products',
                'approve-products',
                'reject-products',
                'manage-product-inventory',
                'restock-product-items',
                'restock-product-history',
                'view-product-analytics',
                'import-products',
                'export-products',
            ],

            'product-statuses' => [
                'view-product-statuses',
                'create-product-statuses',
                'edit-product-statuses',
                'delete-product-statuses',
            ],

            // Categories Management
            'categories' => [
                'view-categories',
                'create-categories',
                'edit-categories',
                'delete-categories',
                'manage-category-hierarchy',
                'reorder-categories',
            ],

            // Subcategories Management
            'subcategories' => [
                'view-subcategories',
                'create-subcategories',
                'edit-subcategories',
                'delete-subcategories',
                'assign-subcategories-to-categories',
            ],
            

            // Brands Management
            'brands' => [
                'view-brands',
                'create-brands',
                'edit-brands',
                'delete-brands',
                'approve-brands',
                'feature-brands',
            ],
             'policies' => [
                'view-policies',
                'create-policies',
                'edit-policies',
                'delete-policies',
            ],
                


            // Sub-brands Management
            'subbrands' => [
                'view-subbrands',
                'create-subbrands',
                'edit-subbrands',
                'delete-subbrands',
                'assign-subbrands-to-brands',
            ],

            // Inventory Management
            'inventory' => [
                'view-inventory',
                'manage-inventory',
                'adjust-inventory',
//                'view-inventory-reports',
                'manage-stock-alerts',
                'transfer-inventory',
                'view-inventory-history',
            ],
            'discounts' => [
                'view-discounts',
                'edit-discounts',
                'create-discounts',
                'view-discounts-reports',
                'delete-discounts',
            ],

            // Warehouses Management
            'warehouses' => [
                'view-warehouses',
                'create-warehouses',
                'edit-warehouses',
                'delete-warehouses',
                'manage-warehouse-staff',
                'assign-products-to-warehouses',
                'view-warehouse-reports',
            ],

            // Branches Management
            'branches' => [
                'view-branches',
                'create-branches',
                'edit-branches',
                'delete-branches',
                'manage-branch-staff',
                'assign-inventory-to-branches',
                'view-branch-reports',
            ],

            // Units Management
            'units' => [
                'view-units',
                'create-units',
                'edit-units',
                'delete-units',
            ],

            // Variants Management
            'variants' => [
                'view-variants',
                'create-variants',
                'edit-variants',
                'delete-variants',
                'manage-variant-options',
            ],

            // Orders Management
            'orders' => [
                'view-orders',
                'create-orders',
                'edit-orders',
                'cancel-orders',
                'process-orders',
                'ship-orders',
                'deliver-orders',
                'refund-orders',
                'view-order-analytics',
            ],

            // Payments Management
            'payments' => [
                'view-payments',
                'process-payments',
                'refund-payments',
                'view-payment-reports',
                'manage-payment-methods',
            ],

            // Reports & Analytics
            'reports' => [
                'view-sales-reports',
                'view-inventory-reports',
                'view-user-reports',
                'view-seller-reports',
                'view-product-reports',
                'view-financial-reports',
                'export-reports',
            ],

            // System Settings
            'settings' => [
                'view-system-settings',
                'edit-system-settings',
                'manage-email-templates',
                'manage-notifications',
                'view-system-logs',
                'backup-system',
                'restore-system',
            ],

            // Communications
            'communications' => [
                'send-notifications',
                'send-emails',
                'send-sms',
                'manage-communication-templates',
                'view-communication-logs',
            ],

            'customers'=>[
                'view-customers',
                'create-customers',
                'edit-customers',
                'delete-customers',
                'manage-customer-hierarchy',
                'reorder-customers',
                'view-customer-analytics',
                'suspend_customers',
                'activate_customers',
            ],
            'commissions'=>[
                'view-commissions',
                'create-commissions',
                'edit-commissions',
                'delete-commissions',
                'manage-commissions',
                'reorder-commissions',
                'view-commission-reports',
                'manage-commission-reports',
            ],

            // Regions Management
            'regions' => [
                'view-regions',
                'create-regions',
                'edit-regions',
                'delete-regions',
            ],
             'promotions' => [
                'view-promotions',
                'create-promotions',
                'edit-promotions',
                'delete-promotions',
            ],
            // Today's Deals / Offers / Seasonal campaigns
            'campaigns' => [
                'manage-campaigns',
            ],
            // Cars & Motors makes and models
            'car_makes' => [
                'manage-car-makes',
            ],

            'zones' => [
                'view-zones',
                'create-zones',
                'edit-zones',
                'delete-zones',
            ],
            'delivery_charges' => [
                'view-delivery_charges',
                'create-delivery_charges',
                'edit-delivery_charges',
                'delete-delivery_charges',
            ],
            'delivery_persons' => [
                'view-delivery-persons',
            ],
            'invoices' =>[
                'view-invoices',
                'view-invoice-details',
                'download-invoices',
                'view-invoice-reports',
                'manage-invoice-settings',
            ],
            

        ];

        // Create all permissions
        foreach ($permissions as $module => $modulePermissions) {
            foreach ($modulePermissions as $permission) {
                Permission::updateOrCreate([
                    'name' => $permission,
                    'guard_name' => 'web',
                    'module' => $module,
                ]);
            }
        }

        // Create default roles
        $this->createDefaultRoles();
    }

    private function createDefaultRoles()
    {
        // Super Admin - has all permissions
        $superAdmin = Role::updateOrCreate([
            'name' => 'super-admin',
            'guard_name' => 'web'
        ]);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin - give admin all permissions as per requirements
        $admin = Role::updateOrCreate([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);
        $admin->syncPermissions(Permission::all());

        // Manager - has management permissions
        $manager = Role::updateOrCreate([
            'name' => 'manager',
            'guard_name' => 'web'
        ]);
        $managerPermissions = Permission::whereIn('name', [
            'view-dashboard',
            'view-products', 'edit-products', 'approve-products',
            'restock-product-items', 'restock-product-history',
            'view-sellers', 'approve-sellers',
            'view-orders', 'process-orders',
            'view-inventory', 'manage-inventory',
            'view-reports',
        ])->get();
        $manager->givePermissionTo($managerPermissions);

        // Staff - has basic operational permissions
        $staff = Role::updateOrCreate([
            'name' => 'staff',
            'guard_name' => 'web'
        ]);
        $staffPermissions = Permission::whereIn('name', [
            'view-dashboard',
            'view-products',
            'restock-product-items', 'restock-product-history',
            'view-orders', 'process-orders',
            'view-inventory',
        ])->get();
        $staff->givePermissionTo($staffPermissions);

        // Seller - has seller specific permissions
        $seller = Role::updateOrCreate([
            'name' => 'seller',
            'guard_name' => 'web'
        ]);
        $sellerPermissions = Permission::whereIn('name', [
            'view-dashboard',
            'view-products', 'create-products', 'edit-products',
            'manage-product-inventory',
            'restock-product-items', 'restock-product-history',
            'view-orders',
            'view-inventory',
            'view-user-profile', 'edit-user-profile',
            'view-seller-accounts', 'update-seller-accounts',
            'view-users','create-users','edit-users','delete-users'
//            'view-branches', 'create-branches', 'edit-branches',
//            'view-warehouses', 'create-warehouses', 'edit-warehouses',
//            'view-brands',
//            'view-subbrands',
//            'view-categories',
//            'view-subcategories',
//            'view-units',
//            'view-variants',
//            'view-promotions',
//            'view-discounts',
//            'view-invoices'
        ])->get();
        $seller->givePermissionTo($sellerPermissions);

        // Basic User - minimal permissions
        $user = Role::updateOrCreate([
            'name' => 'user',
            'guard_name' => 'web'
        ]);
        $userPermissions = Permission::whereIn('name', [
            'view-user-profile',
            'edit-user-profile',
        ])->get();
        $user->givePermissionTo($userPermissions);

        $customer = Role::updateOrCreate([
            'name' => 'customer',
            'guard_name' => 'web'
        ]);
        $customerPermissions = Permission::whereIn('name', ['view-user-profile','edit-user-profile'])->get();
        $customer->givePermissionTo($customerPermissions);
        $delivery = Role::updateOrCreate([
            'name' => 'delivery',
            'guard_name' => 'web'
        ]);
        $deliveryPermissions = Permission::whereIn('name', ['view-user-profile','edit-user-profile']);
        $delivery->givePermissionTo($deliveryPermissions);
        $warehousemanager = Role::updateOrCreate([
            'name' => 'warehouse_manager',
            'guard_name' => 'web'
        ]);
        $warehousemanagerPermissions = Permission::whereIn('name', ['view-user-profile','edit-user-profile','view-warehouse']);
        $warehousemanager->givePermissionTo($warehousemanagerPermissions);

        $storekeeper = Role::updateOrCreate([
            'name' => 'store_keeper',
            'guard_name' => 'web'

        ]);
        $storekeeperPermissions = Permission::whereIn('name', ['view-user-profile','edit-user-profile','view-warehouse']);
        $storekeeper->givePermissionTo($storekeeperPermissions);

        $record_keeper = Role::updateOrCreate([
            'name' => 'record_keeper',
            'guard_name' => 'web'

        ]);
        $record_keeper->givePermissionTo($storekeeperPermissions);


        $warehouse_clerk = Role::updateOrCreate([
            'name' => 'clerk',
            'guard_name' => 'web'

        ]);
        $warehouse_clerk->givePermissionTo($storekeeperPermissions);


        $loader = Role::updateOrCreate([
            'name' => 'loader',
            'guard_name' => 'web'
        ]);
        $loader->givePermissionTo($storekeeperPermissions);


        $storeManager= Role::updateOrCreate([
            'name' => 'store_manager',
            'guard_name' => 'web'
        ]);
        $storeManager->givePermissionTo($warehousemanagerPermissions);

        $assistantstoreManager= Role::updateOrCreate([
            'name' => 'assistant_store_manager',
            'guard_name' => 'web'
        ]);
        $assistantstoreManager->givePermissionTo($warehousemanagerPermissions);

    }
}
