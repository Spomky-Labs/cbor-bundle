<?php

declare(strict_types=1);

use Composer\Autoload\ClassLoader;
use SpomkyLabs\CborBundle\CBORDecoder;
use SpomkyLabs\CborBundle\SpomkyLabsCborBundle;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Serializer\Encoder\EncoderInterface;

/**
 * Compiles the container of the bundle as an application without symfony/serializer sees it: the classes of that
 * package cannot be loaded. Prints what the container holds as JSON.
 */
/** @var ClassLoader $loader */
$loader = require dirname(__DIR__, 3) . '/vendor/autoload.php';
$loader->unregister();
spl_autoload_register(static function (string $class) use ($loader): void {
    if (str_starts_with($class, 'Symfony\\Component\\Serializer\\')) {
        return;
    }
    $loader->loadClass($class);
}, true, true);

$bundle = new SpomkyLabsCborBundle();
$container = new ContainerBuilder();
$extension = $bundle->getContainerExtension();
$container->registerExtension($extension);
$container->loadFromExtension($extension->getAlias(), []);
$bundle->build($container);
$container->compile(true);

echo json_encode([
    'serializer' => interface_exists(EncoderInterface::class),
    'encoder' => $container->has('cbor.encoder'),
    'decoder' => $container->get(CBORDecoder::class)::class,
], \JSON_THROW_ON_ERROR);
