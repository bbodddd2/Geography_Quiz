<?php

namespace App\Models;

use PDO;

class Country
{
    public static function upsert(PDO $pdo, array $data): void{
        $sql = "
            INSERT INTO countries
                (cca3, name_common, name_official, capital, region, subregion,
                 population, area, flag_url, latitude, longitude, updated_at)
            VALUES
                (:cca3, :name_common, :name_official, :capital, :region, :subregion,
                 :population, :area, :flag_url, :latitude, :longitude, NOW())
            ON CONFLICT (cca3) DO UPDATE SET
                name_common = EXCLUDED.name_common,
                name_official = EXCLUDED.name_official,
                capital = EXCLUDED.capital,
                region = EXCLUDED.region,
                subregion = EXCLUDED.subregion,
                population = EXCLUDED.population,
                area = EXCLUDED.area,
                flag_url = EXCLUDED.flag_url,
                latitude = EXCLUDED.latitude,
                longitude = EXCLUDED.longitude,
                updated_at = NOW()
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);

    }
    public static function count(PDO $pdo): int
    {
        return (int) $pdo->query("SELECT COUNT(*) FROM countries")->fetchColumn();
    }

    public static function all(PDO $pdo): array
    {
        return $pdo->query("SELECT * FROM countries ORDER BY name_common")->fetchAll();
    }

    public static function find(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare("SELECT * FROM countries WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

}
