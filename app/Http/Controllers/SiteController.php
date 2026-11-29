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

        return back()->with('success', 'Thanks! Archivane will follow up within one business day.');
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
            'historic-district-walking' => [
                'title' => 'Historic District Walking Tour',
                'summary' => 'Neighborhood routes with permit timing.',
                'body' => 'Archivane logs gate windows and guide notes on the tour job.',
                'image' => 'https://images.unsplash.com/photo-1461838239441-4475121c0b7d?auto=format&fit=crop&w=1600&q=80',
            ],
            'museum-curator-morning' => [
                'title' => 'Museum Curator Morning',
                'summary' => 'Curator-led gallery sessions.',
                'body' => 'Museum mornings attach ticket holds and context sheets.',
                'image' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&w=1600&q=80',
            ],
            'architectural-heritage-day' => [
                'title' => 'Architectural Heritage Day',
                'summary' => 'Façade and interior study walks.',
                'body' => 'Architecture days document site access beside the route.',
                'image' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?auto=format&fit=crop&w=1600&q=80',
            ],
            'university-archive-visit' => [
                'title' => 'University Archive Visit',
                'summary' => 'Reading-room appointments with research briefs.',
                'body' => 'Archive visits schedule appointment slots and handle notes.',
                'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=1600&q=80',
            ],
            'culinary-heritage-evening' => [
                'title' => 'Culinary Heritage Evening',
                'summary' => 'Food history walks with tasting stops.',
                'body' => 'Culinary evenings decrement tasting kits against inventory.',
                'image' => 'https://images.unsplash.com/photo-1461838239441-4475121c0b7d?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-scholarly-itinerary' => [
                'title' => 'Private Scholarly Itinerary',
                'summary' => 'Custom research days for small groups.',
                'body' => 'Scholarly jobs attach reading lists and invoice codes.',
                'image' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
