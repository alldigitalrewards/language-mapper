<?php

namespace AllDigitalRewards\Tests;

use AllDigitalRewards\LanguageMapper\LanguageTogglerMapping;
use PHPUnit\Framework\TestCase;

class LanguageTogglerMappingTest extends TestCase
{
    public function testEveryEntryExposesARegionlessLabel()
    {
        foreach ($this->getMapping() as $locale => $entry) {
            $this->assertArrayHasKey('label', $entry, "missing label for {$locale}");
            $this->assertNotSame('', $entry['label'], "empty label for {$locale}");
            $this->assertSame(
                0,
                preg_match('/ - [A-Z]{2}$/', $entry['label']),
                "label for {$locale} carries a dash region suffix: {$entry['label']}"
            );
            $this->assertSame(
                0,
                preg_match('/ \([A-Z]{2}\)$/', $entry['label']),
                "label for {$locale} carries a parenthetical region suffix: {$entry['label']}"
            );
        }
    }

    public function testMainAndItemRetainRegionSuffix()
    {
        foreach ($this->getMapping() as $locale => $entry) {
            $this->assertSame(
                1,
                preg_match('/ \([A-Z]{2}\)$/', $entry['main']),
                "main for {$locale} no longer carries its region: {$entry['main']}"
            );
            $this->assertSame(
                1,
                preg_match('/ - [A-Z]{2}$/', $entry['item']),
                "item for {$locale} no longer carries its region: {$entry['item']}"
            );
        }
    }

    public function testSpanishNamesAreSpelledWithTheEnye()
    {
        $mapping = $this->getMapping();

        $this->assertSame('Español (US)', $mapping['es_US']['main']);
        $this->assertSame('Español - US', $mapping['es_US']['item']);
        $this->assertSame('Español (ES)', $mapping['es_ES']['main']);
        $this->assertSame('Español - ES', $mapping['es_ES']['item']);
    }

    public function languageNamedLocales(): array
    {
        return [
            'German in Switzerland' => ['de_CH', 'German (CH)', 'German - CH'],
            'German in Austria' => ['de_AT', 'German (AT)', 'German - AT'],
            'Hindi in India' => ['hi_IN', 'Hindi (IN)', 'Hindi - IN'],
            'Urdu in Pakistan' => ['ur_PK', 'Urdu (PK)', 'Urdu - PK'],
            'Arabic in Egypt' => ['ar_EG', 'Arabic (EG)', 'Arabic - EG'],
            'Sinhala in Sri Lanka' => ['si_LK', 'Sinhala (LK)', 'Sinhala - LK'],
            'Hebrew in Israel' => ['he_IL', 'Hebrew (IL)', 'Hebrew - IL'],
            'Slovenian in Slovenia' => ['sl_SI', 'Slovenian (SI)', 'Slovenian - SI'],
            'Swedish in Finland' => ['sv_FI', 'Swedish (FI)', 'Swedish - FI'],
        ];
    }

    /**
     * @dataProvider languageNamedLocales
     */
    public function testPickerNamesTheLanguageNotTheNationalityOrFaith(string $locale, string $main, string $item)
    {
        $mapping = $this->getMapping();

        $this->assertArrayHasKey($locale, $mapping);
        $this->assertSame($main, $mapping[$locale]['main']);
        $this->assertSame($item, $mapping[$locale]['item']);
    }

    private function getMapping(): array
    {
        return (new LanguageTogglerMapping())->getMapping();
    }
}
