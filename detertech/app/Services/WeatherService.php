<?php
 namespace App\Services;

 use Http;

 class WeatherService
 {
     public function getWeatherData(array $location)
     {
        return $this->fetchWeatherFromAPI($location);
     }

     private function fetchWeatherFromAPI(array $location)
     {
        $response = Http::get(config('weather.base_url') . 'forecast', [
            'latitude' => $location['latitude'],
            'longitude' => $location['longitude'],
            'current' => [
                    'temperature_2m',
                    'precipitation_probability',
                    'visibility',
                    'cloud_cover',
                    'wind_speed_10m',
                    'wind_direction_10m',
                ],
            'models' => 'ukmo_seamless',
            'forecast_days' => 1,
        ]);

        return $response->json();
     }

     /**
      * The API returns the direction the wind is coming from, but we want the direction it is going to. 
      * This function corrects that.
      * @param int $windDirection
      * @return int
      */
     public function correctedWindDirection(int $windDirection)
     {
         return ($windDirection + 180 % 360) - 360;
     }
 }

    