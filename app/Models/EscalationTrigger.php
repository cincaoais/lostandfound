<?php

namespace App\Models; 

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class EscalationTrigger extends Model
{
    use HasFactory;

    protected $fillable = [
        'trigger_type',
        'trigger_value',
        'priority',
        'is_active',
        'description'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('trigger_type', $type);
    }

    public static function checkForTriggers($message, $context = [])
    {
        $triggers = static::active()->get();
        $matchedTriggers = [];

        foreach ($triggers as $trigger) {
            switch ($trigger->trigger_type) {
                case 'keyword':
                    if (stripos($message, $trigger->trigger_value) !== false) {
                        $matchedTriggers[] = $trigger;
                    }
                    break;

                case 'intent':
                    // Check if AI detected specific intents
                    if (isset($context['detected_intent']) && 
                        $context['detected_intent'] === $trigger->trigger_value) {
                        $matchedTriggers[] = $trigger;
                    }
                    break;

                case 'sentiment':
                    // Check for negative sentiment
                    if (isset($context['sentiment']) && 
                        $context['sentiment'] === $trigger->trigger_value) {
                        $matchedTriggers[] = $trigger;
                    }
                    break;
            }
        }

        return $matchedTriggers;
    }
}

