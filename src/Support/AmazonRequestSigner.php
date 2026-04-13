<?php

namespace Charlielangridge\LunarMarketplace\Support;

use Charlielangridge\LunarMarketplace\Data\AmazonChannelConfig;

class AmazonRequestSigner
{
    /**
     * @param  array<string, string>  $headers
     * @return array<string, string>
     */
    public function sign(
        AmazonChannelConfig $config,
        string $method,
        string $uri,
        array $headers,
        string $payload,
        \DateTimeImmutable $timestamp,
    ): array {
        $amzDate = $timestamp->format('Ymd\THis\Z');
        $date = $timestamp->format('Ymd');
        $host = parse_url($config->baseUrl, PHP_URL_HOST) ?: '';
        $canonicalUri = parse_url($uri, PHP_URL_PATH) ?: '/';
        $canonicalQuery = parse_url($uri, PHP_URL_QUERY) ?: '';
        $payloadHash = hash('sha256', $payload);
        $signedHeaders = 'content-type;host;x-amz-access-token;x-amz-date';

        $canonicalHeaders = implode("\n", [
            'content-type:'.($headers['content-type'] ?? 'application/json'),
            'host:'.$host,
            'x-amz-access-token:'.($headers['x-amz-access-token'] ?? ''),
            'x-amz-date:'.$amzDate,
        ])."\n";

        $canonicalRequest = implode("\n", [
            strtoupper($method),
            $canonicalUri,
            $canonicalQuery,
            $canonicalHeaders,
            $signedHeaders,
            $payloadHash,
        ]);

        $credentialScope = implode('/', [$date, $config->region, 'execute-api', 'aws4_request']);
        $stringToSign = implode("\n", [
            'AWS4-HMAC-SHA256',
            $amzDate,
            $credentialScope,
            hash('sha256', $canonicalRequest),
        ]);

        $signingKey = $this->signingKey($config->awsSecretAccessKey, $date, $config->region);
        $signature = hash_hmac('sha256', $stringToSign, $signingKey);

        return array_merge($headers, [
            'host' => $host,
            'x-amz-date' => $amzDate,
            'Authorization' => sprintf(
                'AWS4-HMAC-SHA256 Credential=%s/%s, SignedHeaders=%s, Signature=%s',
                $config->awsAccessKeyId,
                $credentialScope,
                $signedHeaders,
                $signature,
            ),
        ]);
    }

    private function signingKey(string $secret, string $date, string $region): string
    {
        $kDate = hash_hmac('sha256', $date, 'AWS4'.$secret, true);
        $kRegion = hash_hmac('sha256', $region, $kDate, true);
        $kService = hash_hmac('sha256', 'execute-api', $kRegion, true);

        return hash_hmac('sha256', 'aws4_request', $kService, true);
    }
}
