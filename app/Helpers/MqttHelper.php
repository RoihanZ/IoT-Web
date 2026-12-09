<?php

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

if (!function_exists('mqtt_publish')) {
    function mqtt_publish(
        string $topic,
        string $message
    ): void {
        // =====================================
        // MQTT CONFIG
        // =====================================

        $server
            = env('MQTT_HOST');

        $port
            = env('MQTT_PORT');

        $username
            = env('MQTT_USERNAME');

        $password
            = env('MQTT_PASSWORD');

        $clientId
            = 'laravel-publisher-'
            . uniqid();

        // =====================================
        // MQTT CLIENT
        // =====================================

        $mqtt
            = new MqttClient(
                $server,
                $port,
                $clientId
            );

        // =====================================
        // CONNECTION SETTINGS
        // =====================================

        $connectionSettings
            = (new ConnectionSettings())

                ->setUsername(
                    $username
                )

                ->setPassword(
                    $password
                )

                ->setKeepAliveInterval(60);

        // =====================================
        // CONNECT
        // =====================================

        $mqtt->connect(
            $connectionSettings,
            true
        );

        // =====================================
        // PUBLISH
        // =====================================

        $mqtt->publish(

            // TOPIC
            $topic,

            // MESSAGE
            $message,

            // QOS
            0
        );

        // =====================================
        // DISCONNECT
        // =====================================

        $mqtt->disconnect();
    }
}
