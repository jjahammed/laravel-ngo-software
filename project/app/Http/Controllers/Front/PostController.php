<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\PostViewService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // ✅ নিউজ ডিটেইলস পেজ
    public function details(Request $request, $id, $slug)
    {
        return redirect()->route('frontend.post.details', (int) $id, 301);
    }

    // ✅ প্রিন্ট ভিউ পেজ (ইপেপার স্টাইল)
    public function print($id, $slug)
    {
        $data = Post::where('id', $id)->where('slug', $slug)->firstOrFail();
        return device_view('frontend.print', compact('data'));
    }
}
