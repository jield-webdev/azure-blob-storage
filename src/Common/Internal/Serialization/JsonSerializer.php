<?php

namespace AzureOSS\Storage\Common\Internal\Serialization;

use AzureOSS\Storage\Common\Internal\Validate;

class JsonSerializer implements ISerializer
{
	/**
	 * Serialize an object with specified root element name.
	 *
	 * @param object $targetObject The target object.
	 * @param string $rootName     The name of the root element.
	 *
	 * @return string
	 */
	#[\Override]
	public static function objectSerialize($targetObject, $rootName): string
	{
		Validate::notNull($targetObject, 'targetObject');
		Validate::canCastAsString($rootName, 'rootName');

		$container = new \stdClass();

		$container->$rootName = $targetObject;

		return json_encode($container, JSON_THROW_ON_ERROR);
	}

	/**
	 * Serializes given array. The array indices must be string to use them as
	 * as element name.
	 *
	 * @param array|null $array      The object to serialize represented in array.
	 * @param array|null $properties The used properties in the serialization process.
	 *
	 * @return string
	 */
	#[\Override]
	public function serialize(?array $array = null, ?array $properties = null): string
	{
		Validate::isArray($array, 'array');

		return json_encode($array, JSON_THROW_ON_ERROR);
	}

	/**
	 * Unserializes given serialized string to array.
	 *
	 * @param string $serialized The serialized object in string representation.
	 *
	 * @return array|null
	 */
	#[\Override]
	public function unserialize($serialized): ?array
	{
		Validate::canCastAsString($serialized, 'serialized');

		$json = json_decode($serialized);
		if (is_object($json)) {
			return get_object_vars($json);
		}

		return is_array($json) ? $json : null;
	}
}
