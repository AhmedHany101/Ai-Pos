<?php
namespace App\Services;

use App\Models\Material;
use Illuminate\Support\Facades\Http;

class DrinkAgentService {

    public static function suggestDrink(array $questions)
    {
        $materials = Material::with('measurmentUnit')
            ->where('status', 1)
            ->get();

        $materialsText = '';

        foreach ($materials as $material) {

            $unit = $material->measurmentUnit->abbreviation ?? '';

            $materialsText .= "- {$material->id} | {$material->name} ({$unit}) min: {$material->min_stock_threshold}, max: {$material->max_usage_per_product}\n";
        }


        $systemPrompt = config('ai.drink_agent_prompt')
            . "\n\nالخامات المتوفرة:\n\n"
            . $materialsText;

        return Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => json_encode($questions, JSON_UNESCAPED_UNICODE)],
            ],
        ])->json('choices.0.message.content');
    }
}
