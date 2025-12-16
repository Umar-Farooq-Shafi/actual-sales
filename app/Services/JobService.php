<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class JobService
{
    protected $http;

    public function __construct()
    {
        $this->http = Http::baseUrl('https://api.baseplate.appetiserdev.tech/');
    }

    public function includes(array $includes)
    {
        $this->http->withQueryParameters([
            'include' => implode(',', $includes)
        ]);

        return $this;
    }

    public function filters(array $filters)
    {
        $this->http->withQueryParameters([
            'filter' => implode(',', $filters)
        ]);

        return $this;
    }

    public function page(int $page)
    {
        $this->http->withQueryParameters([
            'page' => $page
        ]);

        return $this;
    }

    public function get()
    {
        $response = $this->http->get('api/v1/jobs');

        return $response->json();
    }
}
