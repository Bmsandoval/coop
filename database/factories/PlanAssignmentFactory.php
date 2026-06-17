<?php

namespace Database\Factories;

use App\Models\CommissionPlanVersion;
use App\Models\EmployeeProfile;
use App\Models\PlanAssignment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlanAssignment>
 */
class PlanAssignmentFactory extends Factory
{
    protected $model = PlanAssignment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_profile_id' => EmployeeProfile::factory(),
            'commission_plan_version_id' => CommissionPlanVersion::factory(),
            'effective_from' => now()->subMonth()->toDateString(),
            'effective_to' => null,
        ];
    }
}
