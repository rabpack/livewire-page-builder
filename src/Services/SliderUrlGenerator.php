<?php

namespace Elearnac\PageBuilder\Services;

use Illuminate\Database\Eloquent\Model;
use Throwable;

final class SliderUrlGenerator
{
    public function make(Model|array $record, array $source): ?string
    {
        $route = $source['route'] ?? null;
        if (! is_string($route) || $route === '') {
            return null;
        }

        if (str_starts_with($route, '/')) {
            return $this->fromTemplate($route, $record, $source['route_parameters']);
        }

        return $this->fromNamedRoute($route, $record, $source['route_parameters']);
    }

    private function fromTemplate(string $template, Model|array $record, array $mapping): string
    {
        if (preg_match('#^/(?!/)#', $template) !== 1 || preg_match('/[\x00-\x20\\\\]/', $template)) {
            return '#';
        }

        $parameters = $this->parameters($record, $mapping);
        if ($parameters === null) {
            return '#';
        }

        $missing = false;
        $url = preg_replace_callback('/\{([A-Za-z_][A-Za-z0-9_]*)\}/', function (array $match) use ($parameters, &$missing): string {
            if (! array_key_exists($match[1], $parameters)) {
                $missing = true;

                return '';
            }

            return rawurlencode($parameters[$match[1]]);
        }, $template);

        return $missing || $url === null || strpbrk($url, '{}') !== false ? '#' : $url;
    }

    private function fromNamedRoute(string $name, Model|array $record, array $mapping): string
    {
        $parameters = $this->parameters($record, $mapping);
        if ($parameters === null || ! function_exists('route')) {
            return '#';
        }

        try {
            return route($name, $mapping === [] ? $record : $parameters);
        } catch (Throwable) {
            return '#';
        }
    }

    private function parameters(Model|array $record, array $mapping): ?array
    {
        $parameters = [];
        foreach ($mapping as $name => $path) {
            $value = data_get($record, $path);
            if (! is_scalar($value) || trim((string) $value) === '') {
                return null;
            }

            $parameters[$name] = (string) $value;
        }

        return $parameters;
    }
}
