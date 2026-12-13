<?php 

return [

    /*
    |--------------------------------------------------------------------------
    | Weather API Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may specify the configuration for the weather API that your
    | application will use to fetch weather data. You can set the API key,
    | base URL, and any other necessary parameters.
    |
    */

    'base_url' => env('WEATHER_API_BASE_URL', 'https://api.open-meteo.com/v1/'),

];
