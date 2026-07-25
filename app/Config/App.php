<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    /**
     * Base URL (Spark server)
     */
    public string $baseURL = 'http://localhost:8080/';

    /**
     * Remove index.php from URLs
     */
    public string $indexPage = '';

    /**
     * Allowed hostnames
     */
    public array $allowedHostnames = [];

    /**
     * URI protocol
     */
    public string $uriProtocol = 'REQUEST_URI';

    /**
     * Allowed URI characters
     */
    public string $permittedURIChars = 'a-z 0-9~%.:_\-';

    /**
     * Locale
     */
    public string $defaultLocale = 'en';
    public bool $negotiateLocale = false;
    public array $supportedLocales = ['en'];

    /**
     * Timezone
     */
    public string $appTimezone = 'UTC';

    /**
     * Charset
     */
    public string $charset = 'UTF-8';

    /**
     * Security settings
     */
    public bool $forceGlobalSecureRequests = false;

    /**
     * Proxy
     */
    public array $proxyIPs = [];

    /**
     * CSP
     */
    public bool $CSPEnabled = false;
}