<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Traits\SharedDataTrait;
use App\Models\News;
use App\Models\Comment;
use App\Models\NewsLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NewsController extends Controller
{
    use SharedDataTrait;

    /**
     * Display news listing page
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $sharedData = $this->getSharedData();
        $search = $request->get('search', '');
        $page = $request->get('page', 1);

        $query = News::where('is_published', true);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%')
                  ->orWhere('author', 'like', '%' . $search . '%');
            });
        }

        $news = $query->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.news-grid', compact('news', 'search'))->render(),
                'total' => $news->total(),
                'currentPage' => $news->currentPage(),
                'lastPage' => $news->lastPage(),
            ]);
        }

        return view('news', array_merge(compact('news', 'search'), $sharedData));
    }

    /**
     * Display single news article
     * 
     * @param string $slug
     * @return \Illuminate\View\View
     */
    public function show($slug)
    {
        // Get news by slug
        $news = News::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Increment views
        $news->incrementViews();

        // Get related news (same category or recent news, excluding current)
        $relatedNews = News::where('is_published', true)
            ->where('id', '!=', $news->id)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        // Get approved comments
        $comments = $news->comments;

        // Get likes count
        $likesCount = $news->likes_count;

        // Check if current user has liked
        $isLiked = false;
        if (auth()->check()) {
            $isLiked = $news->isLikedByUser(auth()->id());
        }

        $sharedData = $this->getSharedData();

        return view('news-detail', array_merge(
            compact('news', 'relatedNews', 'comments', 'likesCount', 'isLiked'),
            $sharedData
        ));
    }

    /**
     * Store a new comment
     * 
     * @param Request $request
     * @param string $slug
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeComment(Request $request, $slug)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => __('Please login to comment'),
                'requires_login' => true
            ], 401);
        }

        $news = News::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Sanitize comment input
        $sanitizedComment = $this->sanitizeComment($request->comment ?? '');
        
        $validator = Validator::make([
            'comment' => $sanitizedComment
        ], [
            'comment' => 'required|string|min:10|max:100',
        ], [
            'comment.required' => __('Comment is required.'),
            'comment.min' => __('Comment must be at least 10 characters.'),
            'comment.max' => __('Comment must not exceed 100 characters.'),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = auth()->user();

        $comment = Comment::create([
            'news_id' => $news->id,
            'name' => $user->name,
            'email' => $user->email,
            'comment' => $sanitizedComment,
            'is_approved' => true, // Auto approve for now
        ]);

        return response()->json([
            'success' => true,
            'message' => __('Comment submitted successfully!'),
            'comment' => [
                'id' => $comment->id,
                'name' => $comment->name,
                'comment' => $comment->comment,
                'created_at' => $comment->created_at->translatedFormat('d M Y, H:i'),
            ]
        ]);
    }

    /**
     * Toggle like for news
     * 
     * @param Request $request
     * @param string $slug
     * @return \Illuminate\Http\JsonResponse
     */
    public function toggleLike(Request $request, $slug)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => __('Please login to like this news'),
                'requires_login' => true
            ], 401);
        }

        $news = News::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $userId = auth()->id();

        $like = NewsLike::where('news_id', $news->id)
            ->where('user_id', $userId)
            ->first();

        if ($like) {
            // Unlike
            $like->delete();
            $liked = false;
        } else {
            // Like
            NewsLike::create([
                'news_id' => $news->id,
                'user_id' => $userId,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
            $liked = true;
        }

        $likesCount = $news->fresh()->likes_count;

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $likesCount,
            'message' => $liked ? __('News liked!') : __('News unliked!'),
        ]);
    }

    /**
     * Sanitize comment input
     * Menghapus tag HTML, whitespace berlebihan, dan karakter berbahaya
     *
     * @param string|null $value
     * @return string
     */
    protected function sanitizeComment(?string $value): string
    {
        if (empty($value)) {
            return '';
        }

        // Hapus tag HTML
        $value = strip_tags($value);
        
        // Hapus karakter kontrol dan karakter berbahaya
        $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value);
        
        // Trim whitespace
        $value = trim($value);
        
        // Hapus whitespace berlebihan (lebih dari 1 spasi berturut-turut)
        $value = preg_replace('/\s+/', ' ', $value);
        
        return $value;
    }
}
