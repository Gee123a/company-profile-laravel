<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SupabaseService
{
    private string $url;
    private string $anonKey;

    public function __construct()
    {
        $this->url = rtrim((string) env('SUPABASE_URL', ''), '/');
        $this->anonKey = (string) env('SUPABASE_ANON_KEY', '');
    }

    public function isConfigured(): bool
    {
        return $this->url !== '' && $this->anonKey !== '';
    }

    /**
     * Verify a Supabase Auth JWT access token and return the Supabase user payload.
     */
    public function verifyAccessToken(string $accessToken): ?array
    {
        if (!$this->isConfigured() || $accessToken === '') {
            return null;
        }

        try {
            $response = Http::timeout(8)->withHeaders([
                'apikey' => $this->anonKey,
                'Authorization' => 'Bearer ' . $accessToken,
            ])->get($this->url . '/auth/v1/user');

            if ($response->successful()) {
                $data = $response->json();
                return is_array($data) && !empty($data['email']) ? $data : null;
            }
        } catch (\Throwable $e) {
            Log::warning('Supabase token verification failed: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Mirror a quotation inquiry into Supabase PostgreSQL (triggers Supabase Realtime).
     */
    public function insertInquiry(array $payload): bool
    {
        if (!$this->isConfigured()) {
            return false;
        }

        try {
            $response = Http::timeout(8)->withHeaders([
                'apikey' => $this->anonKey,
                'Authorization' => 'Bearer ' . $this->anonKey,
                'Content-Type' => 'application/json',
                'Prefer' => 'return=minimal',
            ])->post($this->url . '/rest/v1/inquiries', $payload);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('Supabase insertInquiry failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Fetch recent inquiries from Supabase REST API.
     */
    public function getRecentInquiries(int $limit = 10): ?array
    {
        if (!$this->isConfigured()) {
            return null;
        }

        try {
            $response = Http::timeout(8)->withHeaders([
                'apikey' => $this->anonKey,
                'Authorization' => 'Bearer ' . $this->anonKey,
            ])->get($this->url . '/rest/v1/inquiries', [
                'select' => '*',
                'order' => 'created_at.desc',
                'limit' => $limit,
            ]);

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Throwable $e) {
            Log::warning('Supabase getRecentInquiries failed: ' . $e->getMessage());
        }

        return null;
    }
}
