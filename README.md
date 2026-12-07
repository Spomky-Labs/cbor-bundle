# CBOR Bundle for Symfony

CBOR encoding and decoding for the Symfony Serializer.

[![CI](https://github.com/Spomky-Labs/cbor-bundle/actions/workflows/ci.yml/badge.svg)](https://github.com/Spomky-Labs/cbor-bundle/actions/workflows/ci.yml)
[![Latest Stable Version](https://poser.pugx.org/spomky-labs/cbor-bundle/v)](https://packagist.org/packages/spomky-labs/cbor-bundle)
[![Total Downloads](https://poser.pugx.org/spomky-labs/cbor-bundle/downloads)](https://packagist.org/packages/spomky-labs/cbor-bundle)
[![License](https://poser.pugx.org/spomky-labs/cbor-bundle/license)](https://packagist.org/packages/spomky-labs/cbor-bundle)

A Symfony bundle that provides CBOR (Concise Binary Object Representation) encoding and decoding support for the Symfony Serializer component, on top of [CBOR PHP](https://github.com/Spomky-Labs/cbor-php).

CBOR is a data format whose design goals include the possibility of extremely small code size, fairly small message size, and extensibility without the need for version negotiation. It is defined in [RFC 8949](https://www.rfc-editor.org/rfc/rfc8949.html).

## Features

- ✅ `cbor` as a format of the Symfony Serializer
- ✅ Scalars, arrays, objects and enums (backed and unit)
- ✅ Any object the Symfony normalizers can handle
- ✅ Context options to control the encoding
- ✅ The encoder, the decoder and the managers available as services

## Installation

```bash
composer require spomky-labs/cbor-bundle
```

**Requirements:**
- PHP 8.3 or higher
- Symfony 6.4, 7.x or 8.x
- spomky-labs/cbor-php 3.4 or higher

This project follows [semantic versioning](http://semver.org/) strictly.

If you're using Symfony Flex, the bundle will be automatically registered. Otherwise, register it manually in `config/bundles.php`:

```php
return [
    // ...
    SpomkyLabs\CborBundle\SpomkyLabsCborBundle::class => ['all' => true],
];
```

## Documentation

📖 **[docs.spomky-labs.com/cbor](https://docs.spomky-labs.com/cbor/latest/bundle/installation/)** - the documentation of the bundle is part of the CBOR PHP documentation

### Quick Links

- **[Installation](https://docs.spomky-labs.com/cbor/latest/bundle/installation/)** - Installing and registering the bundle
- **[Configuration](https://docs.spomky-labs.com/cbor/latest/bundle/configuration/)** - The keys of the bundle configuration
- **[Serializer Integration](https://docs.spomky-labs.com/cbor/latest/bundle/serializer/)** - CBOR as a format of the Symfony Serializer
- **[Context Options](https://docs.spomky-labs.com/cbor/latest/bundle/context/)** - The serialization context keys that change how CBOR is written
- **[Services](https://docs.spomky-labs.com/cbor/latest/bundle/services/)** - The encoder, the decoder and the managers, as services
- **[Tags and Simple Values](https://docs.spomky-labs.com/cbor/latest/bundle/extending/)** - Registering your own tag classes and simple values

## Upgrading

See [UPGRADE-4.0.md](UPGRADE-4.0.md) for migration instructions from version 3.x to 4.0.

## Contributing

Contributions are welcome! Here's how you can help:

- Report bugs and request features via [GitHub Issues](https://github.com/Spomky-Labs/cbor-bundle/issues)
- Fix [issues labeled "help wanted"](https://github.com/Spomky-Labs/cbor-bundle/issues?q=is%3Aissue+is%3Aopen+label%3A%22help+wanted%22)
- Improve documentation
- Submit pull requests

Please read our [contribution guidelines](.github/CONTRIBUTING.md) before submitting.

If you discover a security vulnerability, please **do not use the bug tracker**: follow the
[security policy](SECURITY.md) instead.

## Support

If you find this project valuable, consider supporting its development:

- [Become a GitHub Sponsor](https://github.com/sponsors/Spomky)
- [Support via Patreon](https://www.patreon.com/FlorentMorselli)

## License

This project is released under the [MIT License](LICENSE).

---

**Maintained by:** [Florent Morselli](https://github.com/Spomky) and [contributors](https://github.com/Spomky-Labs/cbor-bundle/contributors)
