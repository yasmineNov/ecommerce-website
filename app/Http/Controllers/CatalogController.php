<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('category', ''));

        $categories = Category::active()->get();

        $bestSellers = Product::with('category')
            ->active()
            ->where('is_best_seller', true)
            ->orderBy('name')
            ->get();

        $productsQuery = Product::with('category')->active();

        if ($categorySlug !== '') {
            $productsQuery->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($search !== '') {
            $productsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        $products = $productsQuery->orderByDesc('is_best_seller')->orderBy('name')->get();
        $articles = Article::published()->limit(6)->get();
        $cart = CartController::buildCartSummary();

        $allowedOrders = session('allowed_order_numbers', []);
        $recentOrders = empty($allowedOrders)
            ? collect()
            : Order::whereIn('order_number', $allowedOrders)
                ->latest()
                ->limit(5)
                ->get(['order_number', 'total_amount', 'status', 'payment_status', 'courier_name', 'courier_service', 'created_at']);

        return view('catalog.index', [
            'categories' => $categories,
            'bestSellers' => $bestSellers,
            'products' => $products,
            'articles' => $articles,
            'cart' => $cart,
            'couriers' => array_values(config('store.couriers', [])),
            'bank' => config('store.bank', []),
            'origin' => config('store.origin', []),
            'recentOrders' => $recentOrders,
            'search' => $search,
            'activeCategory' => $categorySlug,
        ]);
    }

    public function article(Article $article): JsonResponse
    {
        abort_unless($article->is_published, 404);

        return response()->json([
            'id' => $article->id,
            'title' => $article->title,
            'excerpt' => $article->excerpt,
            'content' => $article->content,
            'image_url' => $article->image_url,
            'published_at' => $article->published_at?->translatedFormat('d F Y'),
        ]);
    }
}
