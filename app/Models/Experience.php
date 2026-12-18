<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'company_name',
    'city',
    'state',
    'worked_from_month',
    'worked_from_year',
    'worked_to_month',
    'worked_to_year',
    'is_present',
    'designation',
    'roles_and_responsibilities',
    'ctc',
    'is_active',
    'show_description_on_resume',
])]
class Experience extends Model
{
    private const MONTH_ORDER = [
        'January' => 1,
        'February' => 2,
        'March' => 3,
        'April' => 4,
        'May' => 5,
        'June' => 6,
        'July' => 7,
        'August' => 8,
        'September' => 9,
        'October' => 10,
        'November' => 11,
        'December' => 12,
    ];

    protected function casts(): array
    {
        return [
            'is_present' => 'boolean',
            'is_active' => 'boolean',
            'show_description_on_resume' => 'boolean',
        ];
    }

    /**
     * Sort experience records chronologically (newest start date first).
     *
     * @param  Collection<int, self>  $experiences
     * @return Collection<int, self>
     */
    public static function sortChronologically(Collection $experiences): Collection
    {
        return $experiences
            ->sortByDesc(fn (self $experience) => sprintf(
                '%04d-%02d-%010d',
                $experience->worked_from_year,
                self::MONTH_ORDER[$experience->worked_from_month] ?? 0,
                $experience->id,
            ))
            ->values();
    }

    public function formattedPeriod(): string
    {
        $from = "{$this->worked_from_month} {$this->worked_from_year}";

        if ($this->is_present) {
            return "{$from} - Present";
        }

        $to = trim("{$this->worked_to_month} {$this->worked_to_year}");

        return $to !== '' ? "{$from} - {$to}" : $from;
    }

    public function formattedLocation(): ?string
    {
        $parts = array_filter([$this->city, $this->state]);

        return $parts !== [] ? implode(', ', $parts) : null;
    }
}
