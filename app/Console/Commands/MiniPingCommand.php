<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class MiniPingCommand extends Command
{
    protected $signature = 'mini:ping {--mode=ok}';

    protected $description = 'Send a test ping to a fake partner endpoint';

    /**
     * @throws ConnectionException
     */
    public function handle(): int
    {
        $mode = $this->option('mode');

        $payload = [
            'lead' => [
                'email' => 'john@example.com',
                'phone' => '5551112233',
            ],
            'send' => [
                'campaign' => 'TEST',
                'country' => 'mx',
            ],
        ];

        $response = Http::timeout(10)
            ->withoutVerifying()
            ->asJson()
            ->withHeaders([
                'X-Trace' => 'mini',
            ])
            ->post(url('/fake-partner'), $payload + ['mode' => null], [
                'query' => ['mode' => $mode],
            ]);

        $state = 'invalid';

        if ($response->status() === 204) {
            $state = 'invalid';
        } else {
            $status = data_get($response->json(), 'result.status');

            if ($status === 'accepted') {
                $state = 'valid';

                $payload['send']['sessionId'] = data_get(
                    $response->json(),
                    'result.token'
                );
            } elseif ($status === 'duplicate') {
                $state = 'duplicate';
            }
        }

        $this->line("STATE: {$state}");
        $this->line(json_encode($payload, JSON_PRETTY_PRINT));

        return self::SUCCESS;
    }
}
