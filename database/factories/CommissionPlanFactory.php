<?php

namespace Database\Factories;

use App\Models\CommissionPlan;
use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommissionPlan>
 */
class CommissionPlanFactory extends Factory
{
    protected $model = CommissionPlan::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'name' => fake()->words(3, true).' plan',
        ];
    }
}
