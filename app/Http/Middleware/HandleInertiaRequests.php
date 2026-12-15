<?php

namespace App\Http\Middleware;

use App\Models\Customer\Customer;
use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();

        // ------------------------
        // Shared data
        // ------------------------
        return [
            ...parent::share($request),

            'app' => [
                'name' => config('app.name'),
                'url'  => config('app.url'),
                'appName' => config('app.name'),
            ],

            'quote' => function () {
                [$message, $author] = str(Inspiring::quotes()->random())->explode('-');
                return [
                    'message' => trim($message),
                    'author'  => trim($author),
                ];
            },

            'auth' => [
                'user' => $user ? [
                    'id'             => $user->id,
                    'name'           => $user->name,
                    'email'          => $user->email,
                    'phone'          => $user->phone,
                    'secondary_role' => $user->secondary_role,
                    'user_type'      => $user->user_type,
                    // Set when the user sent an abusive vehicle inquiry; hides the inquiry form.
                    'inquiry_blocked' => $user->inquiry_blocked_at !== null,
                ] : null,
                'active_role' => session('active_role', $user?->user_type),
                'switchable_roles' => $user ? $user->getPortalRoles() : [],
                'customer_id' => function () use ($user) {
                    $activeRole = session('active_role', $user?->user_type);
                    if ($user && $activeRole === 'customer') {
                        $customerId = session('customer_id');
                        if (! $customerId) {
                            $customer = Customer::where('user_id', $user->id)->first();
                            if ($customer) {
                                session(['customer_id' => $customer->id]);
                                return $customer->id;
                            }
                        }
                        return $customerId;
                    }
                    return null;
                },
                'roles'       => fn () => $user ? $user->getRoleNames() : [],
                'permissions' => fn () => $user ? $user->getAllPermissions()->pluck('name') : [],
                
                // Lazy loaded Wishlist and Cart counts
                'counts' => [
                    'wishlist' => fn () => (new WishlistService($request))->getWishlistCount($request),
                    'cart'     => fn () => app(CartService::class)->getCart($request)->items->count(),
                ],
                'wishlistVariantIds' => fn () => (new WishlistService($request))->getWishlistVariantIds($request),
                'cartItems' => fn () => app(CartService::class)->getCart($request)->items->map(fn($item) => [
                    'product_variant_id' => $item->product_variant_id,
                    'quantity'           => $item->quantity,
                ]),
            ],

            'appName' => config('app.name'),

            // Marketplace verticals: the active vertical (cookie-persisted, defaults
            // to ecommerce) plus the public list of verticals for the switcher/picker.
            // Lazy so a controller can change the active vertical for this
            // request (e.g. home resets it to "All Products").
            'marketplace' => fn () => [
                // Unknown values (e.g. an old encrypted cookie) fall back to the default.
                'active'    => array_key_exists((string) $request->cookie('marketplace_vertical'), config('marketplace.verticals', []))
                    ? $request->cookie('marketplace_vertical')
                    : config('marketplace.default'),
                'verticals' => collect(config('marketplace.verticals', []))
                    ->map(fn ($v) => [
                        'key'     => $v['key'],
                        'label'   => $v['label'],
                        'tagline' => $v['tagline'] ?? '',
                        'type'    => $v['type'],
                        'icon'    => $v['icon'] ?? 'ShoppingBag',
                    ])
                    ->values(),
            ],

            // 🔑 Full cart shared globally - but only evaluated if used
            'cart' => fn () => app(CartService::class)
                ->getCart($request)
                ->load('items.productVariant.product'),

            'flash' => [
                'success'    => fn () => $request->session()->get('success'),
                'error'      => fn () => $request->session()->get('error'),
                'info'       => fn () => $request->session()->get('info'),
                'step'       => fn () => $request->session()->get('step'),
                'product_id' => fn () => $request->session()->get('product_id'),
            ],

            'ziggy' => fn () => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],

            'googleMapsApiKey' => config('services.google.maps_api_key', ''),

            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',

            // Unread notification count — lazily evaluated per request for authenticated users
            'unread_notifications_count' => fn () => $user ? $user->unreadNotifications()->count() : 0,
        ];
    }
}