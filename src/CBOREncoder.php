<?php

declare(strict_types=1);

namespace SpomkyLabs\CborBundle;

use function array_key_exists;
use BackedEnum;
use CBOR\CBORObject;
use CBOR\Encoder;
use CBOR\IndefiniteLengthListObject;
use CBOR\IndefiniteLengthMapObject;
use CBOR\ListObject;
use CBOR\MapItem;
use CBOR\MapObject;
use CBOR\NegativeIntegerObject;
use CBOR\Normalizable;
use CBOR\Tag\NegativeBigIntegerTag;
use CBOR\Tag\UnsignedBigIntegerTag;
use CBOR\UnsignedIntegerObject;
use const FILTER_VALIDATE_INT;
use function filter_var;
use InvalidArgumentException;
use function is_array;
use function is_string;
use function sprintf;
use Symfony\Component\Serializer\Encoder\DecoderInterface;
use Symfony\Component\Serializer\Encoder\EncoderInterface;
use Throwable;
use UnitEnum;

/**
 * CBOR Encoder/Decoder for Symfony Serializer component.
 *
 * This encoder implements both EncoderInterface and DecoderInterface
 * to provide CBOR (Concise Binary Object Representation) serialization
 * support in Symfony applications.
 *
 * Supported context options for encoding:
 * - 'cbor_indefinite_text_string' (bool): Use indefinite length for text strings
 * - 'cbor_indefinite_byte_string' (bool): Use indefinite length for byte strings
 * - 'cbor_indefinite_list' (bool): Use indefinite length for lists
 * - 'cbor_indefinite_map' (bool): Use indefinite length for maps
 * - 'cbor_single_precision_float' (bool): Use single precision for floats
 *
 * @see https://www.rfc-editor.org/rfc/rfc8949.html CBOR Specification
 */
final readonly class CBOREncoder implements DecoderInterface, EncoderInterface
{
    public function __construct(
        private CBORDecoder $decoder,
        private Encoder $encoder
    ) {
    }

    /**
     * Decodes CBOR binary data into PHP values.
     *
     * @param string $data The CBOR binary data to decode
     * @param string $format The format being decoded (must be 'cbor')
     * @param array<mixed> $context Additional context for decoding (currently unused)
     *
     * @return mixed The decoded PHP value
     */
    public function decode(string $data, string $format, array $context = []): mixed
    {
        try {
            $result = $this->decoder->decode($data);
            if (! $result instanceof Normalizable) {
                return $result;
            }

            return self::withIntegers($result, $result->normalize());
        } catch (Throwable $e) {
            throw new InvalidArgumentException(sprintf('Unable to decode CBOR data: %s', $e->getMessage()), 0, $e);
        }
    }

    public function supportsDecoding(string $format): bool
    {
        return $format === 'cbor';
    }

    /**
     * Encodes PHP values into CBOR binary format.
     *
     * Supports encoding of:
     * - Scalars: int, float, string, bool, null
     * - Arrays: indexed arrays (as CBOR lists) and associative arrays (as CBOR maps)
     * - Enums: BackedEnum values are encoded as their backing value, UnitEnum as their name
     * - CBORObject instances: encoded directly
     *
     * @param mixed $data The PHP value to encode
     * @param string $format The format being encoded (must be 'cbor')
     * @param array<mixed> $context Encoding options
     *
     * @return string The CBOR binary data
     */
    public function encode(mixed $data, string $format, array $context = []): string
    {
        try {
            // If already a CBORObject, convert directly
            if ($data instanceof CBORObject) {
                return (string) $data;
            }

            // Handle enums
            if ($data instanceof BackedEnum) {
                $data = $data->value;
            } elseif ($data instanceof UnitEnum) {
                $data = $data->name;
            }

            // Build encoding options from context
            $options = $this->buildEncodingOptions($context);

            return $this->encoder->encode($data, $options);
        } catch (Throwable $e) {
            throw new InvalidArgumentException(
                sprintf('Unable to encode data to CBOR format: %s', $e->getMessage()),
                0,
                $e
            );
        }
    }

    public function supportsEncoding(string $format): bool
    {
        return $format === 'cbor';
    }

    /**
     * Builds encoding options from the context array.
     *
     * @param array<mixed> $context The encoding context
     *
     * @return int Bitwise OR of Encoder constants
     */
    private function buildEncodingOptions(array $context): int
    {
        $options = 0;

        if (($context['cbor_indefinite_text_string'] ?? false) === true) {
            $options |= Encoder::INDEFINITE_TEXT_STRING_LENGTH;
        }

        if (($context['cbor_indefinite_byte_string'] ?? false) === true) {
            $options |= Encoder::INDEFINITE_BYTE_STRING_LENGTH;
        }

        if (($context['cbor_indefinite_list'] ?? false) === true) {
            $options |= Encoder::INDEFINITE_LIST_LENGTH;
        }

        if (($context['cbor_indefinite_map'] ?? false) === true) {
            $options |= Encoder::INDEFINITE_MAP_LENGTH;
        }

        if (($context['cbor_single_precision_float'] ?? false) === true) {
            $options |= Encoder::FLOAT_FORMAT_SINGLE_PRECISION;
        }

        return $options;
    }

    /**
     * cbor-php normalizes an integer to a numeric string. This gives back as a PHP integer each integer of major type
     * 0 or 1 and each bignum of tag 2 or 3 (RFC 8949, section 3.4.3) that fits in one, read from the decoded objects:
     * a text string made of digits stays a string. The lists and the maps are walked along the value cbor-php
     * normalized, with the same offsets.
     */
    private static function withIntegers(CBORObject $object, mixed $normalized): mixed
    {
        if ($object instanceof UnsignedIntegerObject || $object instanceof NegativeIntegerObject || $object instanceof UnsignedBigIntegerTag || $object instanceof NegativeBigIntegerTag) {
            $integer = is_string($normalized) ? filter_var($normalized, FILTER_VALIDATE_INT) : false;

            return $integer === false ? $normalized : $integer;
        }
        if (! is_array($normalized) || ! ($object instanceof ListObject || $object instanceof IndefiniteLengthListObject || $object instanceof MapObject || $object instanceof IndefiniteLengthMapObject)) {
            return $normalized;
        }
        foreach ($object as $offset => $child) {
            $item = $child instanceof MapItem ? $child->getValue() : $child;
            if (array_key_exists($offset, $normalized)) {
                $normalized[$offset] = self::withIntegers($item, $normalized[$offset]);
            }
        }

        return $normalized;
    }
}
