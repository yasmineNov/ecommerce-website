<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public const SESSION_KEY = 'xcora_cart';

    public static function buildCartSummary(): array
    {
        $rawCart = session(self::SESSION_KEY, []);
        if (! is_array($rawCart) || empty($rawCart)) {
            return [
                'items' => [],
                'quantities' => [],
                'total_count' => 0,
                'total_amount' => 0,
                'formatted_total' => 'Rp 0',
            ];
        }

        $products = Product::with('category')
            ->active()
            ->whereIn('id', array_keys($rawCart))
            ->get()
            ->keyBy('id');

        $items = [];
        $quantities = [];
        $cleaned = [];
        $totalCount = 0;
        $totalAmount = 0;

        foreach ($rawCart as $productId => $qty) {
            $productId = (int) $productId;
            $qty = (int) $qty;
            $product = $products->get($productId);

            if (! $product || $qty <= 0 || $product->stock <= 0) {
                continue;
            }

            $qty = min($qty, $product->stock);
            $subtotal = $product->price * $qty;

            $cleaned[$productId] = $qty;
            $quantities[$productId] = $qty;
            $totalCount += $qty;
            $totalAmount += $subtotal;

            $items[] = [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category?->name ?? '-',
                'emoji' => $product->emoji ?: '📦',
                'image_url' => $product->image_url,
                'price' => $product->price,
                'stock' => $product->stock,
                'quantity' => $qty,
                'subtotal' => $subtotal,
                'formatted_price' => 'Rp ' . number_format($product->price, 0, ',', '.'),
                'formatted_subtotal' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
            ];
        }

        if ($cleaned !== $rawCart) {
            session([self::SESSION_KEY => $cleaned]);
        }

        return [
            'items' => $items,
            'quantities' => $quantities,
            'total_count' => $totalCount,
            'total_amount' => $totalAmount,
            'formatted_total' => 'Rp ' . number_format($totalAmount, 0, ',', '.'),
        ];
    }

    public function index(): JsonResponse
    {
        return response()->json(self::buildCartSummary());
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'delta' => ['nullable', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:0'],
        ]);

        $product = Product::active()->findOrFail($validated['product_id']);
        $cart = session(self::SESSION_KEY, []);
        $current = (int) ($cart[$product->id] ?? 0);

        if (array_key_exists('quantity', $validated) && $validated['quantity'] !== null) {
            $newQty = (int) $validated['quantity'];
        } else {
            $newQty = $current + (int) ($validated['delta'] ?? 0);
        }

        $warning = null;
        if ($newQty > $product->stock) {
            $newQty = $product->stock;
            $warning = "Stok {$product->name} tersedia maksimal {$product->stock}.";
        }

        if ($newQty <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = $newQty;
        }

        session([self::SESSION_KEY => $cart]);

        return response()->json(array_merge(self::buildCartSummary(), [
            'product_id' => $product->id,
            'product_qty' => $newQty > 0 ? $newQty : 0,
            'warning' => $warning,
        ]));
    }

    public function clear(): JsonResponse
    {
        session()->forget(self::SESSION_KEY);

        return response()->json(self::buildCartSummary());
    }
}
