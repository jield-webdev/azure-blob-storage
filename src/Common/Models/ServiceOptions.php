<?php

namespace AzureOSS\Storage\Common\Models;

use AzureOSS\Storage\Common\Internal\Resources;
use AzureOSS\Storage\Common\Internal\Validate;
use AzureOSS\Storage\Common\LocationMode;
use AzureOSS\Storage\Common\Middlewares\IMiddleware;
use AzureOSS\Storage\Common\Middlewares\MiddlewareStack;

class ServiceOptions
{
    /**
     * The middlewares to be applied using the operation.
     *
     * @internal
     */
    protected array $middlewares;

    /**
     * The middleware stack used for the operation.
     *
     * @internal
     */
    protected ?MiddlewareStack $middlewareStack;

    /**
     * The number of concurrency when performing concurrent requests.
     *
     * @internal
     */
    protected int $numberOfConcurrency;

    /**
     * If streamming is used for the operation.
     *
     * @internal
     */
    protected bool $isStreaming;

    /**
     * The location mode of the operation.
     *
     * @internal
     */
    protected string $locationMode;

    /**
     * If to decode the content of the response body.
     *
     * @internal
     */
    protected bool $decodeContent;

    /**
     * The timeout of the operation
     *
     * @internal
     */
    protected string $timeout;

    /**
     * Initialize the properties to default value.
     */
    public function __construct(?ServiceOptions $options = null)
    {
        if ($options == null) {
            $this->setNumberOfConcurrency(Resources::NUMBER_OF_CONCURRENCY);
            $this->setLocationMode(LocationMode::PRIMARY_ONLY);
            $this->setIsStreaming(false);
            $this->setDecodeContent(false);
            $this->middlewares = [];
            $this->middlewareStack = null;
        } else {
            $this->setNumberOfConcurrency($options->getNumberOfConcurrency());
            $this->setLocationMode($options->getLocationMode());
            $this->setIsStreaming($options->getIsStreaming());
            $this->setDecodeContent($options->getDecodeContent());
            $this->middlewares = $options->getMiddlewares();
            $this->middlewareStack = $options->getMiddlewareStack();
        }
    }

    /**
     * Push a middleware into the middlewares.
     *
     * @param callable|IMiddleware $middleware middleware to be pushed.
     */
    public function pushMiddleware($middleware): void
    {
        $this->validateIsMiddleware($middleware);
        $this->middlewares[] = $middleware;
    }

    /**
     * Gets the middlewares.
     *
     * @return array
     */
    public function getMiddlewares(): array
    {
        return $this->middlewares;
    }

    /**
     * Sets middlewares.
     *
     * @param array $middlewares value.
     */
    public function setMiddlewares(array $middlewares): void
    {
        foreach ($middlewares as $middleware) {
            $this->validateIsMiddleware($middleware);
        }

        $this->middlewares = $middlewares;
    }

    /**
     * Gets the middleware stack
     *
     * @return MiddlewareStack
     */
    public function getMiddlewareStack(): ?MiddlewareStack
    {
        return $this->middlewareStack;
    }

    /**
     * Sets the middleware stack.
     *
     * @param MiddlewareStack $middlewareStack value.
     */
    public function setMiddlewareStack(MiddlewareStack $middlewareStack): void
    {
        $this->middlewareStack = $middlewareStack;
    }

    /**
     * Gets the number of concurrency value
     *
     * @return int
     */
    public function getNumberOfConcurrency(): int
    {
        return $this->numberOfConcurrency;
    }

    /**
     * Sets number of concurrency.
     *
     * @param int $numberOfConcurrency value.
     */
    public function setNumberOfConcurrency($numberOfConcurrency): void
    {
        $this->numberOfConcurrency = $numberOfConcurrency;
    }

    /**
     * Gets the isStreaming value
     *
     * @return bool
     */
    public function getIsStreaming(): bool
    {
        return $this->isStreaming;
    }

    /**
     * Sets isStreaming.
     *
     * @param bool $isStreaming value.
     */
    public function setIsStreaming($isStreaming): void
    {
        $this->isStreaming = $isStreaming;
    }

    /**
     * Gets the locationMode value
     *
     * @return string
     */
    public function getLocationMode(): string
    {
        return $this->locationMode;
    }

    /**
     * Sets locationMode.
     *
     * @param string $locationMode value.
     */
    public function setLocationMode($locationMode): void
    {
        $this->locationMode = $locationMode;
    }

    /**
     * Gets the decodeContent value
     *
     * @return bool
     */
    public function getDecodeContent(): bool
    {
        return $this->decodeContent;
    }

    /**
     * Sets decodeContent.
     *
     * @param bool $decodeContent value.
     */
    public function setDecodeContent($decodeContent): void
    {
        $this->decodeContent = $decodeContent;
    }

    /**
     * Gets the timeout value
     *
     * @return string
     */
    public function getTimeout(): string
    {
        return $this->timeout;
    }

    /**
     * Sets timeout.
     *
     * @param string $timeout value.
     */
    public function setTimeout($timeout): void
    {
        $this->timeout = $timeout;
    }

    /**
     * Generate request options using the input options and saved properties.
     *
     * @param array $options The options to be merged for the request options.
     *
     * @return array
     */
    public function generateRequestOptions(array $options): array
    {
        return [];
    }

    /**
     * Validate if the given middleware is of callable or IMiddleware.
     *
     * @param void $middleware the middleware to be validated.
     */
    private function validateIsMiddleware($middleware): void
    {
        if (!is_callable($middleware) && !$middleware instanceof IMiddleware) {
            Validate::isTrue(
                false,
                Resources::INVALID_TYPE_MSG . 'callable or IMiddleware',
            );
        }
    }
}
