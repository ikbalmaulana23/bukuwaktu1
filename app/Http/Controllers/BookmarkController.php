<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Post;
use App\Models\Audiobook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'type' => 'required|in:post,audiobook',
            'id' => 'required|integer',
        ]);

        $model = $request->type === 'post'
            ? Post::class
            : Audiobook::class;

        $content = $model::findOrFail($request->id);

        $bookmark = Bookmark::where('user_id', Auth::id())
            ->where('bookmarkable_type', $model)
            ->where('bookmarkable_id', $content->id)
            ->first();

        if ($bookmark) {
            $bookmark->delete();

            return back()->with('pesan_saved', 'removed');
        }

        Bookmark::create([
            'user_id' => Auth::id(),
            'bookmarkable_type' => $model,
            'bookmarkable_id' => $content->id,
        ]);

        return back()->with('pesan_saved', 'added');
    }
}
