<?php

namespace App\Http\Controllers\AiAgent;

use App\Http\Controllers\Controller;
use App\Models\AiAgentDrink;
use App\Models\AiAgentDrinkMaterial;
use App\Models\AiConversation;
use App\Models\Material;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\AgentOrder\DrinksServices;
use App\Services\DrinkAgentService;
use App\Traits\Response\genralResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tymon\JWTAuth\Facades\JWTAuth;

class AgentCtrl extends Controller
{
    use genralResponse;

    public function chat(Request $request)
    {
        try {

            /*
        |--------------------------------------------------
        | 1️⃣ Get or Create Conversation
        |--------------------------------------------------
        */
        
$user = JWTAuth::parseToken()->authenticate();
$userId = $user->id;
            if ($request->conversation_id) {

                $conversation = AiConversation::find($request->conversation_id);

                if (!$conversation) {
                    return response()->json(['error' => 'Conversation not found'], 404);
                }
            } else {

                $conversation = AiConversation::create([
                    'user_id' => auth()->id(),
                    'questions_count' => 0,
                    'status' => 'asking',
                    'ai_drink_id' => null
                ]);
            }


            /*
        |--------------------------------------------------
        | 2️⃣ Save User Message
        |--------------------------------------------------
        */

            if ($request->message) {
                $conversation->messages()->create([
                    'role' => 'user',
                    'content' => $request->message
                ]);
            }


            /*
        |--------------------------------------------------
        | 3️⃣ Prepare Messages For AI
        |--------------------------------------------------
        */

            // Add system prompt if first interaction
            if ($conversation->messages()->count() === 0) {

                $conversation->messages()->create([
                    'role' => 'system',
                    'content' => config('ai.drink_agent_prompt')
                ]);
            }

            $messages = [];

            foreach ($conversation->messages()->get() as $msg) {
                $messages[] = [
                    'role' => $msg->role,
                    'content' => $msg->content
                ];
            }

            $service = new DrinksServices();


            /*
        |--------------------------------------------------
        | 4️⃣ Asking Mode
        |--------------------------------------------------
        */

            if ($conversation->questions_count < 5) {

                $reply = DrinksServices::chat($messages);

                $conversation->messages()->create([
                    'role' => 'assistant',
                    'content' => $reply
                ]);

                $decoded = json_decode($reply, true);

                // لو لسه سؤال
                if (!$decoded || !isset($decoded['drink_name'])) {

                    $conversation->questions_count++;

                    $conversation->save();

                    return response()->json([
                        'type' => 'question',
                        'data' => null,
                        'message' => $reply,
                        'conversation_id' => $conversation->id
                    ]);
                }

                // 🔥 لو AI رجع مشروب قبل 5 أسئلة
return $this->saveDrink($decoded, $userId);
                $conversation->ai_drink_id = $result['drink']->id;
                $conversation->user_id = auth()->id();

                $conversation->status = 'finished';
            }


            /*
        |--------------------------------------------------
        | 5️⃣ Generate Mode (After 5 Questions)
        |--------------------------------------------------
        */ else {

                $result = $service->generateUniqueDrinkFromChat($messages, $userId);
                $decoded = $result['ai'];

                $conversation->messages()->create([
                    'role' => 'assistant',
                    'content' => json_encode($decoded)
                ]);

                // 🔥 حفظ drink id
                $conversation->ai_drink_id = $result['drink']->id;
                $conversation->user_id = auth()->id();
                $conversation->status = 'finished';
            }


            /*
        |--------------------------------------------------
        | 6️⃣ Save Conversation
        |--------------------------------------------------
        */

            $conversation->save();


            /*
        |--------------------------------------------------
        | 7️⃣ Final Response
        |--------------------------------------------------
        */

            return response()->json([
                'type' => 'drink',
                'data' => $decoded,
                'message' => null,
                'conversation_id' => $conversation->id,
                'drink_id' => $conversation->ai_drink_id,
                    'price' => $result['drink']->price,

            ]);
        } catch (\Exception $e) {

            return response()->json([
                'error' => 'حدث خطأ غير متوقع',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // حفظ المشروب الأساسي
    public function approveDrink(Request $request, $drinkId)
    {
        try {
            $request->validate([
                'approved' => 'required|boolean',
                'type' => 'required|in:local_screen,client',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }
        try {
            // if ($request->type === 'client' && !auth()->check()) {
            //     return response()->json(['error' => 'Unauthorized'], 401);
            // }

            $drink = AiAgentDrink::find($drinkId);

            if (!$drink) {
                return response()->json([
                    'error' => 'Drink not found'
                ], 404);
            }

            if ($request->approved) {
                $drink->is_approved = true;
                $drink->approval_notes = 'Approved by client';
                $drink->save();
                // //get open order for the user or create new one
                // $order = Order::where('customer_id', auth()->id())
                //     ->whereIn('status', ['pending', 'under_review','in_prepration','out_of_preparation'])
                //     ->first();
                // if ($order) {
                //     return response()->json([
                //         'message' => 'Drink approved and added to order',
                //         'drink_id' => $drink->id,
                //         'order_id' => $order->id,
                //         'order_status' => $order->status,
                //         'have_order' => true
                //     ], 200);
                // } else {
                //     return response()->json([
                //         'message' => 'Drink approved',
                //         'drink_id' => $drink->id,
                //         'have_order' => false
                //     ], 200);
                // }

                return response()->json([
                    'message' => 'Drink approved and added to order',
                    'drink_id' => $drink->id,
                    'drink'=>$drink
                ], 200);
            } else {
                $drink->is_approved = false;
                $drink->approval_notes = 'Rejected by client';
                $drink->save();

                return response()->json([
                    'message' => 'Drink rejected, client can request a new suggestion',
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to process drink approval',
                'message' => $e->getMessage()
            ], 500);
        }
    }



    // public function testChatGPT()
    // {
    //     try {
    //         $systemPrompt = "أنت مساعد ذكي داخل كافيه. اقترح مشروب واحد فقط مع المكونات.";

    //         $userPrompt = "أقترح مشروب مثلج مع القهوة والحليب";

    //         $response = Http::withHeaders([
    //             'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
    //             'Content-Type' => 'application/json',
    //         ])->timeout(30)
    //             ->post('https://api.openai.com/v1/chat/completions', [
    //                 'model' => 'gpt-4o-mini',
    //                 'messages' => [
    //                     ['role' => 'system', 'content' => $systemPrompt],
    //                     ['role' => 'user', 'content' => $userPrompt],
    //                 ],
    //             ]);

    //         if ($response->failed()) {
    //             return response()->json([
    //                 'error' => 'ChatGPT API error',
    //                 'details' => $response->body(),
    //             ], 500);
    //         }

    //         $content = $response->json('choices.0.message.content');

    //         return response()->json([
    //             'message' => 'نجحت التجربة!',
    //             'response' => $content
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'error' => 'حدث خطأ أثناء تجربة ChatGPT',
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }
    //   public function makeDrink(Request $request)
    // {
    //     $questions = $request->input('questions', []);

    //     if (empty($questions)) {
    //         return response()->json(['error' => 'No questions provided'], 400);
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | 1. Get available materials with units
    //     |--------------------------------------------------------------------------
    //     */

    //     $materials = Material::with('measurmentUnit')
    //         ->where('status', 1)
    //         ->get();

    //     if ($materials->isEmpty()) {
    //         return response()->json(['error' => 'No materials available'], 400);
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | 2. Build materials text
    //     |--------------------------------------------------------------------------
    //     */

    //     $materialsText = '';

    //     foreach ($materials as $material) {

    //         $unit = $material->measurmentUnit->abbreviation ?? '';

    //         $materialsText .= "- {$material->name} ({$unit}) min: {$material->min_stock_threshold}, max: {$material->max_usage_per_product}\n";
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | 3. System Prompt
    //     |--------------------------------------------------------------------------
    //     */

    //     $systemPrompt = <<<PROMPT
    // انت مساعد ذكي داخل كافيه.

    // ممنوع استخدام اي خامة غير الموجودة في القائمة التالية.
    // يجب الالتزام بالحد الأدنى والحد الأقصى لكل خامة.
    // يجب استخدام وحدة القياس الخاصة بكل خامة.

    // الخامات المتوفرة:

    // $materialsText

    // مهم:
    // - اختر خامات مناسبة للأسئلة.
    // - لا تتجاوز max_usage_per_product.
    // - لا تقل عن الحد الأدنى.
    // - اقترح مشروب واحد فقط.

    // ارجع JSON خام فقط بدون اي شرح:

    // {
    // "drink_name": "",
    // "ingredients": [
    //     { "name": "", "amount": 0, "unit": "" }
    // ],
    // "taste": "",
    // "temperature": ""
    // }
    // PROMPT;

    //     /*
    //     |--------------------------------------------------------------------------
    //     | 4. Call OpenAI
    //     |--------------------------------------------------------------------------
    //     */

    //     $response = Http::withHeaders([
    //         'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
    //         'Content-Type' => 'application/json',
    //     ])
    //     ->timeout(30)
    //     ->post('https://api.openai.com/v1/chat/completions', [
    //         'model' => 'gpt-4o-mini',
    //         'messages' => [
    //             ['role' => 'system', 'content' => $systemPrompt],
    //             ['role' => 'user', 'content' => json_encode($questions, JSON_UNESCAPED_UNICODE)],
    //         ],
    //     ]);

    //     if ($response->failed()) {
    //         return response()->json([
    //             'error' => 'ChatGPT API error',
    //             'details' => $response->body(),
    //         ], 500);
    //     }

    //     $content = $response->json('choices.0.message.content');

    //     $decoded = json_decode($content, true);

    //     if (json_last_error() !== JSON_ERROR_NONE) {
    //         return response()->json([
    //             'error' => 'Invalid JSON from ChatGPT',
    //             'raw' => $content,
    //         ], 500);
    //     }

    //     return response()->json($decoded);
    // }




    // public function makeDrink(Request $request, $type = null)
    // {
    //     if ($type && !in_array($type, ['local_screen', 'client'])) {
    //         return response()->json(['error' => 'Invalid type'], 400);
    //     }

    //     $questions = $request->questions;

    //     if (empty($questions)) {
    //         return response()->json(['error' => 'No questions provided'], 400);
    //     }



    //     DB::beginTransaction();

    //     try {

    //         $drinkService = new DrinksServices();

    //         $result = $drinkService->generateUniqueDrink($questions, $type);

    //         DB::commit();

    //         return response()->json([
    //             'drink_id' => $result['drink']->id,
    //             'price' => $result['drink']->price,
    //             'data' => $result['ai']
    //         ], 201);
    //     } catch (\Throwable $e) {

    //         DB::rollBack();

    //         return response()->json([
    //             'error' => 'Failed to save drink',
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }
}
