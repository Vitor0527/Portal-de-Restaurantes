<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CloudinaryService
{
    public function upload(UploadedFile $file): array
    {
        $this->ensureConfigured();
        $parameters = [
            'public_id' => 'portal-restaurantes/'.Str::uuid(),
            'timestamp' => (string) time(),
        ];

        try {
            $response = Http::withOptions(['verify' => config('services.cloudinary.ca_bundle') ?: true])
                ->connectTimeout(10)->timeout(45)
                ->attach('file', file_get_contents($file->getRealPath()), 'image.'.$file->extension())
                ->post($this->endpoint('upload'), $this->signed($parameters))
                ->throw()->json();
        } catch (ConnectionException|RequestException $exception) {
            throw ValidationException::withMessages(['image' => 'Não foi possível enviar a imagem. Tente novamente. Os dados anteriores foram mantidos.']);
        }

        if (! is_array($response) || ! is_string($response['secure_url'] ?? null)
            || ! str_starts_with($response['secure_url'], 'https://')
            || strlen($response['secure_url']) > 2048
            || ($response['public_id'] ?? null) !== $parameters['public_id']) {
            $this->delete($parameters['public_id']);
            throw ValidationException::withMessages(['image' => 'O serviço de imagens devolveu uma resposta inválida. Tente novamente.']);
        }

        return ['image_url' => $response['secure_url'], 'image_public_id' => $response['public_id']];
    }

    public function delete(?string $publicId): bool
    {
        if (! $publicId) {
            return true;
        }

        try {
            $this->ensureConfigured();
            $response = Http::withOptions(['verify' => config('services.cloudinary.ca_bundle') ?: true])
                ->asForm()->connectTimeout(10)->timeout(30)
                ->post($this->endpoint('destroy'), $this->signed([
                    'invalidate' => 'true',
                    'public_id' => $publicId,
                    'timestamp' => (string) time(),
                ]))->throw()->json();

            if (in_array($response['result'] ?? null, ['ok', 'not found'], true)) {
                return true;
            }
        } catch (ConnectionException|RequestException|ValidationException $exception) {
        }

        Log::warning('Não foi possível remover uma imagem do Cloudinary.', ['public_id' => $publicId]);

        return false;
    }

    private function ensureConfigured(): void
    {
        foreach (['cloud_name', 'api_key', 'api_secret'] as $key) {
            if (! config('services.cloudinary.'.$key)) {
                throw ValidationException::withMessages(['image' => 'O envio de imagens ainda não está disponível. Pode guardar sem imagem ou tentar mais tarde.']);
            }
        }
    }

    private function endpoint(string $action): string
    {
        return 'https://api.cloudinary.com/v1_1/'.rawurlencode(config('services.cloudinary.cloud_name')).'/image/'.$action;
    }

    private function signed(array $parameters): array
    {
        ksort($parameters);
        $parts = [];
        foreach ($parameters as $key => $value) {
            $parts[] = $key.'='.$value;
        }

        return $parameters + [
            'api_key' => config('services.cloudinary.api_key'),
            'signature' => sha1(implode('&', $parts).config('services.cloudinary.api_secret')),
        ];
    }
}
