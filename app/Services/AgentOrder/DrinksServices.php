<?php

namespace App\Services\AgentOrder;

use App\Models\Material;
use App\Models\AiAgentDrink;
use App\Models\AiAgentDrinkMaterial;
use Illuminate\Support\Facades\Http;

class DrinksServices
{
    public static function chat(array $messages, bool $forceGenerate = false): string
    {
        if ($forceGenerate) {

            $materialsText = self::getMaterialsPromptText();

            $messages[] = [
                'role' => 'system',
                'content' =>
                    config('ai.drink_agent_prompt')
                    . "\n\n"
                    . $materialsText
                    . "\n\nممنوع استخدام أي material_id غير المذكور أعلاه."
                    . "\nقم الآن بتوليد المشروب بصيغة JSON فقط."
            ];
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => $messages,
            'temperature' => 0.7,
        ]);

        if (!$response->successful()) {
            throw new \Exception('AI request failed: ' . $response->body());
        }

        return $response->json()['choices'][0]['message']['content'];
    }

    public function generateUniqueDrinkFromChat(array $messages, $userId): array
    {
        if (!$userId) {
            throw new \Exception('User ID is NULL ❌');
        }

        $maxAttempts = 3;
        $attempt = 0;

        do {

            $attempt++;

            $reply = self::chat($messages, true);

            $decoded = json_decode($reply, true);

            if (!$decoded || !isset($decoded['ingredients'])) {
                throw new \Exception('Invalid AI JSON response');
            }

            $duplicate = $this->isDrinkDuplicate(
                $decoded['ingredients'],
                $decoded['taste'] ?? null,
                $decoded['temperature'] ?? null
            );

            if ($duplicate && $attempt < $maxAttempts) {
                $messages[] = [
                    'role' => 'system',
                    'content' => 'المشروب مكرر. قم بتغيير المشروب بالكامل ويجب أن يكون مختلف تماماً.'
                ];
            }

        } while ($duplicate && $attempt < $maxAttempts);

        if ($duplicate) {
            throw new \Exception('Could not generate unique drink');
        }

        return $this->saveDrink($decoded, $userId);
    }

    private static function getMaterialsPromptText(): string
    {
        $materials = Material::with('measurmentUnit')
            ->where('status', 1)
            ->get();

        $text = "الخامات المتوفرة:\n\n";

        foreach ($materials as $material) {

            $unit = $material->measurmentUnit->abbreviation ?? '';

            $text .= "- {$material->id} | {$material->name} ({$unit}) ";
            $text .= "min: {$material->min_stock_threshold}, ";
            $text .= "max: {$material->max_usage_per_product}\n";
        }

        return $text;
    }

    private function saveDrink(array $decoded, $userId): array
    {
        if (!$userId) {
            throw new \Exception('User ID is NULL ❌');
        }

        $drink = AiAgentDrink::create([
            'code' => 'P' . str_pad(AiAgentDrink::max('id') + 1, 6, '0', STR_PAD_LEFT),
            'drink_name' => $decoded['drink_name'],
            'taste' => $decoded['taste'] ?? null,
            'temperature' => $decoded['temperature'] ?? null,
            'ingredients' => json_encode($decoded['ingredients']),
            'created_by' => $userId,
        ]);

        $totalCost = 0;

        foreach ($decoded['ingredients'] as $ingredient) {

            $material = Material::find($ingredient['material_id']);

            if (!$material) continue;

            $cost = $ingredient['amount'] * $material->cost_price_per_unit;
            $totalCost += $cost;

            AiAgentDrinkMaterial::create([
                'drink_id' => $drink->id,
                'material_id' => $material->id,
                'quantity' => $ingredient['amount']
            ]);
        }

        $drink->price = round($totalCost, 2);
        $drink->save();

        return [
            'drink' => $drink,
            'ai' => $decoded
        ];
    }

    private function isDrinkDuplicate(array $ingredients, $taste, $temperature): bool
    {
        $normalized = $this->normalizeIngredients($ingredients);
        $drinks = AiAgentDrink::all();

        foreach ($drinks as $drink) {

            $existing = json_decode($drink->ingredients, true);
            if (!$existing) continue;

            if (
                $this->normalizeIngredients($existing) === $normalized &&
                $drink->taste === $taste &&
                $drink->temperature === $temperature
            ) {
                return true;
            }
        }

        return false;
    }

    private function normalizeIngredients(array $ingredients): array
    {
        usort($ingredients, fn($a, $b) => $a['material_id'] <=> $b['material_id']);

        return array_map(fn($i) => [
            'material_id' => $i['material_id'],
            'amount' => round($i['amount'], 3)
        ], $ingredients);
    }
}

    // public function generateUniqueDrink($questions, $type = null)
    // {
    //     $maxAttempts = 3;
    //     $attempt = 0;

    //     do {

    //         $attempt++;

    //         $result = DrinkAgentService::suggestDrink($questions);

    //         $decoded = json_decode($result, true);

    //         if (!$decoded) {
    //             throw new \Exception('Invalid AI response');
    //         }

    //         $duplicate = $this->isDrinkDuplicate(
    //             $decoded['ingredients'],
    //             $decoded['taste'] ?? null,
    //             $decoded['temperature'] ?? null
    //         );

    //         if ($duplicate && $attempt < $maxAttempts) {
    //             $questions[] = [
    //                 'question' => 'SYSTEM',
    //                 'answer' => 'Change drink completely, must be unique'
    //             ];
    //         }
    //     } while ($duplicate && $attempt < $maxAttempts);

    //     if ($duplicate) {
    //         throw new \Exception('Could not generate unique drink');
    //     }

    //     return $this->saveDrink($decoded, $type);
    // }

  

  


