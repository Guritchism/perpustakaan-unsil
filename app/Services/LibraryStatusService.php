<?php

namespace App\Services;

use Carbon\Carbon;

class LibraryStatusService
{
    protected WebsiteSettingService $settingsService;

    public function __construct(WebsiteSettingService $settingsService)
    {
        $this->settingsService = $settingsService;
    }

    public function getStatus(): array
    {
        $settings = $this->settingsService->current();
        
        $operatingHours = $settings->opening_hours;
        if (empty($operatingHours)) {
            $operatingHours = config('library.opening_hours', []);
        }

        if (empty($operatingHours)) {
            return [
                'configured' => false,
                'message' => 'Jam operasional belum tersedia.'
            ];
        }

        $timezone = $settings->timezone ?? config('library.timezone', 'Asia/Jakarta');
        $now = Carbon::now($timezone);
        
        $todayKey = strtolower($now->format('l')); // e.g. "monday"

        $todayConfig = $operatingHours[$todayKey] ?? null;

        $isOpen = false;
        $isBreak = false;
        
        $openFormatted = '';
        $closeFormatted = '';
        $breakStartFormatted = '';
        $breakEndFormatted = '';

        if ($todayConfig && ($todayConfig['enabled'] ?? false)) {
            $openTime = Carbon::createFromTimeString($todayConfig['open'], $timezone);
            $breakStartTime = Carbon::createFromTimeString($todayConfig['break_start'], $timezone);
            $breakEndTime = Carbon::createFromTimeString($todayConfig['break_end'], $timezone);
            $closeTime = Carbon::createFromTimeString($todayConfig['close'], $timezone);

            $openFormatted = str_replace(':', '.', $todayConfig['open']);
            $closeFormatted = str_replace(':', '.', $todayConfig['close']);
            $breakStartFormatted = str_replace(':', '.', $todayConfig['break_start']);
            $breakEndFormatted = str_replace(':', '.', $todayConfig['break_end']);

            if ($now->between($openTime, $closeTime)) {
                if ($now->between($breakStartTime, $breakEndTime)) {
                    $isBreak = true;
                    $isOpen = false;
                } else {
                    $isOpen = true;
                }
            }
        }

        $todayNameTranslation = $this->translateDay($now->format('l'));

        // Prepare today info
        $todayInfo = [
            'day_label' => $todayNameTranslation,
            'is_enabled' => $todayConfig['enabled'] ?? false,
        ];

        if ($todayConfig && ($todayConfig['enabled'] ?? false)) {
            $todayInfo['open'] = $openFormatted;
            $todayInfo['close'] = $closeFormatted;
            $todayInfo['break_start'] = $breakStartFormatted;
            $todayInfo['break_end'] = $breakEndFormatted;
            
            if ($isOpen) {
                $todayInfo['lines'] = [
                    "Hari ini ($todayNameTranslation)",
                    "$openFormatted – $closeFormatted WIB",
                    "Istirahat",
                    "$breakStartFormatted – $breakEndFormatted WIB",
                    "Tutup pukul $closeFormatted WIB"
                ];
            } elseif ($isBreak) {
                $todayInfo['lines'] = [
                    "Hari ini ($todayNameTranslation)",
                    "Perpustakaan sedang tutup (Istirahat)",
                    "Buka kembali",
                    "Hari ini",
                    "$breakEndFormatted WIB"
                ];
            } else {
                // before opening hours
                if ($now->lessThan($openTime)) {
                    $todayInfo['lines'] = [
                        "Hari ini ($todayNameTranslation)",
                        "Perpustakaan sedang tutup",
                        "Buka kembali",
                        "Hari ini",
                        "$openFormatted WIB"
                    ];
                } else {
                    // after closing hours
                    $nextActive = $this->getNextActiveDay($now, $operatingHours, $timezone);
                    $todayInfo['lines'] = [
                        "Hari ini ($todayNameTranslation)",
                        "Perpustakaan sedang tutup",
                        "Buka kembali",
                        $nextActive['day'],
                        $nextActive['open'] . ' WIB'
                    ];
                }
            }
        } else {
            // inactive day (Friday, Saturday, Sunday)
            $nextActive = $this->getNextActiveDay($now, $operatingHours, $timezone);
            $note = ($todayConfig['note'] ?? '') === 'WFH' ? ' (WFH)' : '';
            $todayInfo['lines'] = [
                "Hari ini ($todayNameTranslation)$note",
                "Perpustakaan sedang tutup",
                "Buka kembali",
                $nextActive['day'],
                $nextActive['open'] . ' WIB'
            ];
        }

        // Determine weekly hours group list
        $isMonThu = in_array($todayKey, ['monday', 'tuesday', 'wednesday', 'thursday']);
        $isFri = ($todayKey === 'friday');
        $isWeekend = in_array($todayKey, ['saturday', 'sunday']);

        $monConfig = $operatingHours['monday'] ?? null;
        $monOpen = $monConfig ? str_replace(':', '.', $monConfig['open']) : '07.30';
        $monClose = $monConfig ? str_replace(':', '.', $monConfig['close']) : '15.30';
        $monBreakStart = $monConfig ? str_replace(':', '.', $monConfig['break_start']) : '12.00';
        $monBreakEnd = $monConfig ? str_replace(':', '.', $monConfig['break_end']) : '13.00';

        $weeklyHours = [
            [
                'label' => 'Senin – Kamis',
                'hours' => "$monOpen – $monClose WIB",
                'break' => "Istirahat $monBreakStart – $monBreakEnd WIB",
                'is_today' => $isMonThu,
            ],
            [
                'label' => 'Jumat',
                'hours' => '(' . ($operatingHours['friday']['note'] ?? 'WFH') . ')',
                'break' => '',
                'is_today' => $isFri,
            ],
            [
                'label' => 'Sabtu – Minggu / Hari Libur',
                'hours' => 'Tutup',
                'break' => '',
                'is_today' => $isWeekend,
            ]
        ];

        return [
            'configured' => true,
            'is_open' => $isOpen,
            'badge' => [
                'text' => $isOpen ? 'Sedang Buka' : 'Sedang Tutup',
                'type' => $isOpen ? 'success' : 'danger'
            ],
            'today' => $todayInfo,
            'weekly' => $weeklyHours
        ];
    }

    private function getNextActiveDay(Carbon $now, array $operatingHours, string $timezone): array
    {
        for ($i = 1; $i <= 7; $i++) {
            $futureDate = $now->copy()->addDays($i);
            $dayKey = strtolower($futureDate->format('l'));
            $dayConfig = $operatingHours[$dayKey] ?? null;

            if ($dayConfig && ($dayConfig['enabled'] ?? false)) {
                return [
                    'day' => $this->translateDay(ucfirst($dayKey)),
                    'open' => str_replace(':', '.', $dayConfig['open'])
                ];
            }
        }

        return [
            'day' => 'Senin',
            'open' => '07.30'
        ];
    }

    private function translateDay(string $day): string
    {
        $days = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        return $days[$day] ?? $day;
    }
}
