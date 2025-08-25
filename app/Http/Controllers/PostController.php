<?php


namespace App\Http\Controllers;


use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PostController extends Controller
{
    public function index(Request $request)
    {
        $sort_by = $request->get('sort_by', 'created_at');
        $order = $request->get('order', 'desc');
        $mine = $request->get('mine', false);

        if (!in_array($sort_by, ['created_at', 'user_id'])) {
            $sort_by = 'created_at';
        }
        if (!in_array($order, ['asc', 'desc'])) {
            $order = 'desc';
        }

        $posts = Post::with('user');

        if ($mine && auth()->check()) {
            $posts = $posts->where('user_id', auth()->id());
        }

        $posts = $posts->orderBy($sort_by, $order)
            ->paginate(6)
            ->appends([
                'sort_by' => $sort_by,
                'order' => $order,
                'mine' => $mine
            ]);

        return view('posts.index', compact('posts', 'sort_by', 'order', 'mine'));
    }




    public function create()
    {
        return view('posts.create');
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'content' => ['required', 'string'],
        ]);


        $post = Auth::user()->posts()->create($data);


        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        abort_unless(Auth::id() === $post->user_id, 403);
        return view('posts.edit', compact('post'));
    }


    public function update(Request $request, Post $post)
    {
        abort_unless(Auth::id() === $post->user_id, 403);


        $data = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'content' => ['required', 'string'],
        ]);


        $post->update($data);


        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }


    public function destroy(Post $post)
    {
        abort_unless(Auth::id() === $post->user_id, 403);
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted.');
    }
}
