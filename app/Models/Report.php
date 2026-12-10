<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Lorisleiva\LaravelSearchString\Concerns\SearchString;

/**
 * @property int     $id
 * @property int     $tid
 * @property int     $uploader
 * @property int     $reporter
 * @property string  $reason
 * @property int     $status
 * @property Carbon  $report_at
 * @property Texture $texture
 * @property User    $informer  The reporter.
 */
class Report extends Model
{
    use SearchString;

    public const string CREATED_AT = 'report_at';
    public const null UPDATED_AT = null;

    public const int PENDING = 0;
    public const int RESOLVED = 1;
    public const int REJECTED = 2;

    protected $fillable = [
        'uploader', 'reporter', 'reason', 'status',
    ];

    protected $casts = [
        'tid' => 'integer',
        'uploader' => 'integer',
        'reporter' => 'integer',
        'status' => 'integer',
    ];

    protected array $searchStringColumns = [
        'id', 'tid', 'uploader', 'reporter',
        'reason', 'status',
        'report_at' => ['date' => true],
    ];

    public function texture(): BelongsTo
    {
        return $this->belongsTo(Texture::class, 'tid', 'tid');
    }

    public function textureUploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader', 'uid');
    }

    public function informer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter', 'uid');
    }

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}
