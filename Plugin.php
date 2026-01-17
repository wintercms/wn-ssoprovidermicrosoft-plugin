<?php

namespace Winter\SSOProviderMicrosoft;

use System\Classes\PluginBase;
use Winter\Storm\Support\Facades\Event;

/**
 * Microsoft SSO Provider Plugin
 *
 * Adds Microsoft 365 and Azure AD authentication support to Winter.SSO using Laravel Socialite.
 *
 * @package Winter\SSOProviderMicrosoft
 * @author Winter CMS
 */
class Plugin extends PluginBase
{
    /**
     * Flag that allows this plugin to run on protected routes, required to extend the auth controller.
     */
    public $elevated = true;

    /**
     * Require Winter.SSO plugin
     *
     * @var array
     */
    public $require = ['Winter.SSO'];

    /**
     * Returns information about this plugin
     */
    public function pluginDetails(): array
    {
        return [
            'name'        => 'Microsoft SSO Provider',
            'description' => 'Microsoft 365 and Azure AD authentication provider for Winter.SSO',
            'author'      => 'Winter CMS',
            'icon'        => 'icon-windows',
            'homepage'    => 'https://github.com/wintercms/wn-ssoprovidermicrosoft-plugin',
        ];
    }

    /**
     * Boot method, called right before the request route
     */
    public function boot(): void
    {
        // Register Microsoft provider with Socialite
        Event::listen(function (\SocialiteProviders\Manager\SocialiteWasCalled $event) {
            $event->extendSocialite('microsoft', \SocialiteProviders\Microsoft\Provider::class);
        });

        // Merge provider configuration into Winter.SSO
        $this->app['config']->set(
            'winter.sso::providers.microsoft',
            $this->app['config']->get('winter.ssoprovidermicrosoft::config')
        );
    }
}
