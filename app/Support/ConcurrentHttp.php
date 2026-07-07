<?php

namespace App\Support;

use Symfony\Component\Process\Process;

class ConcurrentHttp
{
    /**
     * Send concurrent POST requests.
     *
     * @return array<int, array{
     *     status:int,
     *     successful:bool,
     *     error:?string
     * }>
     */
    public static function post(
        string $url,
        array $payload,
        int $count
    ): array {
        $processes = [];

        $json = json_encode(
            $payload,
            JSON_THROW_ON_ERROR
        );

        for ($i = 0; $i < $count; $i++) {

            $process = new Process([
                'curl',
                '-X',
                'POST',

                $url,

                '-H',
                'Accept: application/json',

                '-H',
                'Content-Type: application/json',

                '-d',
                $json,

                '-o',
                DIRECTORY_SEPARATOR === '\\'
                    ? 'NUL'
                    : '/dev/null',

                '-s',

                '-w',
                '%{http_code}',
            ]);

            $process->start();
            $processes[] = $process;
        }

        $results = [];

        foreach ($processes as $process) {
            $process->wait();
            if (! $process->isSuccessful()) {

                $results[] = [
                    'status' => 0,
                    'successful' => false,
                    'error' => $process->getErrorOutput(),
                ];

                continue;
            }

            $status = (int) trim($process->getOutput());
            $results[] = [
                'status' => $status,
                'successful' => $status >= 200 && $status < 300,
                'error' => null,
            ];
        }

        return $results;
    }
}
