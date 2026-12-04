<?php

/**
 * Vercel serverless function entry point for Laravel.
 *
 * The actual bootstrap lives in public/index.php. Vercel's PHP runtime
 * (vercel-php) handles Composer dependencies during the build phase, so we
 * simply forward the request to the framework's front controller.
 */

require __DIR__ . '/../public/index.php';