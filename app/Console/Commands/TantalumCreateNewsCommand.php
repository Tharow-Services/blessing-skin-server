<?php

namespace App\Console\Commands;

use App\Enums\NewsType;
use App\Models\News;
use App\Models\User;
use Illuminate\Console\Command;

class TantalumCreateNewsCommand extends Command
{
    protected $signature = 'tantalum:create-news {title} {content?} {url?} {imageUrl?} {--type=general : [general, admin, minecraft, servers]} {uid=1}' ;

    protected $description = 'Create a new News Article';

    public function handle(): int
    {
        $article = new News();
        $article->title = $this->argument('title');
        if (!blank($this->argument('content'))) {
            $article->content = $this->argument('content');
        } else {
            $article->content = $this->ask('What is the article content?');
        }
        if (!blank($this->argument('url'))) {
            $article->url = $this->argument('url');
        } else {
            $article->url = url('/news/' . $article->id);
        }
        if (!blank($this->argument('imageUrl'))) {
            $article->imageUrl = $this->argument('imageUrl');
        }
        $type = NewsType::tryFrom((string) $this->option('type'));

        if (! $type) {
            $this->error("Invalid format. Allowed values: {general, admin, minecraft, servers}");
            return self::FAILURE;
        }
        $article->type = $type;

        // Double checks that the user is real.
        $user = User::findOrFail($this->argument('uid'));
        $article->user_id = $user->uid;

        $article->save();

        $this->info("News Article created Views at {$article->url}");

        return self::SUCCESS;
    }
}
