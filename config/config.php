<?php

return [
    /**
     * OAuth Client ID from Azure AD application
     *
     * Get this from Azure Portal > Azure Active Directory > App registrations
     */
    'client_id' => env('MICROSOFT_CLIENT_ID'),

    /**
     * OAuth Client Secret from Azure AD application
     *
     * Get this from Azure Portal > Azure Active Directory > App registrations > Certificates & secrets
     */
    'client_secret' => env('MICROSOFT_CLIENT_SECRET'),

    /**
     * Tenant configuration
     *
     * Controls which Microsoft accounts can authenticate:
     * - 'common': Any Microsoft account (work, school, or personal) - MOST PERMISSIVE
     * - 'organizations': Work or school accounts only (any Azure AD tenant)
     * - 'consumers': Personal Microsoft accounts only (e.g., @outlook.com, @live.com)
     * - Specific tenant ID: Single tenant only (e.g., '12345678-1234-1234-1234-123456789012')
     *
     * For multi-tenant (public) applications, use 'common' or 'organizations'.
     * For single-tenant (private) applications, use your tenant ID.
     *
     * @see https://learn.microsoft.com/en-us/azure/active-directory/develop/v2-protocols-oidc#endpoints
     */
    'tenant' => env('MICROSOFT_TENANT', 'common'),

    /**
     * Include tenant information in the user object
     *
     * When true, tenant details (ID, display name, verified domains, etc.) are included
     * in the returned user object. Useful for multi-tenant apps that need to verify
     * which tenant the user belongs to.
     *
     * Default tenant fields: id, displayName, city, country, countryLetterCode,
     * state, street, verifiedDomains
     *
     * @see https://socialiteproviders.com/Microsoft/#tenant-information
     */
    'include_tenant_info' => env('MICROSOFT_INCLUDE_TENANT_INFO', false),

    /**
     * Custom tenant fields to retrieve
     *
     * Specify additional tenant fields to include when include_tenant_info is true.
     * Example: ['businessPhones', 'postalCode']
     *
     * @see https://learn.microsoft.com/en-us/graph/api/resources/organization
     */
    // 'tenant_fields' => [],

    /**
     * Include user avatar/photo
     *
     * When true, fetches the user's profile photo from Microsoft Graph.
     * Returns a base64-encoded image string in the user object.
     */
    'include_avatar' => env('MICROSOFT_INCLUDE_AVATAR', true),

    /**
     * Avatar size in pixels
     *
     * Only applies when include_avatar is true.
     * Common sizes: 48, 64, 96, 120, 240, 360, 432, 504, 648
     *
     * @see https://learn.microsoft.com/en-us/graph/api/profilephoto-get
     */
    // 'include_avatar_size' => 240,

    /**
     * Additional OAuth scopes
     *
     * Default scopes (openid, profile, email) are usually sufficient.
     * Add additional scopes if you need extra permissions like:
     * - 'User.Read': Read user profile
     * - 'offline_access': Get refresh token
     * - 'Group.Read.All': Read group memberships
     *
     * Separate multiple scopes with commas in the environment variable.
     *
     * @see https://learn.microsoft.com/en-us/graph/permissions-reference
     */
    'scopes' => array_filter(explode(',', env('MICROSOFT_SCOPES', ''))),

    /**
     * HTTP client options (Guzzle)
     *
     * Configure HTTP client behavior for requests to Microsoft's OAuth endpoints.
     * Useful for proxies, timeouts, SSL verification, etc.
     *
     * Example:
     * 'guzzle' => [
     *     'timeout' => 30,
     *     'proxy' => 'http://proxy.example.com:8080',
     *     'verify' => true,
     * ],
     *
     * @see http://docs.guzzlephp.org/en/stable/request-options.html
     */
    'guzzle' => [],

    /**
     * Button customization for login page
     *
     * Customize the SSO button appearance on the backend login page.
     *
     * Available options:
     * - 'label': Button text
     * - 'logoUrl': Path to logo image
     * - 'view': Custom view path for the button template
     *
     * The logoUrl must point to the provider plugin's assets directory since
     * the logo was moved from the core Winter.SSO plugin to this provider plugin.
     */
    'button' => [
        'label' => 'Sign in with Microsoft',
        'logoUrl' => '/plugins/winter/ssoprovidermicrosoft/assets/images/microsoft.svg',
    ],
];
