<?php

namespace PiamStudio\Light\Core\Events;

/**
 * Global event dispatcher that facilitates decoupled communication between
 * different components of the application using the Observer pattern.
 */
class EventManager {

    /** @var array Holds all registered event callbacks indexed by event name. */
    private static $listeners = [];

    /**
     * Registers a subscriber for a specific event by adding a callable
     * to the internal registry of listeners.
     * * @param string $eventName The unique identifier for the event (e.g., 'user.registered').
     * @param callable $callback The anonymous function or method to be executed upon trigger.
     * @return void
     */
    public static function listen(string $eventName, callable $callback) {
        self::$listeners[$eventName][] = $callback;
    }

    /**
     * Executes all registered callbacks associated with a specific event name
     * and passes optional contextual data to each subscriber.
     * * @param string $eventName The unique identifier of the event to fire.
     * @param mixed $data Optional payload providing context to the listeners.
     * @return void
     */
    public static function trigger(string $eventName, $data = null) {
        if (isset(self::$listeners[$eventName])) {
            foreach (self::$listeners[$eventName] as $callback) {
                $callback($data);
            }
        }
    }
}
