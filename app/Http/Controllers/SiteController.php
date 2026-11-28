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

        return back()->with('success', 'Thanks! Veilstrip will follow up within one business day.');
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
            'asbestos-removal' => [
                'title' => 'Asbestos Removal',
                'summary' => 'ACM removal under negative air with waste bag-out documented.',
                'body' => 'Veilstrip builds containment, removes ACM, and keeps photo and waste notes on the job for owners and GCs.',
                'image' => 'https://images.unsplash.com/photo-1581092918056-0c4c3fae4e1f?auto=format&fit=crop&w=1600&q=80',
            ],
            'lead-paint-abatement' => [
                'title' => 'Lead Paint Abatement',
                'summary' => 'Lead-safe work practices for windows, trim, and painted components.',
                'body' => 'Lead jobs include containment, HEPA cleanup, and clearance coordination windows.',
                'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80',
            ],
            'encapsulation' => [
                'title' => 'Encapsulation',
                'summary' => 'Approved encapsulant systems where removal is not required.',
                'body' => 'Encapsulation scopes log product lots and surface prep photos.',
                'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80',
            ],
            'floor-tile-mastic' => [
                'title' => 'Floor Tile / Mastic',
                'summary' => 'VAT and mastic removal with staged bag-out.',
                'body' => 'Floor work includes moisture and substrate notes before handoff to flooring trades.',
                'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80',
            ],
            'pipe-insulation-strip' => [
                'title' => 'Pipe Insulation Strip',
                'summary' => 'TSI removal on boilers, risers, and mechanical rooms.',
                'body' => 'Pipe strip jobs sequence isolation, glove-bag or full containment, and waste tickets.',
                'image' => 'https://images.unsplash.com/photo-1581092795360-fd1ca04f0952?auto=format&fit=crop&w=1600&q=80',
            ],
            'clearance-support' => [
                'title' => 'Clearance Support',
                'summary' => 'Coordination for third-party air clearance and reopen.',
                'body' => 'We schedule reopen around independent clearance so renovations resume cleanly.',
                'image' => 'https://images.unsplash.com/photo-1513828583688-c5266147eacb?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
