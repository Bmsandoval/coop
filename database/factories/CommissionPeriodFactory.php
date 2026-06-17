<?php

namespace Database\Factories;

use App\Enums\CommissionPeriodStatus;
use App\Models\CommissionPeriod;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommissionPeriod>
 */
class CommissionPeriodFactory extends Factory
{
    protected $model = CommissionPeriod::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-2 months', '-1 month');

        return [
            'organization_id' => Organization::factory(),
            'name' => fake()->date('F Y', $start),
            'starts_on' => $start->format('Y-m-d'),
            'ends_on' => fake()->dateTimeBetween($start, '+1 month')->format('Y-m-d'),
            'status' => CommissionPeriodStatus::Draft,
        ];
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CommissionPeriodStatus::Open,
        ]);
    }
}
