<?php
namespace App\Services;

use App\Models\Site;
use Illuminate\Support\Carbon;

class SiteStatusService
{

    public function getSiteStatus(Site $site): array
    {

        return [
            'status' => 'active',
            'last_checked' => now(),
            'power_type' => $this->checkSitePower($site),
            'battery_level' => rand(5, 100),
            'warnings' => $this->generateWarningMessages($site),
        ];
    }

    private function checkSitePower(Site $site): string
    {
        if (!$this->isDayTime($site) || $site->weatherData['current']['cloud_cover'] > 80) {
            return 'battery';
        }

        return 'solar';
    }

    /**
     * Checks if the sun has set for the given site based on its latitude and longitude.
     * @param Site $site
     * @return bool
     */
    private function isDayTime(Site $site): bool
    {
        $currentTime = now();

        $info = date_sun_info($currentTime->timestamp, $site->latitude, $site->longitude);

        $sunset = Carbon::createFromTimestamp($info['sunset']);
        $sunrise = Carbon::createFromTimestamp($info['sunrise']);

        return $currentTime->between($sunset, $sunrise);
    }

    private function generateWarningMessages(Site $site): array
    {
        $siteWarnings = [];

        if($this->isDayTime($site) && $site->weatherData['current']['cloud_cover'] > 65) {
            $siteWarnings[] = 'High cloud cover detected, reduced solar performance.';
        }

        if($site->weatherData['current']['wind_speed_10m'] > 20) {
            $siteWarnings[] = 'High wind speeds detected, potential impact on operations.';
        }

        if($site->weatherData['current']['visibility'] < 1000) {
            $siteWarnings[] = 'Low visibility detected, potential impact on operations.';
        }

        if($site->weatherData['current']['temperature_2m'] <= 3) {
            $siteWarnings[] = 'Freezing temperatures detected, a potential risk of ice formation on equipment.';
        }

        return $siteWarnings;
    }

}