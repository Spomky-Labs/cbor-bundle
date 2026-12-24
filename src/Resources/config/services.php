<?php

declare(strict_types=1);

use CBOR\Decoder;
use CBOR\Encoder;
use CBOR\OtherObject\OtherObjectManager;
use CBOR\OtherObject\OtherObjectManagerInterface;
use CBOR\Tag\TagManager;
use CBOR\Tag\TagManagerInterface;
use SpomkyLabs\CborBundle\CBORDecoder;
use SpomkyLabs\CborBundle\CBOREncoder;
use SpomkyLabs\CborBundle\OtherObjectManagerFactory;
use SpomkyLabs\CborBundle\TagManagerFactory;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use function Symfony\Component\DependencyInjection\Loader\Configurator\param;
use function Symfony\Component\DependencyInjection\Loader\Configurator\service;
use Symfony\Component\Serializer\Encoder\EncoderInterface;

return static function (ContainerConfigurator $container): void {
    $container = $container->services()
        ->defaults()
        ->private()
        ->autoconfigure()
        ->autowire()
    ;

    // The managers start with the whole registry the library implements; the application's own tags and
    // other objects are added to them by the extension (configuration) and the compiler passes (tagged services).
    $container->set(TagManager::class)
        ->factory([TagManagerFactory::class, 'create'])
    ;
    $container->alias(TagManagerInterface::class, TagManager::class);
    $container->set(OtherObjectManager::class)
        ->factory([OtherObjectManagerFactory::class, 'create'])
    ;
    $container->alias(OtherObjectManagerInterface::class, OtherObjectManager::class);

    $container->set(Decoder::class)
        ->public()
        ->args([
            service(TagManagerInterface::class),
            service(OtherObjectManagerInterface::class),
            param('cbor.max_depth'),
        ])
    ;
    $container->set(Encoder::class)->public();
    $container->set(CBORDecoder::class)->public();
    $container->alias('cbor.decoder', CBORDecoder::class)->public();

    // symfony/serializer is optional: the Serializer encoder exists only where the application installs it.
    if (! interface_exists(EncoderInterface::class)) {
        return;
    }
    $container->set(CBOREncoder::class);
    $container->alias('cbor.encoder', CBOREncoder::class)->public();
};
