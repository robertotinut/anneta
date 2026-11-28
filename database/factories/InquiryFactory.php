<?php

namespace Database\Factories;

use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Inquiry>
     */
    protected $model = Inquiry::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'company' => fake()->company(),
            'whatsapp' => '+6285854543488',
            'service' => fake()->randomElement([
                'Custom Software Development',
                'Inventory & Warehouse Management',
                'Purchasing Management Systems',
                'Production Management Systems',
                'Business Process Automation',
                'Web Application Development',
            ]),
            'budget' => fake()->randomElement(['1 - 3 Months', 'Immediate (< 1 Month)', 'Enterprise Architecture (3+ Months)']),
            'message' => fake()->paragraph(),
            'locale' => fake()->randomElement(['id', 'en']),
            'status' => 'new',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
            'notes' => null,
        ];
    }

    /**
     * Indicate that the inquiry has been contacted.
     */
    public function contacted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'contacted',
            'notes' => 'Contacted via WhatsApp on '.now()->toDateTimeString(),
        ]);
    }

    /**
     * Indicate that the inquiry is in discussion.
     */
    public function inDiscussion(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_discussion',
            'notes' => 'Scope definition call scheduled.',
        ]);
    }
}
