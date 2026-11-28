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

        return back()->with('success', 'Thanks! Calmreed will confirm your suite shortly.');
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
            'swedish-massage' => [
                'title' => 'Swedish Massage',
                'summary' => 'Flowing massage with pressure notes saved.',
                'body' => 'Calmreed Swedish sessions prioritize circulation and calm with documented pressure preferences.',
                'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1600&q=80',
            ],
            'deep-tissue-massage' => [
                'title' => 'Deep Tissue Massage',
                'summary' => 'Targeted work for tension maps.',
                'body' => 'Deep tissue focuses on problem areas you name — not random intensity.',
                'image' => 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-facial' => [
                'title' => 'Custom Facial',
                'summary' => 'Skin analysis with product notes.',
                'body' => 'Facials adapt to desert dryness and sun exposure with aftercare you can actually follow.',
                'image' => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1600&q=80',
            ],
            'body-wrap' => [
                'title' => 'Body Wrap',
                'summary' => 'Hydrating wrap rituals timed for comfort.',
                'body' => 'Wraps include prep and cool-down so the room experience feels complete.',
                'image' => 'https://images.unsplash.com/photo-1570172619604-71b6a2a9c4d3?auto=format&fit=crop&w=1600&q=80',
            ],
            'couples-suite' => [
                'title' => 'Couples Suite',
                'summary' => 'Side-by-side massage in a private suite.',
                'body' => 'Couples bookings protect quiet time with synchronized therapist pacing.',
                'image' => 'https://images.unsplash.com/photo-1600334089648-b0d9d70cba26?auto=format&fit=crop&w=1600&q=80',
            ],
            'half-day-package' => [
                'title' => 'Half-Day Package',
                'summary' => 'Massage + facial sequenced with rest buffers.',
                'body' => 'Packages include transitions so you are not rushed between rooms.',
                'image' => 'https://images.unsplash.com/photo-1596178060810-72660ee8d1c0?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
