<?php

namespace App\Console\Commands;

use Http;
use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Client\ConnectionException;

class TantalumUpdateContributorsCommand extends Command
{
    protected $signature = 'tantalum:update-contributors';

    protected $description = 'Update contributor data';

    /**
     * @throws ConnectionException
     */
    public function handle(Filesystem $filesystem): void
    {
        $path = base_path('config/contributors.php');
        $filesystem->delete($path);
        $atlauncher = Http::get('https://api.github.com/repos/ATLauncher/ATLauncher/contributors?per_page=100')->json();
        $blessingskin = Http::get('https://api.github.com/repos/Tharow-Services/blessing-skin-server/contributors?per_page=100')->json();
        $data = array_merge($atlauncher, $blessingskin);
        $dataOut = array();
        foreach ($data as $contributor) {
            $dataOut[$contributor['login']] = [
                'name' => $contributor['login'],
                'url' => $contributor['html_url'],
                'avatarUrl' => $contributor['avatar_url'],
                'contributions' => $contributor['contributions'],
            ];
        }
        $contd = collect($dataOut)->sortByDesc('contributions')->values()->all();
        $content = var_export($contd, true);
        $notice = "// This is auto-generated. php artisan $this->signature".PHP_EOL;
        $content = '<?php'.PHP_EOL.$notice.'return '.$content.';';
        $filesystem->put($path, $content);
        $this->info('Contributors updated successfully.');
    }
}
