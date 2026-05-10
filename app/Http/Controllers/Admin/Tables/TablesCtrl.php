<?php

namespace App\Http\Controllers\Admin\Tables;

use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Traits\Response\genralResponse;

class TablesCtrl extends Controller
{
    use genralResponse;
    //create tables in array
    public function createTables(Request $request)
    {
        try {
            $validated = $request->validate([
                'tables_number' => 'required|integer|min:1|max:100',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        try {
            $count = $validated['tables_number'];

            DB::beginTransaction();

            $createdTables = [];

            $hiddenTables = Table::where('status', 0)
                ->orderBy('id')
                ->limit($count)
                ->get();

            foreach ($hiddenTables as $table) {
                $table->update(['status' => 1]);
                $createdTables[] = $table;
            }

            $remaining = $count - $hiddenTables->count();

            if ($remaining > 0) {

                $lastTable = Table::orderBy('id', 'desc')
                    ->first();

                $lastNumber = 0;

                if ($lastTable && preg_match('/T(\d+)/', $lastTable->name, $matches)) {
                    $lastNumber = (int) $matches[1];
                }

                for ($i = 0; $i < $remaining; $i++) {
                    $lastNumber++;

                    $createdTables[] = Table::create([
                        'name' => 'T' . $lastNumber,
                        'status' => 1,
                        'qr_code' => Table::generateQrCode(),
                    ]);
                }
            }

            DB::commit();

            return $this->sendResponse($createdTables, 'تم إنشاء / إظهار الطاولات بنجاح', 200);
        } catch (\Exception $exception) {

            DB::rollBack();

            return response()->json([
                'message' => 'فشل في إنشاء الطاولات',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    public function hideLastTables(Request $request)
    {
        try {
            $validated = $request->validate([
                'tables_number' => 'required|integer|min:1|max:100',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        try {
            $count = $validated['tables_number'];
            DB::beginTransaction();

            $tables = Table::where('status', 1)
                ->orderBy('id', 'desc')
                ->limit($count)
                ->get();

            if ($tables->isEmpty()) {
                return $this->sendResponse(null, 'لا توجد طاولات متاحة للإخفاء', 404);
            }

            $hidden_table = Table::whereIn('id', $tables->pluck('id'))->update(['status' => 0]);

            DB::commit();

            return $this->sendResponse([], 'تم إخفاء الطاولات بنجاح', 200);
        } catch (\Exception $exception) {
            DB::rollBack();

            return response()->json([
                'message' => 'فشل في العملية',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //show hide tables
    public function showHideTable(Request $request)
    {
        try {
            $validated = $request->validate([
                'tables_number' => 'required|integer|min:1|max:100',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        try {
            $count = $validated['tables_number'];

            DB::beginTransaction();

            // Get last N tables for this branch
            $tables = Table::where('status', 0)
                ->orderBy('id', 'asc')
                ->limit($count)
                ->get();

            if ($tables->isEmpty()) {
                return $this->sendResponse(null, 'لا توجد طاولات', 404);
            }

            // Toggle status
            foreach ($tables as $table) {
                $table->status = 1;
                $table->save();
            }

            DB::commit();

            return $this->sendResponse($tables, 'تم تحديث حالة الطاولات بنجاح', 200);
        } catch (\Exception $exception) {

            DB::rollBack();

            return response()->json([
                'message' => 'فشل في تحديث حالة الطاولة',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }

    //get tables list
    public function getTablesList()
    {
        try {
            $tables = Table::get();
            return $this->sendResponse($tables, 'تم جلب قائمة الطاولات بنجاح', 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'فشل في جلب قائمة الطاولات',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
    //change tables qr code via take the from and to tables ids
    public function changeTablesQrCode(Request $request)
    {
        try {
            $validated = $request->validate([
                'from_table_id' => 'required|exists:tables,id',
                'to_table_id' => 'required|exists:tables,id',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        try {

            $fromTable = Table::where('id', $validated['from_table_id'])->first();

            $toTable = Table::where('id', $validated['to_table_id'])->first();

            if (!$fromTable || !$toTable) {
                return $this->sendResponse(null, 'إحدى الطاولات غير موجودة', 404);
            }

            DB::beginTransaction();

            // Generate unique QR codes (retry max 5 times)
            for ($i = 0; $i < 5; $i++) {

                $qr1 = Table::generateQrCode();
                $qr2 = Table::generateQrCode();

                if (
                    $qr1 !== $qr2 &&
                    !Table::where('qr_code', $qr1)->exists() &&
                    !Table::where('qr_code', $qr2)->exists()
                ) {
                    break;
                }
            }

            $fromTable->update(['qr_code' => $qr1]);
            $toTable->update(['qr_code' => $qr2]);

            DB::commit();

            return $this->sendResponse([
                'from_table' => $fromTable->fresh(),
                'to_table' => $toTable->fresh(),
            ], 'تم تغيير رموز QR للطاولات بنجاح', 200);
        } catch (\Exception $exception) {

            DB::rollBack();

            return response()->json([
                'message' => 'فشل في تغيير رموز QR للطاولات',
                'error' => $exception->getMessage(),
            ], 400);
        }
    }
}
