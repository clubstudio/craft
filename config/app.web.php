<?php

/**
 * Yii Web Application Config
 *
 * Merged with config/app.php for web requests only.
 *
 * @link https://craftcms.com/docs/5.x/reference/config/app.html
 */

use craft\helpers\App;

return [
    // Craft's built-in MCP server is enabled in project config so new projects
    // can connect as soon as they're installed, but it's only for local
    // development. Outside the `dev` environment, switch it off for the request
    // so its endpoints 404 like any other missing page.
    'on beforeRequest' => function() {
        if (App::env('CRAFT_ENVIRONMENT') !== 'dev') {
            Craft::$app->get('mcp')->getSettings()->enabled = false;
            return;
        }

        // In dev, when the site is opened on a tailnet host (shared with `ddev share`), use that host for the
        // site's URLs so links and assets work there. Only .ts.net hosts, the ones vite.config.js allows, so a
        // project's other sites and hostnames keep their own URLs. PRIMARY_SITE_URL's path, if any, is kept.
        $request = Craft::$app->getRequest();
        if (str_ends_with($request->getHostName() ?? '', '.ts.net')) {
            $hostInfo = $request->getHostInfo();
            $path = rtrim(parse_url(App::env('PRIMARY_SITE_URL') ?? '', PHP_URL_PATH) ?? '', '/');
            $_SERVER['PRIMARY_SITE_URL'] = $hostInfo . $path;
            Craft::setAlias('@web', $hostInfo);

            // The asset manager has already resolved its base URL from the old `@web`, so the
            // control panel's resources would still load from PRIMARY_SITE_URL.
            Craft::$app->getAssetManager()->baseUrl = Craft::getAlias(Craft::$app->getConfig()->getGeneral()->resourceBaseUrl);
        }
    },
];
