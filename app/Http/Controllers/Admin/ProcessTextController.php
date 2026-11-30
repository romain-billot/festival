<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TextProcessingRequest;
use App\Modules\Shared\Contracts\TextProcessorInterface;
use Illuminate\Http\JsonResponse;

class ProcessTextController extends Controller
{
    public function __construct(
        protected TextProcessorInterface $textProcessor
    )
    {
    }

    public function __invoke(TextProcessingRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $result = $this->textProcessor->process(
            text: $validated['text'],
            correct: $validated['correct'] ?? false,
            translate: $validated['translate'] ?? false,
            targetLanguage: $validated['target_language'] ?? null,
        );

        $statusCode = $result->success ? 200 : ($result->errorCode ?? 500);

        return response()->json($result->toArray(), $statusCode);
    }
}
