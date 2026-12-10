<?php

namespace App\Services;

use App\Exceptions\OcrServiceException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use JsonException;

class OcrService
{
    /**
     * @throws OcrServiceException
     */
    public function extract(UploadedFile $file, array $options = []): array
    {
        $url = trim((string) config('services.ocr.url'));
        if ($url === '') {
            throw new OcrServiceException('L’URL du service OCR n’est pas configurée.');
        }

        if (! $file->isValid()) {
            throw new OcrServiceException('Le fichier transmis au service OCR est invalide.');
        }

        $request = Http::acceptJson()
            ->timeout(max(1, (int) config('services.ocr.timeout', 120)));

        $apiKey = trim((string) config('services.ocr.api_key', ''));
        if ($apiKey !== '') {
            $request = $request->withHeader('X-Api-Key', $apiKey);
        }

        try {
            $response = $request
                ->attach(
                    'file',
                    $file->get(),
                    $file->getClientOriginalName(),
                    ['Content-Type' => $file->getMimeType() ?: 'application/octet-stream'],
                )
                ->post($url, $this->multipartOptions($options));
        } catch (ConnectionException $exception) {
            throw new OcrServiceException(
                'Le service OCR est injoignable ou a dépassé le délai autorisé.',
                problemCode: 'connection_error',
                previous: $exception,
            );
        }

        if (! $response->successful()) {
            throw $this->httpException($response);
        }

        try {
            $extraction = json_decode($response->body(), true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new OcrServiceException(
                'Le service OCR a renvoyé un JSON invalide.',
                httpStatus: $response->status(),
                problemCode: 'invalid_json',
                previous: $exception,
            );
        }

        if (! is_array($extraction)
            || ! isset($extraction['students'], $extraction['subjects'])
            || ! is_array($extraction['students'])
            || ! is_array($extraction['subjects'])) {
            throw new OcrServiceException(
                'La réponse du service OCR ne respecte pas le format attendu.',
                httpStatus: $response->status(),
                problemCode: 'invalid_extraction',
            );
        }

        return $extraction;
    }

    private function multipartOptions(array $options): array
    {
        $payload = [];
        $teacherId = trim((string) ($options['teacherId'] ?? ''));
        if ($teacherId !== '') {
            $payload['teacherId'] = $teacherId;
        }

        foreach (['requestId', 'includeCrops'] as $name) {
            if (array_key_exists($name, $options)) {
                $payload[$name] = $options[$name];
            }
        }

        return $payload;
    }

    private function httpException(Response $response): OcrServiceException
    {
        $problem = json_decode($response->body(), true);
        $problem = is_array($problem) ? $problem : [];
        $code = isset($problem['code']) && is_scalar($problem['code'])
            ? (string) $problem['code']
            : null;
        $detail = $problem['detail'] ?? $problem['title'] ?? null;
        $message = is_string($detail) && trim($detail) !== ''
            ? trim($detail)
            : 'Le service OCR a répondu avec une erreur HTTP '.$response->status().'.';

        return new OcrServiceException(
            $message,
            httpStatus: $response->status(),
            problemCode: $code,
            problem: $problem,
        );
    }
}
