<?php
/**
 * Slim Framework (https://slimframework.com)
 *
 * @license https://github.com/slimphp/Slim/blob/3.x/LICENSE.md (MIT License)
 */

namespace Slim\Tests\Mocks;

use Exception;
use Psr\Http\Message\StreamInterface;

class SmallChunksStream implements StreamInterface
{
    const CHUNK_SIZE = 10;
    const SIZE = 40;

    /**
     * @var int
     */
    private $amountToRead;

    public function __construct()
    {
        $this->amountToRead = self::SIZE;
    }

    /**
     * @throws Exception
     */
    public function __toString(): string
    {
        throw new Exception('not implemented');
    }

    public function close(): void
    {
    }

    /**
     * @throws Exception
     */
    public function detach()
    {
        throw new Exception('not implemented');
    }

    public function eof(): bool
    {
        return $this->amountToRead === 0;
    }

    /**
     * @throws Exception
     */
    public function getContents(): string
    {
        throw new Exception('not implemented');
    }

    /**
     * @param string $key
     *
     * @throws Exception
     */
    public function getMetadata($key = null)
    {
        throw new Exception('not implemented');
    }

    public function getSize(): ?int
    {
        return self::SIZE;
    }

    public function isReadable(): bool
    {
        return true;
    }

    public function isSeekable(): bool
    {
        return false;
    }

    public function isWritable(): bool
    {
        return false;
    }

    public function read(int $length): string
    {
        $size = min($this->amountToRead, self::CHUNK_SIZE, $length);
        $this->amountToRead -= $size;

        return str_repeat('.', min($length, $size));
    }

    /**
     * @throws Exception
     */
    public function rewind(): void
    {
        throw new Exception('not implemented');
    }

    /**
     * @throws Exception
     */
    public function seek(int $offset, int $whence = SEEK_SET): void
    {
        throw new Exception('not implemented');
    }

    /**
     * @throws Exception
     */
    public function tell(): int
    {
        throw new Exception('not implemented');
    }

    public function write(string $string): int
    {
        return strlen($string);
    }
}
