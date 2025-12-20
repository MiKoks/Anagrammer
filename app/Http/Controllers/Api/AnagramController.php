<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AnagramFinder;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

/**
 * @OA\Get(
 *   path="/api/anagrams",
 *   summary="Find anagrams for a word",
 *   @OA\Parameter(
 *     name="word",
 *     in="query",
 *     required=true,
 *     @OA\Schema(type="string", maxLength=128)
 *   ),
 *   @OA\Parameter(
 *     name="exclude",
 *     in="query",
 *     required=false,
 *     @OA\Schema(type="boolean", default=true)
 *   ),
 *   @OA\Response(
 *     response=200,
 *     description="Anagrams list",
 *     @OA\JsonContent(
 *       @OA\Property(property="word", type="string"),
 *       @OA\Property(property="count", type="integer"),
 *       @OA\Property(
 *         property="anagrams",
 *         type="array",
 *         @OA\Items(type="string")
 *       )
 *     )
 *   )
 * )
 */

class AnagramController extends Controller
{
    public function __construct(private AnagramFinder $finder) {}

    public function __invoke(Request $request)
    {
        if ($request->has('exclude')) {
            $value = strtolower((string) $request->query('exclude'));

            $exclude = match ($value) {
                'true' => true,
                'false' => false,
                default => null,
            };

            $request->merge([
                'exclude' => $exclude,
            ]);
        }

        $validated = $request->validate([
            'word' => ['required', 'string', 'min:1', 'max:128'],
            'exclude' => ['sometimes', 'boolean'],
        ]);

        $anagrams = $this->finder->find(
            $validated['word'],
            (bool) ($validated['exclude'] ?? true)
        );

        return response()->json([
            'word' => $validated['word'],
            'count' => count($anagrams),
            'anagrams' => $anagrams,
        ]);
    }
}
