<?php

namespace App\Http\Controllers;

use App\Enums\NewsType;
use App\Http\Resources\NewsResource;
use App\Models\News;
use Illuminate\Http\Request;

/**
 *  News Controller
 *
 */
class NewsController extends Controller
{

    public function adminNews() {
        return view('admin.news.news');
    }

    public function getNews(NewsType $type)
    {
        return NewsResource::collection(News::where('type', $type)->get());
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'content' => ['required'],
            'imageUrl' => ['nullable'],
            'title' => ['required'],
            'url' => ['nullable'],
            'type' => ['nullable'],
        ]);
        $data['user_id'] = $user->uid;
        $news = News::create($data);
        // Auto provision url if none is given
        // Default of type is general news
        if ($data['url']->isNullOrEmptyString()) {
            $news->url = url('news/' . $news->id);
        }
        if ($data['type']->isNullOrEmptyString()) {
            $news->type = NewsType::General;
        }
        $news->save();

        return new NewsResource($news);
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'content' => ['required'],
            'imageUrl' => ['nullable'],
            'title' => ['required'],
            'url' => ['nullable'],
        ]);

        $news = News::findOrFail($id);
        $news->update($data);

        return new NewsResource($news);
    }

    public function remove(int $id)
    {
        $news = News::findOrFail($id);
        $news->delete();

        return response()->json();
    }
}
