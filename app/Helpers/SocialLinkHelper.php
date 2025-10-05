<?php

namespace App\Helpers;

use App\Models\SocialLink;

class SocialLinkHelper
{
    public static function validateSocialUrl(string $platform, string $url): bool
    {
        $patterns = [
            SocialLink::PLATFORM_WEBSITE => '/^https?:\/\/.+/',
            SocialLink::PLATFORM_FACEBOOK => '/^(https?:\/\/)?(www\.)?(facebook|fb)\.com\/.+/',
            SocialLink::PLATFORM_LINKEDIN => '/^(https?:\/\/)?(www\.)?linkedin\.com\/(in|company|pub|school)\/.+/',
            SocialLink::PLATFORM_TWITTER => '/^(https?:\/\/)?(www\.)?(twitter|x)\.com\/.+/',
            SocialLink::PLATFORM_INSTAGRAM => '/^(https?:\/\/)?(www\.)?instagram\.com\/.+/',
            SocialLink::PLATFORM_GITHUB => '/^(https?:\/\/)?(www\.)?github\.com\/.+/',
            SocialLink::PLATFORM_YOUTUBE => '/^(https?:\/\/)?(www\.)?(youtube\.com\/(channel\/|c\/|user\/|@)|youtu\.be\/).+/',
            SocialLink::PLATFORM_DRIBBBLE => '/^(https?:\/\/)?(www\.)?dribbble\.com\/.+/',
            SocialLink::PLATFORM_BEHANCE => '/^(https?:\/\/)?(www\.)?behance\.net\/.+/',
            SocialLink::PLATFORM_MEDIUM => '/^(https?:\/\/)?(www\.)?medium\.com\/.+/',
            SocialLink::PLATFORM_STACKOVERFLOW => '/^(https?:\/\/)?(www\.)?stackoverflow\.com\/users\/.+/',
            SocialLink::PLATFORM_WHATSAPP => '/^https?:\/\/wa\.me\/.+/',
            SocialLink::PLATFORM_TELEGRAM => '/^https?:\/\/t\.me\/.+/',
            SocialLink::PLATFORM_SKYPE => '/^skype:.+\?.+/',
        ];

        $pattern = $patterns[$platform] ?? '/^https?:\/\/.+/';
        return (bool) preg_match($pattern, $url);
    }

    public static function generatePlatformUrl(string $platform, string $username): string
    {
        $urls = [
            SocialLink::PLATFORM_FACEBOOK => "https://facebook.com/{username}",
            SocialLink::PLATFORM_LINKEDIN => "https://linkedin.com/in/{username}",
            SocialLink::PLATFORM_TWITTER => "https://twitter.com/{username}",
            SocialLink::PLATFORM_INSTAGRAM => "https://instagram.com/{username}",
            SocialLink::PLATFORM_GITHUB => "https://github.com/{username}",
            SocialLink::PLATFORM_YOUTUBE => "https://youtube.com/@{username}",
            SocialLink::PLATFORM_DRIBBBLE => "https://dribbble.com/{username}",
            SocialLink::PLATFORM_BEHANCE => "https://behance.net/{username}",
            SocialLink::PLATFORM_MEDIUM => "https://medium.com/@{username}",
        ];

        return str_replace('{username}', $username, $urls[$platform] ?? $username);
    }

    public static function getPlatformAnalytics(Profile $profile): array
    {
        return $profile->socialLinks()
            ->selectRaw('platform, SUM(click_count) as total_clicks, COUNT(*) as link_count')
            ->groupBy('platform')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->platform => [
                    'total_clicks' => $item->total_clicks,
                    'link_count' => $item->link_count,
                ]];
            })
            ->toArray();
    }

    public static function getMostClickedLinks(Profile $profile, int $limit = 5): array
    {
        return $profile->socialLinks()
            ->orderBy('click_count', 'desc')
            ->limit($limit)
            ->get()
            ->toArray();
    }

    public static function isValidIconForPlatform(string $platform, string $icon): bool
    {
        $platformIcons = [
            SocialLink::PLATFORM_WEBSITE => ['globe', 'link', 'external-link'],
            SocialLink::PLATFORM_FACEBOOK => ['facebook'],
            SocialLink::PLATFORM_LINKEDIN => ['linkedin'],
            SocialLink::PLATFORM_TWITTER => ['twitter'],
            SocialLink::PLATFORM_INSTAGRAM => ['instagram'],
            SocialLink::PLATFORM_GITHUB => ['github'],
            SocialLink::PLATFORM_YOUTUBE => ['youtube'],
            SocialLink::PLATFORM_DRIBBBLE => ['dribbble'],
            SocialLink::PLATFORM_BEHANCE => ['behance'],
            SocialLink::PLATFORM_MEDIUM => ['medium'],
            SocialLink::PLATFORM_STACKOVERFLOW => ['stack-overflow'],
            SocialLink::PLATFORM_WHATSAPP => ['whatsapp'],
            SocialLink::PLATFORM_TELEGRAM => ['telegram'],
            SocialLink::PLATFORM_SKYPE => ['skype'],
        ];

        return in_array($icon, $platformIcons[$platform] ?? ['link']);
    }
}