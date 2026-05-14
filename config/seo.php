<?php
/**
 * Advanced SEO Infrastructure Configuration
 * Manages verification codes, social metadata, and search identity.
 */

return [
    'site_name' => 'R. S. Sanchita',
    'site_url' => 'https://' . $_SERVER['HTTP_HOST'],
    'default_title' => 'R. S. Sanchita | AI Governance, Platforms, Trust',
    'default_desc' => 'Research-driven insights into Platforms, Deepfakes, AI Governance, and Institutional Credibility by R. S. Sanchita.',
    'default_image' => '/assets/images/og-image.png',
    
    // Social Profiles
    'social' => [
        'twitter' => '@rssanchita',
        'linkedin' => 'rs-sanchita',
    ],

    // Search Console & Tracking
    'verification' => [
        'google' => 'GOOGLE_VERIFICATION_CODE', // Replace with real code
        'bing' => 'BING_VERIFICATION_CODE',
    ],
    
    'analytics' => [
        'ga4_id' => 'G-XXXXXXXXXX',
        'gtm_id' => 'GTM-XXXXXXX',
    ],

    // SEO Controls
    'enable_sitemap' => true,
    'enable_schema' => true,
];
