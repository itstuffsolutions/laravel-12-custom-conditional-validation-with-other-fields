<?php

namespace App\Rules;

use Closure;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\DataAwareRule;

class DateRangeRule implements DataAwareRule,ValidationRule
{
    protected $data = [];
    protected $maxDays;
    protected $minDays;

    public function __construct(int $minDays = 10,int $maxDays = 30)
    {
        $this->maxDays = $maxDays;
        $this->minDays = $minDays;
    }

    public function setData(array $data): static
    {
        $this->data = $data;
        return $this;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $startDate = $this->data['start_date'] ?? null;
           
        if (!$startDate) {
            $fail("The start date field is required for {$attribute} validation.");
            
            return;
        }

        try {
            $start = Carbon::parse($startDate);
            $end = Carbon::parse($value);
            

            // End date must be after start date
            if ($end->lessThan($start)) {
                $fail("The {$attribute} must be after the start date.");
                return;
            }
 
            // Check min range
            if ($start->diffInDays($end) < $this->minDays) {
                $fail("The date range must be at least {$this->minDays} days after the start date.");
                return;
            }

            // Check maximum range
            if ($start->diffInDays($end) > $this->maxDays) {
                $fail("The date range cannot exceed {$this->maxDays} days.");
                return;
            }
            
        } catch (\Exception $e) {
            $fail("The {$attribute} must be a valid date.");
        }
    }
}
