<?php

namespace Database\Seeders;

use App\Models\QuizOption;
use App\Models\QuizStep;
use Illuminate\Database\Seeder;

/**
 * Hero survey steps, as on escapesportugal.com (copied 2026-12-15); the final contact step is built into the form.
 * The keys name the answers in enquiries and in GHL ("Quiz: <Key>"): never change the key of a live step.
 */
class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $upTo = fn (int $n) => array_map(fn ($x) => [(string) $x, null], [...range(1, $n), '21+']);
        $steps = [
            ['time_of_year', 'What time of year do you want to travel?', 'tiles', [['Spring', '🌸'], ['Summer', '☀️'], ['Autumn', '🍂'], ['Winter', '❄️']]],
            ['travel_style', 'What is your favourite way to see a new country?', 'tiles', [
                ['By coach with other travellers', '🚌'], ['Driving yourself', '🚗'], ['With a tour guide driving', '🧭'], ["Don't know", '❓']]],
            ['group_size', 'How many people are in your group?', 'dropdown', $upTo(20)],
            ['nights', 'How many nights do you want to stay for?', 'dropdown', $upTo(20)],
            ['flights_booked', 'Have you booked your flights?', 'tiles', [['Yes', '✈️'], ['No', '🛫']]],
            ['budget', 'Do you have a budget in mind for your trip?', 'tiles', [['1k pp', '💵'], ['2k pp', '💵'], ['3k pp', '💰']]],
            ['likelihood', 'How likely are you to visit Portugal', 'tiles', [
                ["I'm 80% sure I'm going", '👍'], ["I'm 50/50", '🤔'], ['Unsure just researching', '🔎']]],
        ];

        foreach ($steps as $i => [$key, $question, $type, $options]) {
            $step = QuizStep::updateOrCreate(['key' => $key], ['question' => $question, 'type' => $type, 'sort' => $i, 'is_active' => true]);
            if ($step->options()->exists()) {
                continue;
            }
            foreach ($options as $j => [$label, $icon]) {
                QuizOption::create(['quiz_step_id' => $step->id, 'label' => (string) $label, 'icon' => $icon, 'sort' => $j]);
            }
        }
    }
}
