<?php

declare(strict_types=1);

// Writes each PHP sample of the README to its own file in the given directory.
$readme = (string) file_get_contents(dirname(__DIR__).'/README.md');
preg_match_all('/^```php\n<\?php\n(.*?)^```$/ms', $readme, $samples, PREG_OFFSET_CAPTURE);

foreach ($samples[1] as [$code, $offset]) {
    $line = 1 + substr_count($readme, "\n", 0, $offset);
    $client = str_contains($code, 'new Client(') ? '' : '$client = new \Dodopayments\Client();';
    file_put_contents("{$argv[1]}/readme_line_{$line}.php", "<?php\n{$client}\n{$code}");
}
