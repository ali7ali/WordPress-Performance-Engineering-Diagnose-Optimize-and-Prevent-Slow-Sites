<?php
/**
 * Slow endpoint for the Lesson 3 lab: a stand-in for a slow outside service.
 * It waits one second, then answers "ok".
 *
 * Run it as its own small server, OUTSIDE your WordPress site, so it does not
 * use one of the site's own PHP workers:
 *
 *     php -S 127.0.0.1:18930 -t slow-endpoint
 *
 * Then point the slow-cause plugin at it in wp-config.php:
 *
 *     define( 'SLOW_CAUSE_ENDPOINT', 'http://127.0.0.1:18930/' );
 *
 * Local teaching lab only.
 */
sleep( 1 );
header( 'Content-Type: text/plain' );
echo 'ok';
