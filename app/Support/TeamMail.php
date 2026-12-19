<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Who receives the website's emails.
 *
 * Every alert (booking, enquiry, contact message, review, newsletter sign-up)
 * goes to the address chosen in Settings AND always to the office inbox, so
 * nothing is lost when the settings address is changed to a personal one.
 * Confirmations sent to guests are copied (BCC) to the office inbox as well.
 */
class TeamMail
{
    /** The office inbox that must receive a copy of everything. */
    public const OFFICE = 'info@safarimitharry.com';

    /** @return array<int, string> unique, valid addresses for internal alerts */
    public static function recipients(): array
    {
        $chosen = Setting::get('notification_email')
            ?: (Setting::get('contact_email') ?: config('app.admin_email'));

        return collect(preg_split('/[\s,;]+/', (string) $chosen))
            ->push(self::OFFICE)
            ->map(fn ($e) => strtolower(trim($e)))
            ->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values()
            ->all();
    }
}
