<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\WordbaseImporter;
use OpenApi\Annotations as OA;

/**
 * @OA\Post(
 *   path="/api/wordbase/import",
 *   summary="Import wordbase into DB",
 *   @OA\Response(
 *     response=200,
 *     description="Import result",
 *     @OA\JsonContent(
 *       @OA\Property(property="imported", type="integer"),
 *       @OA\Property(property="skipped", type="integer"),
 *       @OA\Property(property="duration_ms", type="integer")
 *     )
 *   )
 * )
 */

class WordbaseController extends Controller
{
    public function __construct(private WordbaseImporter $importer) {}

    public function __invoke()
    {
        set_time_limit(0);

        $start = microtime(true);

        try {
            $result = $this->importer->import();
        } catch (\Throwable $e) {
            return response()->json([
                'error' => __('api.import_failed'),
                'message' => $e->getMessage(),
            ], 500);
        }

        $durationMs = (int) round((microtime(true) - $start) * 1000);

        return response()->json([
            'imported' => $result['imported'],
            'skipped' => $result['skipped'],
            'duration_ms' => $durationMs,
        ]);
    }
}
