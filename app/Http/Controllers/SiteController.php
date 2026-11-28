<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Kernelcrest will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'scoop-shop-retail' => [
                'title' => 'Scoop Shop Retail',
                'summary' => 'Walk-in flavors with kettle-fresh rotation.',
                'body' => 'Kernelcrest stages butter, caramel, and seasonal chile scoops with same-day pop logs.',
                'image' => 'https://images.unsplash.com/photo-1578849278619-e73505e9610f?auto=format&fit=crop&w=1600&q=80',
            ],
            'catering-tins' => [
                'title' => 'Catering Tins',
                'summary' => 'Labeled tins sized for parties and film sets.',
                'body' => 'Catering tins track flavor mixes, drop windows, and deposit notes on the order.',
                'image' => 'https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-bags' => [
                'title' => 'Wholesale Bags',
                'summary' => 'Bulk bags for cafes, bars, and retailers.',
                'body' => 'Wholesale SKUs sync inventory so shop scoops and partner shelves stay honest.',
                'image' => 'https://images.unsplash.com/photo-1505686994434-e3cc5abf1330?auto=format&fit=crop&w=1600&q=80',
            ],
            'event-cart' => [
                'title' => 'Event Cart Service',
                'summary' => 'Pop-up carts with staffed scoop service.',
                'body' => 'Event carts schedule setup, power needs, and flavor counts before doors open.',
                'image' => 'https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-gifts' => [
                'title' => 'Corporate Gift Programs',
                'summary' => 'Branded tins for client gifts and holidays.',
                'body' => 'Gift programs quote artwork, tin sizes, and ship dates before production.',
                'image' => 'https://images.unsplash.com/photo-1599493340177-e9b18747238c?auto=format&fit=crop&w=1600&q=80',
            ],
            'flavor-rd-batch' => [
                'title' => 'Flavor R&D Batch',
                'summary' => 'Small test pops for seasonal menus.',
                'body' => 'R&D batches log recipes and allergen notes before a flavor hits the board.',
                'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
