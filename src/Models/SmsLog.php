<?php

declare(strict_types=1);

namespace DMX\ShortMessageService\Models;

use Closure;
use Illuminate\Support\Carbon;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use DMX\Support\Database\Eloquent\Models\Concerns\HasSnakeCaseAttributes;

/**
 * Class SmsLog.
 *
 * @property int         $id
 * @property string      $gateway
 * @property string|null $from
 * @property string      $recipient
 * @property string      $text
 * @property string      $status
 * @property array|null  $gatewayResponse
 * @property string|null $messages
 * @property Carbon      $createdAt
 * @property Carbon|null $updatedAt
 *
 * @method static SmsLog|null         find(int $id, array $columns = ['*'])
 * @method static SmsLog              findOrFail(int $id, array $columns = ['*'])
 * @method static SmsLog              findOrNew(int $id, array $columns = ['*'])
 * @method static Collection|SmsLog[] findMany(Arrayable|array $ids, array $columns = ['*'])
 * @method static SmsLog              firstOrNew(array $attributes, array $values = [])
 * @method static SmsLog              firstOrCreate(array $attributes, array $values = [])
 * @method static SmsLog              firstOrFail(array $columns = ['*'])
 * @method static SmsLog              firstOr(array $columns = ['*'], Closure $callback = null)
 * @method static SmsLog              updateOrCreate(array $attributes, array $values = [])
 */
class SmsLog extends EloquentModel
{
    use HasSnakeCaseAttributes;

    /**
     * {@inheritdoc}
     */
    protected $table = 'sms_log';

    /**
     * {@inheritdoc}
     */
    public $timestamps = true;

    /**
     * {@inheritdoc}
     */
    protected $casts = [
        'gateway' => 'string',
        'from' => 'string',
        'recipient' => 'string',
        'text' => 'string',
        'status' => 'string',
        'gateway_response' => 'json',
        'messages' => 'string',
    ];

    /**
     * {@inheritdoc}
     */
    protected $fillable = [
        'gateway',
        'from',
        'recipient',
        'text',
        'status',
        'gateway_response',
        'messages',
    ];
}
