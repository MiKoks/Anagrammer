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
    public function __construct(
        private \App\Contracts\WordFinder $finder,
        private \App\Contracts\AnagramResponseFormatter $formatter,
    ) {}

    public function __invoke(Request $request)
    {
        $validated = $request->validate([
            'word' => ['required', 'string', 'max:128'],
            'exclude' => ['sometimes', 'in:true,false,1,0'],
        ]);

        $word = $validated['word'];
        $exclude = $request->boolean('exclude', true);

        $anagrams = $this->finder->find($word, $exclude);

        return response()->json(
            $this->formatter->format($word, $anagrams)
        );
    }

}
