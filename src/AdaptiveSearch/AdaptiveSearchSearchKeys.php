<?php
/**
 * @author selcukmart <admin@hostingdevi.com>
 * 1.10.2023
 * 11:14
 */

namespace Sayfa\GelismisArama\AdaptiveSearch;

use Sayfa\GelismisArama\TemplateV3;

class AdaptiveSearchSearchKeys
{
    private array $new_params = [];

    public function __construct(private readonly array $search_params, $page_id)
    {
        $this->bracket = TemplateV3::PART1 . $page_id . TemplateV3::AYRAC1;
        $this->analyseSearchParams();
    }

    //$vtable6_as . '@id'
    public function getOne($key)
    {
        return $this->new_params[$key] ?? null;
    }

    private function analyseSearchParams(): void
    {
        foreach ($this->search_params as $search_key => $value) {
            if (str_contains($search_key, $this->bracket) && !str_contains('arama_oturumu', $search_key)) {
                $field = $search_key;
                $field = explode($this->bracket, $field);
                $field = $field[1];
                $field = explode(TemplateV3::TIP_AYRACI, $field);
                if (isset($field[1])) {
                    $this->new_params[$field[0] . '@' . $field[1]] = $value;
                } else {
                    $this->new_params[$field[0]] = $value;
                }
            }
        }
    }

}