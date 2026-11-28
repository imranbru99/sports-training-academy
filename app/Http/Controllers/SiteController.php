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

        return back()->with('success', 'Thanks! Peakforge will follow up within one business day.');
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
            'strength-conditioning' => [
                'title' => 'Strength & Conditioning',
                'summary' => 'Block periodization with weekly session logs.',
                'body' => 'Peakforge freezes block goals early so mid-season tweaks are logged as change orders.',
                'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1600&q=80',
            ],
            'skill-camp' => [
                'title' => 'Skill Camp',
                'summary' => 'Sport-specific camps with roster caps and film notes.',
                'body' => 'Camps track floor capacity so coaches are not overbooking lanes.',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80',
            ],
            'team-booking' => [
                'title' => 'Team Booking',
                'summary' => 'Private team blocks with shared programming.',
                'body' => 'Team jobs invoice against roster seats and facility hours.',
                'image' => 'https://images.unsplash.com/photo-1461896836934-ffe607ba6851?auto=format&fit=crop&w=1600&q=80',
            ],
            'speed-agility' => [
                'title' => 'Speed & Agility',
                'summary' => 'Acceleration, COD, and return-to-play progressions.',
                'body' => 'Speed blocks store timing sheets on the engagement for retests.',
                'image' => 'https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?auto=format&fit=crop&w=1600&q=80',
            ],
            'performance-testing' => [
                'title' => 'Performance Testing',
                'summary' => 'Force, jump, and sprint batteries with report packets.',
                'body' => 'Testing days reserve equipment so results are comparable week to week.',
                'image' => 'https://images.unsplash.com/photo-1552674605-db6ffd4facb5?auto=format&fit=crop&w=1600&q=80',
            ],
            'youth-foundations' => [
                'title' => 'Youth Foundations',
                'summary' => 'Movement literacy and confidence-first intro blocks.',
                'body' => 'Youth programs inventory soft gear so stations stay ready.',
                'image' => 'https://images.unsplash.com/photo-1599058945522-28d584b6f14f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
