<?php

namespace Adrient\Pos\Http\Controllers;

use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Ecommerce\Models\Product;
use Botble\Ecommerce\Models\Customer;
use Botble\Ecommerce\Models\Order;
use Botble\Ecommerce\Models\OrderProduct;
use Botble\Ecommerce\Models\Discount;
use Botble\Ecommerce\Enums\OrderStatusEnum;
use Botble\Payment\Enums\PaymentStatusEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class PosController extends BaseController
{
    public function index()
    {
        page_title()->setTitle(trans('plugins/pos::pos.pos_system'));

        $currencies = [];
        $defaultCurrency = null;

        if (function_exists('get_all_currencies')) {
            $currencies = get_all_currencies();
        }

        if (function_exists('get_application_currency')) {
            $defaultCurrency = get_application_currency();
        }

        // Get active coupons/discounts
        $coupons = [];
        try {
            $coupons = Discount::query()
                ->where('start_date', '<=', now())
                ->where(function ($query) {
                    $query->whereNull('end_date')
                        ->orWhere('end_date', '>=', now());
                })
                ->where('quantity', '>', 0)
                ->get()
                ->map(function ($discount) {
                    return [
                        'id' => $discount->id,
                        'code' => $discount->code,
                        'title' => $discount->title,
                        'type' => $discount->type_option, // percentage or amount
                        'value' => $discount->value,
                        'min_order_price' => $discount->min_order_price,
                    ];
                });
        } catch (Exception $e) {
            // Discount table might not exist
        }

        return view('plugins/pos::index', compact('currencies', 'defaultCurrency', 'coupons'));
    }

    public function getProducts(Request $request): BaseHttpResponse
    {
        try {
            $search = $request->input('search', '');
            $perPage = $request->input('per_page', 20);

            $query = Product::query()
                ->where('status', 'published')
                ->where('is_variation', false);

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%");
                });
            }

            $products = $query->latest()->paginate($perPage);

            $items = $products->map(function ($product) {
                $price = $product->front_sale_price ?? $product->price ?? 0;
                $originalPrice = $product->price ?? 0;
                $quantity = $product->quantity ?? 0;

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku ?? '',
                    'barcode' => $product->barcode ?? '',
                    'price' => (float) $price,
                    'original_price' => (float) $originalPrice,
                    'sale_price' => (float) ($product->sale_price ?? 0),
                    'image' => $product->image ? $this->getProductImage($product->image) : null,
                    'stock_status' => $product->stock_status ? $product->stock_status->getValue() : 'in_stock',
                    'quantity' => (int) $quantity,
                    'with_storehouse_management' => $product->with_storehouse_management ?? false,
                    'is_variation' => $product->is_variation ?? false,
                    'has_variations' => $product->variations()->count() > 0,
                ];
            });

            return $this->httpResponse()
                ->setData([
                    'items' => $items,
                    'total' => $products->total(),
                    'per_page' => $products->perPage(),
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                ]);
        } catch (Exception $e) {
            return $this->httpResponse()
                ->setError()
                ->setMessage('Error loading products: ' . $e->getMessage());
        }
    }

    protected function getProductImage($image): ?string
    {
        if (!$image) {
            return null;
        }

        if (function_exists('get_image_url')) {
            return get_image_url($image, 'thumb');
        }

        return url('storage/' . $image);
    }

    public function getProduct(int $id): BaseHttpResponse
    {
        try {
            $product = Product::with(['variations.product', 'productAttributeSets.attributes'])
                ->findOrFail($id);

            $variations = [];
            if ($product->variations()->count() > 0) {
                foreach ($product->variations as $variation) {
                    $variationProduct = $variation->product;
                    if ($variationProduct) {
                        $variations[] = [
                            'id' => $variationProduct->id,
                            'name' => $variationProduct->name,
                            'sku' => $variationProduct->sku ?? '',
                            'barcode' => $variationProduct->barcode ?? '',
                            'price' => (float) ($variationProduct->front_sale_price ?? $variationProduct->price ?? 0),
                            'original_price' => (float) ($variationProduct->price ?? 0),
                            'quantity' => (int) ($variationProduct->quantity ?? 0),
                            'image' => $variationProduct->image ? $this->getProductImage($variationProduct->image) : null,
                            'attributes' => $variation->productAttributes ? $variation->productAttributes->pluck('title', 'attribute_set_id')->toArray() : [],
                        ];
                    }
                }
            }

            $attributeSets = [];
            if ($product->productAttributeSets) {
                foreach ($product->productAttributeSets as $attributeSet) {
                    $attributeSets[] = [
                        'id' => $attributeSet->id,
                        'title' => $attributeSet->title,
                        'attributes' => $attributeSet->attributes->map(function ($attr) {
                            return [
                                'id' => $attr->id,
                                'title' => $attr->title,
                                'color' => $attr->color ?? null,
                                'image' => $attr->image ?? null,
                            ];
                        }),
                    ];
                }
            }

            return $this->httpResponse()
                ->setData([
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku ?? '',
                    'barcode' => $product->barcode ?? '',
                    'price' => (float) ($product->front_sale_price ?? $product->price ?? 0),
                    'original_price' => (float) ($product->price ?? 0),
                    'sale_price' => (float) ($product->sale_price ?? 0),
                    'image' => $product->image ? $this->getProductImage($product->image) : null,
                    'quantity' => (int) ($product->quantity ?? 0),
                    'has_variations' => count($variations) > 0,
                    'variations' => $variations,
                    'attribute_sets' => $attributeSets,
                ]);
        } catch (Exception $e) {
            return $this->httpResponse()
                ->setError()
                ->setMessage('Error loading product: ' . $e->getMessage());
        }
    }

    public function getCustomers(Request $request): BaseHttpResponse
    {
        try {
            $search = $request->input('search', '');

            $query = Customer::query();

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            }

            $customers = $query->latest()->limit(20)->get();

            $items = $customers->map(function ($customer) {
                return [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email ?? '',
                    'phone' => $customer->phone ?? '',
                    'avatar' => $customer->avatar_url ?? null,
                ];
            });

            return $this->httpResponse()->setData($items);
        } catch (Exception $e) {
            return $this->httpResponse()
                ->setError()
                ->setMessage('Error loading customers: ' . $e->getMessage());
        }
    }

    public function createCustomer(Request $request): BaseHttpResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|unique:ec_customers,email',
                'phone' => 'nullable|string|max:20',
            ]);

            $customer = Customer::create([
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'password' => bcrypt(Str::random(16)),
            ]);

            return $this->httpResponse()
                ->setMessage('Customer created successfully!')
                ->setData([
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'email' => $customer->email ?? '',
                    'phone' => $customer->phone ?? '',
                ]);
        } catch (Exception $e) {
            return $this->httpResponse()
                ->setError()
                ->setMessage('Error creating customer: ' . $e->getMessage());
        }
    }

    public function checkout(Request $request): BaseHttpResponse
    {
        try {
            $validated = $request->validate([
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:ec_products,id',
                'items.*.quantity' => 'required|integer|min:1',
                'payment_method' => 'required|in:cash,card',
                'customer_id' => 'nullable|exists:ec_customers,id',
                'tax_type' => 'nullable|in:percentage,flat',
                'tax_value' => 'nullable|numeric|min:0',
                'discount_type' => 'nullable|in:percentage,flat',
                'discount_value' => 'nullable|numeric|min:0',
                'coupon_code' => 'nullable|string',
                'cash_received' => 'nullable|numeric|min:0',
                'notes' => 'nullable|string',
            ]);

            $items = $validated['items'];
            $customerId = $validated['customer_id'] ?? null;
            $taxType = $validated['tax_type'] ?? 'percentage';
            $taxValue = (float) ($validated['tax_value'] ?? 0);
            $discountType = $validated['discount_type'] ?? null;
            $discountValue = (float) ($validated['discount_value'] ?? 0);
            $couponCode = $validated['coupon_code'] ?? null;
            $cashReceived = (float) ($validated['cash_received'] ?? 0);

            DB::beginTransaction();

            $subtotal = 0;
            $orderProducts = [];

            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                if (!$product) {
                    continue;
                }

                $price = $product->front_sale_price ?? $product->price ?? 0;
                $qty = $item['quantity'];
                $total = $price * $qty;
                $subtotal += $total;

                $orderProducts[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'qty' => $qty,
                    'price' => $price,
                    'tax_amount' => 0,
                    'options' => $item['options'] ?? [],
                ];
            }

            // Calculate discount
            $discountAmount = 0;
            if ($discountValue > 0) {
                if ($discountType === 'percentage') {
                    $discountAmount = $subtotal * ($discountValue / 100);
                } else {
                    $discountAmount = $discountValue;
                }
            }

            // Apply coupon if provided
            $couponDiscount = 0;
            if ($couponCode) {
                try {
                    $coupon = Discount::where('code', $couponCode)
                        ->where('start_date', '<=', now())
                        ->where(function ($query) {
                            $query->whereNull('end_date')
                                ->orWhere('end_date', '>=', now());
                        })
                        ->where('quantity', '>', 0)
                        ->first();

                    if ($coupon && $subtotal >= ($coupon->min_order_price ?? 0)) {
                        if ($coupon->type_option === 'percentage') {
                            $couponDiscount = $subtotal * ($coupon->value / 100);
                        } else {
                            $couponDiscount = $coupon->value;
                        }
                        // Decrease coupon quantity
                        $coupon->decrement('quantity');
                    }
                } catch (Exception $e) {
                    // Coupon validation failed, continue without it
                }
            }

            $totalDiscount = $discountAmount + $couponDiscount;
            $afterDiscount = $subtotal - $totalDiscount;
            if ($afterDiscount < 0)
                $afterDiscount = 0;

            // Calculate tax
            $taxAmount = 0;
            if ($taxValue > 0) {
                if ($taxType === 'percentage') {
                    $taxAmount = $afterDiscount * ($taxValue / 100);
                } else {
                    $taxAmount = $taxValue;
                }
            }

            $total = $afterDiscount + $taxAmount;

            // Calculate change
            $change = 0;
            if ($cashReceived > 0 && $cashReceived >= $total) {
                $change = $cashReceived - $total;
            }

            // Create order
            $order = Order::create([
                'user_id' => $customerId,
                'shipping_method' => 'pos',
                'shipping_option' => 'pickup',
                'shipping_amount' => 0,
                'tax_amount' => $taxAmount,
                'sub_total' => $subtotal,
                'amount' => $total,
                'discount_amount' => $totalDiscount,
                'coupon_code' => $couponCode,
                'status' => OrderStatusEnum::COMPLETED,
                'is_finished' => true,
                'is_confirmed' => true,
                'token' => Str::uuid(),
                'payment_id' => null,
                'description' => $validated['notes'] ?? 'POS Order - Cash Payment',
                'created_at' => now(),
            ]);

            // Create order products
            foreach ($orderProducts as $orderProduct) {
                OrderProduct::create([
                    'order_id' => $order->id,
                    'product_id' => $orderProduct['product_id'],
                    'product_name' => $orderProduct['product_name'],
                    'qty' => $orderProduct['qty'],
                    'price' => $orderProduct['price'],
                    'tax_amount' => $orderProduct['tax_amount'],
                    'options' => json_encode($orderProduct['options']),
                ]);

                // Reduce stock
                $product = Product::find($orderProduct['product_id']);
                if ($product && $product->with_storehouse_management) {
                    $product->decrement('quantity', $orderProduct['qty']);
                }
            }

            DB::commit();

            $orderCode = function_exists('get_order_code') ? get_order_code($order->id) : 'POS-' . str_pad($order->id, 6, '0', STR_PAD_LEFT);

            return $this->httpResponse()
                ->setMessage('Order created successfully!')
                ->setData([
                    'order_id' => $order->id,
                    'order_code' => $orderCode,
                    'subtotal' => $subtotal,
                    'discount' => $totalDiscount,
                    'tax' => $taxAmount,
                    'total' => $total,
                    'cash_received' => $cashReceived,
                    'change' => $change,
                    'payment_method' => 'Cash',
                    'payment_status' => 'Paid',
                ]);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->httpResponse()
                ->setError()
                ->setMessage('Error creating order: ' . $e->getMessage());
        }
    }

    public function applyCoupon(Request $request): BaseHttpResponse
    {
        try {
            $code = $request->input('code');
            $subtotal = (float) $request->input('subtotal', 0);

            if (!$code) {
                return $this->httpResponse()
                    ->setError()
                    ->setMessage('Please enter a coupon code');
            }

            $coupon = Discount::where('code', $code)
                ->where('start_date', '<=', now())
                ->where(function ($query) {
                    $query->whereNull('end_date')
                        ->orWhere('end_date', '>=', now());
                })
                ->where('quantity', '>', 0)
                ->first();

            if (!$coupon) {
                return $this->httpResponse()
                    ->setError()
                    ->setMessage('Invalid or expired coupon code');
            }

            if ($subtotal < ($coupon->min_order_price ?? 0)) {
                return $this->httpResponse()
                    ->setError()
                    ->setMessage('Minimum order amount is $' . number_format($coupon->min_order_price, 2));
            }

            $discount = 0;
            if ($coupon->type_option === 'percentage') {
                $discount = $subtotal * ($coupon->value / 100);
            } else {
                $discount = $coupon->value;
            }

            return $this->httpResponse()
                ->setData([
                    'valid' => true,
                    'code' => $coupon->code,
                    'title' => $coupon->title,
                    'type' => $coupon->type_option,
                    'value' => $coupon->value,
                    'discount' => $discount,
                    'message' => 'Coupon applied successfully!',
                ]);
        } catch (Exception $e) {
            return $this->httpResponse()
                ->setError()
                ->setMessage('Error validating coupon: ' . $e->getMessage());
        }
    }

    public function scanBarcode(string $code): BaseHttpResponse
    {
        try {
            $product = Product::where('barcode', $code)
                ->orWhere('sku', $code)
                ->first();

            if (!$product) {
                return $this->httpResponse()
                    ->setError()
                    ->setMessage('Product not found');
            }

            return $this->httpResponse()
                ->setData([
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku ?? '',
                    'barcode' => $product->barcode ?? '',
                    'price' => (float) ($product->front_sale_price ?? $product->price ?? 0),
                    'original_price' => (float) ($product->price ?? 0),
                    'image' => $product->image ? $this->getProductImage($product->image) : null,
                    'quantity' => (int) ($product->quantity ?? 0),
                    'has_variations' => $product->variations()->count() > 0,
                ]);
        } catch (Exception $e) {
            return $this->httpResponse()
                ->setError()
                ->setMessage('Error scanning barcode: ' . $e->getMessage());
        }
    }
}
