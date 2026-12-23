<?php declare(strict_types=1);

namespace App\GraphQL\Queries;

final readonly class About
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args): array
    {
        return [
            'version' => config('app.version'),
            'contributors' => config('contributors')
        ];
    }
}
