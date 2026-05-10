<?php

namespace App\Http\Controllers\Admin\Reportes;

use App\Http\Controllers\Controller;
use App\Models\KitchenLog;
use App\Models\Log;
use Illuminate\Http\Request;

class ReportesCtrl extends Controller
{
    //get reports
    public function getReports()
    {
        try {
            $reports = Log::with(['order', 'orderItem', 'user'])->get();
         
            return response()->json([
                'data' => $reports,
                'message' => 'تم جلب التقارير بنجاح'
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Failed to fetch reports',
                'message' => $e->getMessage()
            ], 500);
        }
    }
     public function getKitchenReports()
    {
        try {
      
                $reports=KitchenLog::with(['order', 'orderItem', 'chef'])->get();
         
            return response()->json([
                'data' => $reports,
                'message' => 'تم جلب التقارير بنجاح'
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Failed to fetch reports',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
