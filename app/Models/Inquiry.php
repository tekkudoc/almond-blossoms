<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Inquiry extends Model
{
    /**
     * The event types offered on the contact form, keyed by stored value.
     */
    public const EVENT_TYPES = [
        'wedding' => 'Bespoke Wedding',
        'celebration' => 'Luxury Event',
        'creche' => 'Events Creche',
        'power_hour' => 'Power Hour',
        'other' => 'Other Inquiry',
    ];

    protected $guarded = [];

    public $incrementing = false;

    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /**
     * Get the human readable label for the event type.
     */
    public function eventTypeLabel(): string
    {
        return self::EVENT_TYPES[$this->event_type] ?? (string) $this->event_type;
    }
}
