<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\View\View;

/**
 * Legal pages (Impressum, Datenschutz, AGB, Widerrufsbelehrung).
 *
 * These are mandatory for a travel business advertising to customers in
 * Germany, Austria and Switzerland, and the site previously had none.
 *
 * Design decision: the controller supplies *structure and headings only*.
 * The actual company details, tax numbers, insurance details and contract terms
 * must be entered by the business owner via the admin settings — inventing a
 * registration number or an insurer would be far worse than shipping an empty
 * page, so a page with no stored content renders an explicit "still to be
 * completed" notice instead of filler text.
 */
class LegalController extends Controller
{
    public function impressum(): View
    {
        return view('frontend.legal', [
            'pageTitle'    => 'Impressum',
            'pageIntro'    => 'Angaben gemäß den gesetzlichen Informationspflichten.',
            'settingKey'   => 'legal_impressum',
            'checklist'    => [
                'Vollständiger Name des Unternehmens bzw. des Inhabers',
                'Ladungsfähige Anschrift (Straße, Ort, Land – kein Postfach)',
                'Telefonnummer und E-Mail-Adresse',
                'Handelsregister- bzw. Gewerbeanmeldung und Registernummer, falls vorhanden',
                'Umsatzsteuer-Identifikationsnummer bzw. Steuernummer, falls vorhanden',
                'Lizenz-/Registrierungsnummer als Reiseveranstalter in Tansania (z. B. TALA), falls vorhanden',
                'Angaben zur Berufshaftpflicht- bzw. Reiseversicherung, falls vorhanden',
                'Verantwortlich für den Inhalt',
            ],
        ]);
    }

    public function datenschutz(): View
    {
        return view('frontend.legal', [
            'pageTitle'    => 'Datenschutzerklärung',
            'pageIntro'    => 'Informationen zur Verarbeitung Ihrer personenbezogenen Daten gemäß DSGVO.',
            'settingKey'   => 'legal_datenschutz',
            'checklist'    => [
                'Name und Kontaktdaten des Verantwortlichen',
                'Welche Daten beim Besuch der Website erhoben werden (Server-Logfiles, Cookies)',
                'Welche Daten über das Kontakt-, Anfrage- und Buchungsformular erhoben werden und wozu',
                'Rechtsgrundlage und Zweck der Verarbeitung',
                'Speicherdauer der Daten',
                'Weitergabe an Dritte (z. B. Lodges, Fluggesellschaften, Zahlungsdienstleister)',
                'Eingesetzte Dienste Dritter (z. B. Google Maps, Google Fonts, Analyse-Tools)',
                'Rechte der betroffenen Person (Auskunft, Berichtigung, Löschung, Widerspruch)',
                'Kontakt für Datenschutzanfragen und zuständige Aufsichtsbehörde',
            ],
        ]);
    }

    public function agb(): View
    {
        return view('frontend.legal', [
            'pageTitle'    => 'AGB & Buchungsbedingungen',
            'pageIntro'    => 'Allgemeine Geschäftsbedingungen für Safaris und Touren von Safari Mit Harry.',
            'settingKey'   => 'legal_agb',
            'checklist'    => [
                'Wie ein Vertrag zustande kommt (Anfrage, Angebot, Buchungsbestätigung)',
                'Zahlungsbedingungen: Anzahlung, Restzahlung, Fälligkeiten, Zahlungswege',
                'Welche Leistungen im Preis enthalten sind und welche nicht',
                'Stornierungsbedingungen mit konkreten Fristen und Stornogebühren',
                'Umbuchungen und Änderungen durch den Gast',
                'Änderungen oder Absage der Reise durch den Veranstalter',
                'Mitwirkungspflichten des Gastes (Pass, Visum, Impfungen, Versicherung)',
                'Haftung und Haftungsbeschränkungen',
                'Anwendbares Recht und Gerichtsstand',
            ],
        ]);
    }

    public function widerruf(): View
    {
        return view('frontend.legal', [
            'pageTitle'    => 'Widerrufs- & Stornierungsbedingungen',
            'pageIntro'    => 'Ihre Rechte bei Stornierung oder Änderung einer gebuchten Reise.',
            'settingKey'   => 'legal_widerruf',
            'checklist'    => [
                'Hinweis, ob und in welchem Umfang ein gesetzliches Widerrufsrecht besteht',
                'Konkrete Stornofristen und Stornokosten in Prozent des Reisepreises',
                'Vorgehen bei Stornierung durch den Gast (Form, Kontakt, Fristen)',
                'Regelung bei Nichtantritt der Reise',
                'Erstattungsverfahren und -dauer',
                'Empfehlung einer Reiserücktrittsversicherung',
            ],
        ]);
    }

    /** Convenience for views: is any legal content actually filled in yet? */
    public static function hasContent(string $key): bool
    {
        return trim((string) Setting::get($key, '')) !== '';
    }
}
