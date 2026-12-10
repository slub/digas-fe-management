<?php

namespace Slub\DigasFeManagement\Utility;

use Psr\Http\Message\ServerRequestInterface;

final class RequestUtility
{
    public static function getParameter(string $name): mixed
    {
        $request = self::getRequest();
        $body = $request->getParsedBody();

        if (is_array($body) && array_key_exists($name, $body)) {
            return $body[$name];
        }
        if (is_object($body) && property_exists($body, $name)) {
            return $body->{$name};
        }

        return self::getQueryParameter($name);
    }

    public static function getQueryParameter(string $name): mixed
    {
        return self::getRequest()->getQueryParams()[$name] ?? null;
    }

    private static function getRequest(): ServerRequestInterface
    {
        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        if (!($request instanceof ServerRequestInterface)) {
            throw new \LogicException('The TYPO3 request is not available.');
        }

        return $request;
    }
}
