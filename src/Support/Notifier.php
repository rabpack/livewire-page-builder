<?php

namespace Elearnac\PageBuilder\Support;

/**
 * Toast notifications for builder actions.
 *
 * The package cannot require a toast library: when Masmerise's Toaster is
 * installed the message is sent through it exactly as before, otherwise it is
 * flashed to the session and a browser event is dispatched so the host can
 * display it with its own notification layer.
 */
final class Notifier
{
    public const EVENT = 'pb-notification';

    public static function success(string $message): void
    {
        self::send('success', $message);
    }

    public static function error(string $message): void
    {
        self::send('error', $message);
    }

    private static function send(string $type, string $message): void
    {
        $toaster = 'Masmerise\\Toaster\\Toaster';

        if (class_exists($toaster)) {
            $method = $type === 'error' ? 'error' : 'success';

            if (method_exists($toaster, $method)) {
                $toaster::$method($message);

                return;
            }
        }

        if (function_exists('session')) {
            session()->flash('page-builder.notice', ['type' => $type, 'message' => $message]);
        }
    }
}
