<?php
namespace SessionPlannerForWordCamps;
defined( 'ABSPATH' ) || exit;

/** Optional Talks App provider; neither plugin requires the other. */
class TalksDiscovery {
    private WordCampApi $api;
    public function __construct( WordCampApi $api ) { $this->api = $api; }

    public function events( array $events, array $args ): array {
        try { $payload = $this->api->get_wordcamps(); }
        catch ( \Throwable $e ) { return $events; }
        if ( is_wp_error( $payload ) ) { return $events; }
        foreach ( $payload['wordcamps'] ?? [] as $event ) {
            $zone = $event['timezone'] ?: 'UTC';
            try { $timezone = new \DateTimeZone( $zone ); }
            catch ( \Exception $e ) { $timezone = new \DateTimeZone( 'UTC' ); $zone = ''; }
            $events[] = [
                'provider' => 'wordcamp', 'id' => (string) $event['id'],
                'title' => $event['title'], 'event_url' => $event['event_url'],
                'event_start' => $event['start'] ? wp_date( 'Y-m-d', $event['start'], $timezone ) : '',
                'event_end' => $event['end'] ? wp_date( 'Y-m-d', $event['end'], $timezone ) : '',
                'timezone' => $zone, 'location' => $event['location'],
                'checked_at' => gmdate( 'c', $payload['fetched_at'] ),
            ];
        }
        return $events;
    }
}
