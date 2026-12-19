<?php

namespace LaraZeus\Wind;

use Closure;

trait Configuration
{
    /**
     * set the default path for the contact form homepage.
     */
    protected Closure | string | null $windPrefix = null;

    /**
     * the middleware you want to apply on the contact routes
     */
    protected ?array $windMiddleware = null;

    /**
     * you can set a default department to receive all messages, if the user didn't chose one.
     */
    protected Closure | int | null $defaultDepartmentId = null;

    /**
     * set the default status that all messages will have when received.
     */
    protected ?string $defaultStatus = null;

    protected bool $hasDepartmentResource = true;

    /**
     * @deprecated Use models() instead.
     */
    protected array $windModels = [];

    public function windPrefix(Closure | string $prefix): static
    {
        $this->windPrefix = $prefix;

        return $this;
    }

    public function getWindPrefix(): Closure | string
    {
        if ($this->windPrefix !== null) {
            return $this->evaluate($this->windPrefix);
        }

        return config('zeus-wind.prefix', 'wind');
    }

    public function windMiddleware(array $middleware): static
    {
        $this->windMiddleware = $middleware;

        return $this;
    }

    public function getMiddleware(): array
    {
        return $this->windMiddleware ?? config('zeus-wind.middleware', ['web']);
    }

    public function defaultStatus(string $status): static
    {
        $this->defaultStatus = $status;

        return $this;
    }

    public function getDefaultStatus(): string
    {
        return $this->defaultStatus ?? config('zeus-wind.defaultStatus', 'NEW');
    }

    public function defaultDepartmentId(Closure | int | null $defaultDepartment): static
    {
        $this->defaultDepartmentId = $defaultDepartment;

        return $this;
    }

    public function getDefaultDepartmentId(): Closure | int | null
    {
        if ($this->defaultDepartmentId !== null) {
            return $this->evaluate($this->defaultDepartmentId);
        }

        return config('zeus-wind.defaultDepartmentId', 1);
    }

    public function departmentResource(bool $condition = true): static
    {
        $this->hasDepartmentResource = $condition;

        return $this;
    }

    public function hasDepartmentResource(): bool
    {
        return $this->hasDepartmentResource;
    }

    /**
     * @deprecated Use models() instead.
     */
    public function windModels(array $models): static
    {
        $this->windModels = $models;

        return $this;
    }

    /**
     * @deprecated Use getModels() instead.
     */
    public function getWindModels(): array
    {
        return $this->windModels !== []
            ? $this->windModels
            : config('zeus-wind.models', []);
    }
}
