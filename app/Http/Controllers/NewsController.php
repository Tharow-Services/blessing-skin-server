<?php

namespace App\Http\Controllers;

use App\Enums\NewsType;
use App\Http\Resources\NewsResource;
use App\Models\News;
use Illuminate\Http\Request;
use function PHPUnit\Framework\isNull;

/**
 *  News Controller
 *
 */
class NewsController extends Controller
{


    public function index() {
        return view('news.index');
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
        if ($data['url']->isNullOrEmptyString()) {
            $news->url = url('news/' . $news->id);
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
