<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TechnicalExamService;

class TechnicalExamController extends Controller
{
    public function __construct(TechnicalExamService $technicalExamService)
    {
        $this->technicalExamService = $technicalExamService;
    }

    public function shortestWord(Request $request)
    {
        try {
            $string = $request->input('text', '');
            $result = $this->technicalExamService->shortestWord($string);
            
            return response()->json([
                'result' => $result
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Failed to count islands',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function countIslands(Request $request)
    {
        try {
            $gridInput = $request->input('grid', '');
            $result = $this->technicalExamService->countIslands($gridInput);

            return response()->json([
                'result' => $result
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Failed to count islands',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
