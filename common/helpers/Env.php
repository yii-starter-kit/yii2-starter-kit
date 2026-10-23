<?php

declare(strict_types=1);

namespace common\helpers;

use InvalidArgumentException;

/**
 * Typed accessor for the values loaded from `.env`.
 *
 * Replaces the global `env` helper that used to live in `common/helpers.php`.
 * The lookup order is unchanged: `$_ENV` (where `phpdotenv` writes in immutable
 * mode) first, then `$_SERVER`, then the default passed by the caller.
 */
final class Env
{
    /**
     * @var array<string, mixed> Values already read from the superglobals.
     */
    private static array $_cache = [];

    /**
     * This class is a namespace for static helpers and is never instantiated.
     */
    private function __construct()
    {
    }

    /**
     * Returns the raw environment value.
     *
     * @param string $key Variable name.
     * @param mixed $default Returned when the variable is not set.
     * @return mixed
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, self::$_cache)) {
            return self::$_cache[$key];
        }

        // `isset()` mirrors the removed helper: a null superglobal entry is
        // treated as "not set" and falls through to the next source.
        if (isset($_ENV[$key])) {
            return self::$_cache[$key] = $_ENV[$key];
        }

        if (isset($_SERVER[$key])) {
            return self::$_cache[$key] = $_SERVER[$key];
        }

        // An absent value is not cached, so a later call with a different
        // default still gets its own default.
        return $default;
    }

    /**
     * Returns the environment value as a string.
     *
     * @param string $key Variable name.
     * @param string|null $default Returned when the variable is not set.
     * @return string|null
     */
    public static function string(string $key, ?string $default = null): ?string
    {
        $value = self::get($key);

        return $value === null ? $default : (string) $value;
    }

    /**
     * Returns the environment value as a boolean.
     *
     * Accepts what `filter_var(..., FILTER_VALIDATE_BOOLEAN)` accepts: `1`,
     * `true`, `on` and `yes` are true, everything else is false.
     *
     * @param string $key Variable name.
     * @param bool $default Returned when the variable is not set.
     * @return bool
     */
    public static function bool(string $key, bool $default = false): bool
    {
        $value = self::get($key);

        if ($value === null) {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN) === true;
    }

    /**
     * Returns the environment value as an integer.
     *
     * @param string $key Variable name.
     * @param int $default Returned when the variable is not set.
     * @return int
     */
    public static function int(string $key, int $default = 0): int
    {
        $value = self::get($key);

        return $value === null ? $default : (int) $value;
    }

    /**
     * Returns the environment value, throwing when it is missing or blank.
     *
     * @param string $key Variable name.
     * @return string
     * @throws InvalidArgumentException when the variable is not set or empty.
     */
    public static function required(string $key): string
    {
        $value = self::string($key);

        if ($value === null || trim($value) === '') {
            throw new InvalidArgumentException(sprintf('Missing required environment variable "%s".', $key));
        }

        return $value;
    }

    /**
     * Drops the cached values so the superglobals are read again.
     *
     * Only needed by tests and by long-running workers that reload `.env`
     * (queue listeners), never by a normal request.
     *
     * @return void
     */
    public static function flush(): void
    {
        self::$_cache = [];
    }
}
