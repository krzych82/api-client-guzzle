<?php

require __DIR__ . '/../vendor/autoload.php';

use TMEApi\Hmac\Credentials;

parse_str(implode('&', array_slice($argv, 1)), $parameters);

$input = json_decode(base64_decode($parameters['input']), true);

$request = new \GuzzleHttp\Psr7\Request(
    'POST',
    $input['uri'],
    [],
    \http_build_query($input['data'])
);

$signer = new \TMEApi\Hmac\RequestSigner(new Credentials($input['credentials']['token'], $input['credentials']['secret']));

$signer->signRequest($request);

parse_str(rawurldecode(rawurlencode($request->getBody()->__toString())), $requestParameters);

echo $requestParameters['ApiSignature'];