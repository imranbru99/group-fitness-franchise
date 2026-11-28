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

        return back()->with('success', 'Thanks! Beatpack will follow up within one business day.');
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
            'territory-license' => [
                'title' => 'Territory License',
                'summary' => 'Exclusive maps with opening milestones and brand standards.',
                'body' => 'Beatpack stores exclusivity windows and deposit schedules on each franchise file.',
                'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80',
            ],
            'class-format-pack' => [
                'title' => 'Class Format Pack',
                'summary' => 'HIIT, strength, and cardio formats with instructor scripts.',
                'body' => 'Formats include music tempo notes and room layout diagrams.',
                'image' => 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1600&q=80',
            ],
            'instructor-academy' => [
                'title' => 'Instructor Academy',
                'summary' => 'Certification weekends and ongoing coach refreshers.',
                'body' => 'Academy seats book against trainer coverage and certificate inventory.',
                'image' => 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1600&q=80',
            ],
            'launch-marketing-kit' => [
                'title' => 'Launch Marketing Kit',
                'summary' => 'Grand-opening calendars, social assets, and local ad templates.',
                'body' => 'Launch kits lock creative versions so studios do not ship outdated logos.',
                'image' => 'https://images.unsplash.com/photo-1518310383802-640c2de311b2?auto=format&fit=crop&w=1600&q=80',
            ],
            'equipment-starter-crate' => [
                'title' => 'Equipment Starter Crate',
                'summary' => 'Dumbbells, mats, and audio basics sized to studio square footage.',
                'body' => 'Crates scan against the opening checklist before trucks leave HQ.',
                'image' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1600&q=80',
            ],
            'royalty-ops-support' => [
                'title' => 'Royalty Ops Support',
                'summary' => 'Monthly reporting, royalty invoicing, and playbook updates.',
                'body' => 'Royalty jobs track reporting periods next to location performance notes.',
                'image' => 'https://images.unsplash.com/photo-1558611848-73f7eb4001a1?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
