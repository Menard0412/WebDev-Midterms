<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Comment;
use Illuminate\Validation\Rule;
use Mews\Purifier\Facades\Purifier;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $users = Users::withCount('blogs')
            ->when($request->q, function ($query, $q) {
                $query->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when($request->statuses, function ($query, $statuses) {
                $query->where('statuses', $statuses);
            })
            ->paginate(10)
            ->withQueryString();

        
        $blogs = Blog::with('user', 'category')
            ->when($request->w, function ($query, $w) {
                $query->where('title', 'like', "%{$w}%");
            })
            ->when($request->category_id, function ($query, $category_id) {
                $query->where('category_id', $category_id);
            })
            ->when($request->user_id, function ($query, $user_id) {
                $query->where('user_id', $user_id);
            })
            ->when($request->tag_id, function ($query, $tag_id) {
                $query->whereHas('tags', function ($query) use ($tag_id) {
                    $query->where('tags.id', $tag_id);
                });
            })
            ->latest()
            ->paginate(9, ['*'], 'blogs_page')
            ->withQueryString();


        $categories = Category::all();
        $tags = Tag::all();
        $authors = Users::withTrashed()->orderBy('name')->get();

        return view('blogs', compact('users', 'blogs', 'tags', 'categories', 'authors'));
    }

    // Save a new user
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:100|unique:users,email',
            'statuses' => 'nullable|in:active,inactive',
        ]);

        Users::create($validated);

        return redirect()->route('blog.index')
            ->with('success', 'User created successfully!');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],
            'body' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $blog = Blog::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'user_id' => $validated['user_id'],
            'body' => Purifier::clean($validated['body']),
            'category_id' => $validated['category_id'] ?? null,
        ]);

        $blog->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('blog.show', $blog->id)
            ->with('success', 'Blog created successfully!');
    }

    public function updateUser(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:100|unique:users,email,' . $id,
            'statuses' => 'nullable|in:active,inactive',
        ]);

        $users = Users::findOrFail($id);

        $users->update($validated);

        return redirect()->route('blog.index')
            ->with('success', 'User updated successfully!');
    }

    public function editUser($id)
    {
        $users = Users::findOrFail($id);

        return view('usersedits', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->whereNull('deleted_at'),
            ],
            'body' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $blogs = Blog::findOrFail($id);

        $blogs->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'user_id' => $validated['user_id'],
            'body' => Purifier::clean($validated['body']),
            'category_id' => $validated['category_id'] ?? null,
        ]);

        $blogs->tags()->sync($validated['tags'] ?? []);

        return redirect()->route('blog.show', $blogs->id)
            ->with('success', 'Blog updated successfully!');
    }

    public function blogEdit($id)
    {
        $blogs = Blog::findOrFail($id);
        $users = Users::all();
        $tags = Tag::all();
        $categories = Category::all();

        return view('blogsedit', compact('blogs', 'users', 'tags', 'categories'));
    }

    public function blogsShow($id)
    {
        $blogs = Blog::with([
            'user',
            'category',
            'tags',
            'comments.user'
        ])->findOrFail($id);

        $users = Users::whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        $blogs->setRelation(
            'comments',
            $blogs->comments->sortByDesc('created_at')->values()
        );

        return view('blogshow', compact('blogs', 'users'));
    }

    public function storeComment(Request $request, $id)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'comment' => 'required|string|max:1000',
        ]);

        $blog = Blog::findOrFail($id);

        $blog->comments()->create([
            'user_id' => $validated['user_id'],
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('blog.show', $id)
            ->with('success', 'Comment posted successfully!');
    }

    public function destroyComment($id)
    {
        $comment = Comment::findOrFail($id);

        $blogId = $comment->blog_id;

        $comment->delete();

        return redirect()->route('blog.show', $blogId)
            ->with('success', 'Comment deleted successfully!');
    }

    public function destroy($id)
    {
        Blog::findOrFail($id)->delete();

        return redirect()->route('blog.index')
            ->with('success', 'Blog moved to Trash');
    }

    public function destroyUser($id)
    {
        Users::findOrFail($id)->delete();

        return redirect()->route('blog.index')
            ->with('success', 'User moved to Trash');
    }
}
