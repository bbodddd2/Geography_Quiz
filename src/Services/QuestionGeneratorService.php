<?php

namespace App\Services;

use App\Models\Country;
use App\Models\Question;
use PDO;

class QuestionGeneratorService
{
    private PDO $pdo;
    private array $allCountries;
    private array $countryNames;
    private array $countryCapitals;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->loadCountries();
    }

    private function loadCountries(): void
    {
        $countries = Country::all($this->pdo);
        $this->allCountries = $countries;
        $this->countryNames = array_column($countries, 'name_common');
        $this->countryCapitals = array_filter(array_column($countries, 'capital'));
    }


    public function generateAll(): array
    {
        $generated = [
            'flag_to_country' => 0,
            'country_to_flag' => 0,
            'country_to_capital' => 0,
            'capital_to_country' => 0,
            'random_fact' => 0,
        ];

        foreach ($this->allCountries as $country) {

            if (empty($country['flag_url'])) {
                continue;
            }


            if ($this->generateFlagToCountry($country)) {
                $generated['flag_to_country']++;
            }


            if ($this->generateCountryToFlag($country)) {
                $generated['country_to_flag']++;
            }


            if (!empty($country['capital']) && $this->generateCountryToCapital($country)) {
                $generated['country_to_capital']++;
            }


            if (!empty($country['capital']) && $this->generateCapitalToCountry($country)) {
                $generated['capital_to_country']++;
            }


            if ($this->generateRandomFact($country)) {
                $generated['random_fact']++;
            }
        }

        return $generated;
    }


    private function generateFlagToCountry(array $country): bool
    {
        $gameType = 'flag_to_country';

        if (Question::exists($this->pdo, $gameType, $country['id'])) {
            return false;
        }

        $options = $this->getRandomOptions($country['name_common'], 4);
        if (count($options) < 4) {
            return false;
        }

        return Question::create($this->pdo, [
                'game_type' => $gameType,
                'country_id' => $country['id'],
                'correct_answer' => $country['name_common'],
                'options' => $options,
                'prompt_data' => [
                    'flag_url' => $country['flag_url'],
                    'region' => $country['region'],
                    'question_text' => 'Какой стране принадлежит этот флаг?'
                ]
            ]) > 0;
    }


    private function generateCountryToFlag(array $country): bool
    {
        $gameType = 'country_to_flag';

        if (Question::exists($this->pdo, $gameType, $country['id'])) {
            return false;
        }


        $flags = [$country['flag_url']];
        $otherCountries = array_filter($this->allCountries, function($c) use ($country) {
            return $c['id'] !== $country['id'] && !empty($c['flag_url']);
        });

        shuffle($otherCountries);
        foreach ($otherCountries as $other) {
            if (count($flags) >= 4) break;
            $flags[] = $other['flag_url'];
        }

        if (count($flags) < 4) {
            return false;
        }

        shuffle($flags);

        return Question::create($this->pdo, [
                'game_type' => $gameType,
                'country_id' => $country['id'],
                'correct_answer' => $country['flag_url'],
                'options' => $flags,
                'prompt_data' => [
                    'country_name' => $country['name_common'],
                    'region' => $country['region'],
                    'question_text' => 'Выберите флаг, соответствующий стране: ' . $country['name_common']
                ]
            ]) > 0;
    }


    private function generateCountryToCapital(array $country): bool
    {
        $gameType = 'country_to_capital';

        if (Question::exists($this->pdo, $gameType, $country['id'])) {
            return false;
        }

        $options = $this->getRandomOptions($country['capital'], 4, 'capitals');
        if (count($options) < 4) {
            return false;
        }

        return Question::create($this->pdo, [
                'game_type' => $gameType,
                'country_id' => $country['id'],
                'correct_answer' => $country['capital'],
                'options' => $options,
                'prompt_data' => [
                    'country_name' => $country['name_common'],
                    'region' => $country['region'],
                    'question_text' => 'Какая столица у страны: ' . $country['name_common'] . '?'
                ]
            ]) > 0;
    }


    private function generateCapitalToCountry(array $country): bool
    {
        $gameType = 'capital_to_country';

        if (Question::exists($this->pdo, $gameType, $country['id'])) {
            return false;
        }

        $options = $this->getRandomOptions($country['name_common'], 4);
        if (count($options) < 4) {
            return false;
        }

        return Question::create($this->pdo, [
                'game_type' => $gameType,
                'country_id' => $country['id'],
                'correct_answer' => $country['name_common'],
                'options' => $options,
                'prompt_data' => [
                    'capital_name' => $country['capital'],
                    'region' => $country['region'],
                    'question_text' => 'Столица "' . $country['capital'] . '" — это столица какой страны?'
                ]
            ]) > 0;
    }


    private function generateRandomFact(array $country): bool
    {
        $gameType = 'random_fact';

        if (Question::exists($this->pdo, $gameType, $country['id'])) {
            return false;
        }


        $facts = [];

        if ($country['population'] > 0) {
            $facts[] = [
                'text' => 'Население этой страны составляет ' . number_format($country['population']) . ' человек',
                'type' => 'population'
            ];
        }

        if ($country['area'] > 0) {
            $facts[] = [
                'text' => 'Площадь этой страны составляет ' . number_format($country['area'], 2) . ' км²',
                'type' => 'area'
            ];
        }

        if (empty($facts)) {
            return false;
        }

        $fact = $facts[array_rand($facts)];

        $options = $this->getRandomOptions($country['name_common'], 4);
        if (count($options) < 4) {
            return false;
        }

        return Question::create($this->pdo, [
                'game_type' => $gameType,
                'country_id' => $country['id'],
                'correct_answer' => $country['name_common'],
                'options' => $options,
                'prompt_data' => [
                    'fact_text' => $fact['text'],
                    'fact_type' => $fact['type'],
                    'region' => $country['region'],
                    'question_text' => 'Угадайте страну по факту:'
                ]
            ]) > 0;
    }


    private function getRandomOptions(string $correctAnswer, int $count = 4, string $type = 'countries'): array
    {
        $options = [$correctAnswer];

        $pool = $type === 'capitals'
            ? $this->countryCapitals
            : $this->countryNames;

        $pool = array_filter($pool, function($item) use ($correctAnswer) {
            return $item !== $correctAnswer;
        });

        shuffle($pool);

        foreach ($pool as $option) {
            if (count($options) >= $count) break;
            $options[] = $option;
        }

        shuffle($options);
        return $options;
    }

    public function getStats(): array
    {
        $types = [
            'flag_to_country',
            'country_to_flag',
            'country_to_capital',
            'capital_to_country',
            'random_fact'
        ];

        $stats = [];
        foreach ($types as $type) {
            $stats[$type] = Question::countByType($this->pdo, $type);
        }

        return $stats;
    }


    public function clearAll(): void
    {
        $types = [
            'flag_to_country',
            'country_to_flag',
            'country_to_capital',
            'capital_to_country',
            'random_fact'
        ];

        foreach ($types as $type) {
            Question::clearByType($this->pdo, $type);
        }
    }
}