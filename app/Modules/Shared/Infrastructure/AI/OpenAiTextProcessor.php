<?php

namespace App\Modules\Shared\Infrastructure\AI;

use App\Modules\Shared\Contracts\TextProcessorInterface;
use App\Modules\Shared\DTO\ProcessedTextDto;
use Illuminate\Support\Facades\Log;
use OpenAI\Laravel\Facades\OpenAI;

class OpenAiTextProcessor implements TextProcessorInterface
{
    public function process(
        string  $text,
        bool    $correct = false,
        bool    $translate = false,
        ?string $targetLanguage = null
    ): ProcessedTextDto
    {
        $prompt = $this->buildPrompt($text, $correct, $translate, $targetLanguage);

        try {
            $response = OpenAI::responses()->create([
                'model' => config('openai.model', 'gpt-4o-mini'),
                'input' => $prompt,
            ]);

            $processedText = trim($response->outputText);

            if ($correct && $translate) {
                return $this->parseJsonResponse($text, $processedText);
            }

            if ($translate) {
                return new ProcessedTextDto(
                    success: true,
                    originalText: $text,
                    translatedText: $processedText,
                );
            }

            return new ProcessedTextDto(
                success: true,
                originalText: $text,
                correctedText: $processedText,
            );
        } catch (\Exception $e) {
            Log::error('Erreur lors du traitement de texte', [
                'message' => $e->getMessage(),
                'text_length' => strlen($text),
            ]);

            return new ProcessedTextDto(
                success: false,
                originalText: $text,
                error: 'Une erreur s\'est produite lors du traitement du texte.',
                errorCode: 500,
            );
        }
    }

    protected function buildPrompt(string $text, bool $shouldCorrect, bool $shouldTranslate, ?string $targetLanguage): string
    {
        $instructions = [];

        if ($shouldCorrect && $shouldTranslate) {
            $languageName = $targetLanguage === 'fr' ? 'français' : 'anglais';
            $instructions[] = "Étape 1 : Corrige toutes les fautes d'orthographe, de grammaire et de ponctuation dans le texte suivant DANS SA LANGUE D'ORIGINE.";
            $instructions[] = "Étape 2 : Traduis le texte corrigé en {$languageName}.";
            $instructions[] = "IMPORTANT : Retourne un JSON valide avec exactement cette structure :";
            $instructions[] = '{"corrected": "texte corrigé dans sa langue d\'origine", "translated": "texte traduit en ' . $languageName . '"}';
            $instructions[] = "Ne retourne RIEN d'autre que ce JSON, sans formatage markdown, sans explication.";
        } elseif ($shouldCorrect) {
            $instructions[] = "Corrige toutes les fautes d'orthographe, de grammaire et de ponctuation dans le texte suivant sans changer sa langue d'origine.";
            $instructions[] = "IMPORTANT : Retourne UNIQUEMENT le texte corrigé, sans titre, sans explication.";
        } elseif ($shouldTranslate) {
            $languageName = $targetLanguage === 'fr' ? 'français' : 'anglais';
            $instructions[] = "Traduis le texte suivant en {$languageName}.";
            $instructions[] = "IMPORTANT : Retourne UNIQUEMENT la traduction en {$languageName}, sans titre, sans explication.";
        }

        $instructions[] = "\nTexte:\n{$text}";

        return implode(' ', $instructions);
    }

    protected function parseJsonResponse(string $originalText, string $jsonResponse): ProcessedTextDto
    {
        $decoded = json_decode($jsonResponse, true);

        if (json_last_error() !== JSON_ERROR_NONE || !isset($decoded['corrected']) || !isset($decoded['translated'])) {
            Log::warning('Réponse JSON invalide', [
                'json_error' => json_last_error_msg(),
                'text_length' => strlen($originalText),
            ]);

            return new ProcessedTextDto(
                success: false,
                originalText: $originalText,
                error: 'Une erreur s\'est produite lors du traitement du texte.',
                errorCode: 500,
            );
        }

        return new ProcessedTextDto(
            success: true,
            originalText: $originalText,
            correctedText: trim($decoded['corrected']),
            translatedText: trim($decoded['translated']),
        );
    }
}
