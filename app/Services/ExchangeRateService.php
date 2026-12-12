<?php
namespace App\Services;

class ExchangeRateService {
    private const API_URL = 'https://open.er-api.com/v6/latest/USD';
    private const CACHE_TTL = 43200;

    public function getUsdVndRate(): ?array {
        $cacheFile = __DIR__ . '/../../storage/private/usd_vnd_rate.json';
        $cached = $this->readCache($cacheFile);
        if ($cached && time() - (int)$cached['fetched_at'] < self::CACHE_TTL) {
            $cached['is_stale'] = false;
            return $cached;
        }

        $fresh = $this->fetchRate();
        if ($fresh) {
            $fresh['fetched_at'] = time();
            $fresh['is_stale'] = false;
            $json = json_encode($fresh, JSON_UNESCAPED_SLASHES);
            if ($json === false || file_put_contents($cacheFile, $json, LOCK_EX) === false) {
                error_log('Unable to write the USD/VND exchange-rate cache.');
            }
            return $fresh;
        }

        if ($cached) {
            $cached['is_stale'] = time() - (int)$cached['fetched_at'] >= 86400;
            return $cached;
        }
        return null;
    }

    private function fetchRate(): ?array {
        if (!function_exists('curl_init')) {
            error_log('Cannot fetch USD/VND exchange rate: PHP cURL extension is unavailable.');
            return null;
        }

        $curl = curl_init(self::API_URL);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
            CURLOPT_USERAGENT => 'VietCar/1.0 currency-rate lookup',
        ]);
        $body = curl_exec($curl);
        $status = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);

        if (!is_string($body) || $status !== 200) {
            error_log('USD/VND exchange-rate request failed: HTTP ' . $status . ($curlError !== '' ? ' ' . $curlError : ''));
            return null;
        }

        $payload = json_decode($body, true);
        $rate = $payload['rates']['VND'] ?? null;
        $updatedAt = $payload['time_last_update_utc'] ?? null;
        if (($payload['result'] ?? '') !== 'success' || !is_numeric($rate) || (float)$rate <= 0
            || !is_string($updatedAt) || strtotime($updatedAt) === false) {
            error_log('USD/VND exchange-rate provider returned an invalid response.');
            return null;
        }

        return [
            'rate' => (float)$rate,
            'updated_at' => $updatedAt,
            'provider' => 'ExchangeRate-API',
        ];
    }

    private function readCache(string $cacheFile): ?array {
        if (!is_file($cacheFile)) {
            return null;
        }
        if (!is_readable($cacheFile)) {
            error_log('USD/VND exchange-rate cache is not readable.');
            return null;
        }

        $contents = file_get_contents($cacheFile);
        $cached = is_string($contents) ? json_decode($contents, true) : null;
        if (!is_array($cached) || !is_numeric($cached['rate'] ?? null) || (float)$cached['rate'] <= 0
            || !is_string($cached['updated_at'] ?? null) || strtotime($cached['updated_at']) === false
            || !is_numeric($cached['fetched_at'] ?? null)) {
            error_log('USD/VND exchange-rate cache contains invalid data.');
            return null;
        }

        return $cached;
    }
}
