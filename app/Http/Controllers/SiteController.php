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

        return back()->with('success', 'Thanks! Rotorvista will follow up within one business day.');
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
            'helicopter-tour-brief' => [
                'title' => 'Helicopter Tour Brief',
                'summary' => 'Dates, party size, and route style.',
                'body' => 'Rotorvista stores pad windows and the first canyon hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1556388158-158ea268813b?auto=format&fit=crop&w=1600&q=80',
            ],
            'pad-desk' => [
                'title' => 'Pad Desk',
                'summary' => 'Slots and weight notes.',
                'body' => 'Pad jobs publish call times and FBO contacts.',
                'image' => 'https://images.unsplash.com/photo-1540962351504-03099fad2af1?auto=format&fit=crop&w=1600&q=80',
            ],
            'canyon-stack' => [
                'title' => 'Canyon Stack',
                'summary' => 'Grand Canyon legs sequenced.',
                'body' => 'Canyon jobs store deposits and weather windows.',
                'image' => 'https://images.unsplash.com/photo-1488086688856-bbdf655b20c5?auto=format&fit=crop&w=1600&q=80',
            ],
            'flight-itinerary' => [
                'title' => 'Flight Itinerary',
                'summary' => 'Ground plans with transfer buffers.',
                'body' => 'Itinerary jobs attach photo windows and landing checks.',
                'image' => 'https://images.unsplash.com/photo-1436491867336-4411176ae2e2?auto=format&fit=crop&w=1600&q=80',
            ],
            'heli-kit-routing' => [
                'title' => 'Heli-Kit Routing',
                'summary' => 'Headsets, adapters, and handoffs.',
                'body' => 'Kit jobs publish pickup windows and inventory credits.',
                'image' => 'https://images.unsplash.com/photo-1529070538774-18480cc96f47?auto=format&fit=crop&w=1600&q=80',
            ],
            'flight-week-support' => [
                'title' => 'Flight-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next pilot callback.',
                'image' => 'https://images.unsplash.com/photo-1569629743817-70ad039b0d0a?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
