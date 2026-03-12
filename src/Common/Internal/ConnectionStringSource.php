<?php

namespace AzureOSS\Storage\Common\Internal;

class ConnectionStringSource
{
    private static array $_defaultSources;

    private static bool $_isInitialized;

    public const string ENVIRONMENT_SOURCE = 'environment_source';

    /**
     * Initializes the default sources.
     */
    private static function _init(): void
    {
        if (!self::$_isInitialized) {
            self::$_defaultSources = [
                self::ENVIRONMENT_SOURCE => self::environmentSource(...),
            ];
            self::$_isInitialized  = true;
        }
    }

    /**
     * Gets a connection string value from the system environment.
     *
     * @param string $key The connection string name.
     *
     * @return string
     */
    public static function environmentSource($key): string
    {
        Validate::canCastAsString($key, 'key');

        return getenv($key);
    }

    /**
     * Gets list of default sources.
     *
     * @return array
     */
    public static function getDefaultSources(): array
    {
        self::_init();
        return self::$_defaultSources;
    }
}
