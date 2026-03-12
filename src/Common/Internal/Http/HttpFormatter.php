<?php

namespace AzureOSS\Storage\Common\Internal\Http;

class HttpFormatter
{
    /**
     * Convert a http headers array into an uniformed format for further process
     *
     * @param array $headers headers for format
     *
     * @return array
     */
    public static function formatHeaders(array $headers): array
    {
        $result = [];
        foreach ($headers as $key => $value) {
            $result[strtolower($key)] = is_array($value) && count($value) == 1 ? $value[0] : $value;
        }

        return $result;
    }
}
