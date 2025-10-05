<?php
// app/Helpers/AddressHelper.php

namespace App\Helpers;

use App\Models\Address;

class AddressHelper
{
    public static function validateAddress($addressData): array
    {
        $validated = [];

        if (isset($addressData['address_line_1'])) {
            $validated['address_line_1'] = substr(trim($addressData['address_line_1']), 0, 255);
        }

        if (isset($addressData['address_line_2'])) {
            $validated['address_line_2'] = substr(trim($addressData['address_line_2']), 0, 255);
        }

        if (isset($addressData['city'])) {
            $validated['city'] = substr(trim($addressData['city']), 0, 100);
        }

        if (isset($addressData['state'])) {
            $validated['state'] = substr(trim($addressData['state']), 0, 100);
        }

        if (isset($addressData['postal_code'])) {
            $validated['postal_code'] = substr(trim($addressData['postal_code']), 0, 20);
        }

        if (isset($addressData['country'])) {
            $validated['country'] = substr(trim($addressData['country']), 0, 100);
        }

        return $validated;
    }

    public static function formatAddress(Address $address): string
    {
        return $address->full_address;
    }

    public static function getCountries(): array
    {
        return [
            'US' => 'United States', 'IN' => 'India', 'UK' => 'United Kingdom',
            'CA' => 'Canada', 'AU' => 'Australia', 'DE' => 'Germany', 'FR' => 'France',
        ];
    }

    public static function isAddressComplete(Address $address): bool
    {
        $requiredFields = ['address_line_1', 'city', 'postal_code', 'country'];
        foreach ($requiredFields as $field) {
            if (empty($address->$field)) return false;
        }
        return true;
    }
}