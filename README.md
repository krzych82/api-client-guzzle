This repository is maintained for the **deprecated version of the TME API only** and is no longer updated with the latest API documentation.

For the current API version (v2), please refer to the official documentation available:
- via the [**Developer Portal**][developers-website]
- directly at [**documentation page**][documentation-website]

To ensure you are using the latest endpoints, authentication flow, and integration guidelines, always refer to the official TME API v2 documentation.

[developers-website]: https://developers.tme.eu
[documentation-website]: https://api-doc.tme.eu

TME-API Guzzle Client
=====================

This library provides a [Guzzle](https://github.com/guzzle/guzzle) Client which communicates with TME API.

### Installation:

    composer require tme/api-client-guzzle
    
### Example usage:

```php
<?php

// Register your app here https://developers.tme.eu/en/dev
const TOKEN = '';
const SECRET = '';

require 'vendor/autoload.php';

// Factory Guzzle client.
$client = \TMEApi\ClientFactory::factoryForCredentials(TOKEN, SECRET);

// Send request
$options = [
    'form_params' => [
        'SymbolList' => [
            'NE555D',
            '1N4007-DIO'
        ],
        'Country' => 'US',
        'Language' => 'EN',
    ],
];

$result = $client->request('POST', '/Products/GetProducts.json', $options);

print_r(
    json_decode($result->getBody(), true)
);
```
