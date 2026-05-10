<?php

namespace App\Http\Controllers\User\RateingDrinks;

use App\Http\Controllers\Controller;
use App\Models\DrinkRete;
use Illuminate\Http\Request;

class RateingCtrl extends Controller
{
    //reateing drink
    public function rateDrink(Request $request)
    {
        try{
        $validatedData = $request->validate([
            'drink_id' => 'required|exists:ai_agent_drinks,id',
            'rate' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        }catch (\Exception $exception) {
            return response()->json([
                'success' => false,
                'message_en' => 'Validation failed',
                'message_ar' => 'فشل في التحقق من البيانات',
                'errors' => $exception->getMessage(),
            ], 422);
        }
        try{
        // Check if the user has already rated this drink
        $existingRating = DrinkRete::where('drink_id', $validatedData['drink_id'])
            ->where('user_id', auth()->id())
            ->first();

        if ($existingRating) {
            return response()->json([
                'success' => false,
                'message_en' => 'You have already rated this drink',
                'message_ar' => 'لقد قمت بتقييم هذا المشروب بالفعل'
            ], 400);
        }

        // Create new rating
        $rating = DrinkRete::create([
            'drink_id' => $validatedData['drink_id'],
            'user_id' => auth()->id(),
            'rate' => $validatedData['rate'],
            'comment' => $validatedData['comment'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message_en' => 'Thank you for rating the drink!',
            'message_ar' => 'شكراً لتقييمك المشروب!',
             
            'data' => $rating
        ], 200);
        }catch (\Exception $exception) {
            return response()->json([
                'success' => false,
                'message_en' => 'Failed to submit rating',
                'message_ar' => 'فشل في تقديم التقييم',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }
}
