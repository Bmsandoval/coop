<?php

namespace Database\Factories;

use App\Enums\CommissionRuleType;
use App\Models\CommissionPlanVersion;
use App\Models\CommissionRule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommissionRule>
 */
class CommissionRuleFactory extends Factory
{
    protected $model = CommissionRule::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'commission_plan_version_id' => CommissionPlanVersion::factory(),
            'type' => CommissionRuleType::FlatPercent,
            'name' => 'Base commission',
            'config' => ['rate_percent' => 5.0],
            'sort_order' => 0,
        ];
    }

    public function flatPercent(float $rate = 5.0): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => CommissionRuleType::FlatPercent,
            'config' => ['rate_percent' => $rate],
        ]);
    }

    public function tieredSimple(float $threshold = 100000, float $base = 5.0, float $accelerator = 8.0): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => CommissionRuleType::TieredSimple,
            'name' => 'Tiered commission',
            'config' => [
                'quota_threshold' => $threshold,
                'base_rate_percent' => $base,
                'accelerator_rate_percent' => $accelerator,
            ],
        ]);
    }

    public function quotaBonusPercent(float $threshold = 100000, float $bonusPercent = 2.0): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => CommissionRuleType::QuotaBonus,
            'name' => 'Quota bonus',
            'config' => [
                'quota_threshold' => $threshold,
                'bonus_type' => 'percent',
                'bonus_value' => $bonusPercent,
            ],
        ]);
    }
}
