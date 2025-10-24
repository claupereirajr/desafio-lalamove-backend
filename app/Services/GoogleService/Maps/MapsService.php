<?php

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class MapsService
{

    public PendingRequest $api;
    public function __construct()
    {
        $this->api = Http::baseUrl('POST https://routes.googleapis.com/directions/v2:computeRoutes');
    }
}
