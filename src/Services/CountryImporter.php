<?php

namespace App\Services;

use App\Models\Country;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use PDO;

class CountryImporter
{
    private Client $client;

    private const API_URL = 'https://api.restcountries.com/countries/v5';
    private const RESPONSE_FIELDS = 'names.common,names.official,capitals,region,subregion,'
    . 'population,area.kilometers,flag.url_png,flag.url_svg,coordinates.lat,coordinates.lng,'
    . 'codes.alpha_3';
    private const PAGE_LIMIT = 100;

    public function __construct(string $apiKey)
    {
        $this->client = new Client([
            'timeout' => 30,
            'headers' => [
                'Authorization' => 'Bearer ' . $apiKey,
            ],
        ]);
    }


    private function fetchFromApi(): array
    {
        $allCountries = [];
        $offset = 0;

        do {
            $response = $this->client->get(self::API_URL, [
                'query' => [
                    'response_fields' => self::RESPONSE_FIELDS,
                    'limit'           => self::PAGE_LIMIT,
                    'offset'          => $offset,
                ],
            ]);

            $body = (string) $response->getBody();
            $decoded = json_decode($body, true);

            if (!isset($decoded['data']['objects'])) {
                $message = $decoded['errors'][0]['message'] ?? 'Некорректный ответ от API restcountries.com';
                throw new \RuntimeException($message);
            }

            $objects = $decoded['data']['objects'];
            $allCountries = array_merge($allCountries, $objects);

            $more = $decoded['data']['meta']['more'] ?? false;
            $offset += self::PAGE_LIMIT;
        } while ($more);

        return $allCountries;
    }

    public function import(PDO $pdo): int
    {
        $countries = $this->fetchFromApi();
        $imported = 0;

        foreach ($countries as $item) {
            $cca3 = $item['codes']['alpha_3'] ?? null;
            $nameCommon = $item['names']['common'] ?? null;

            // Пропускаем записи без обязательных полей
            if (empty($cca3) || empty($nameCommon)) {
                continue;
            }

            $capitalNames = array_column($item['capitals'] ?? [], 'name');
            $capital = !empty($capitalNames) ? implode(', ', $capitalNames) : null;

            Country::upsert($pdo, [
                'cca3'          => $cca3,
                'name_common'   => $nameCommon,
                'name_official' => $item['names']['official'] ?? $nameCommon,
                'capital'       => $capital,
                'region'        => $item['region'] ?? 'Unknown',
                'subregion'     => $item['subregion'] ?? null,
                'population'    => $item['population'] ?? 0,
                'area'          => $item['area']['kilometers'] ?? null,
                'flag_url'      => $item['flag']['url_png'] ?? $item['flag']['url_svg'] ?? '',
                'latitude'      => $item['coordinates']['lat'] ?? null,
                'longitude'     => $item['coordinates']['lng'] ?? null,
            ]);

            $imported++;
        }

        return $imported;
    }
}