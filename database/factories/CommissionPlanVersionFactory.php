<?php

namespace Database\Factories;

use App\Models\CommissionPlan;
use App\Models\CommissionPlanVersion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommissionPlanVersion>
 */
class CommissionPlanVersionFactory extends Factory
{
    protected $model = CommissionPlanVersion::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'commission_plan_id' => CommissionPlan::factory(),
            'version_number' => 1,
            'effective_from' => now()->subMonth()->toDateString(),
            'is_locked' => false,
        ];
    }

    public function locked(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_locked' => true,
        ]);
    }
}
