<?php
/**
 * @author selcukmart <admin@hostingdevi.com>
 * 18.03.2024
 * 20:16
 */

namespace Sayfa\GelismisArama\AdvancedSearchHTML;

use Smarty\AdminSmarty;

class SearchAreaSelectionDropDown
{
    public const DROPDOWN = '<div class="actions" style="float:left; margin-left: 30px; width:{$actions.width}" {$actions.attributes}>
                         <div class="btn-group">
  <button {$dropdown_toggle.attributes}  type="button" class="btn btn-xs default dropdown-toggle" data-toggle="dropdown"><i class="fa fa-sliders"></i> Arama Alanı Seçimi</button>
  <button aria-expanded="false" type="button" class="btn btn-xs default dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-angle-down"></i> </button>
  <div {$dropdown_menu.attributes} id="ga-dropdown" class="dropdown-menu hold-on-click dropdown-checkboxes" role="menu">
    {$dropdown_core}
  </div>
</div></div>';

    private int $total;
    private int $vertical_count = 18;
    private int $total_column;
    private int $max_in_a_column;
    private int $col_md;
    private ?int $total_width = null;
    private string $output;
    private int $count_foreach;
    private array $width_array;

    /**
     * @var false|string
     * @author selcukmart <admin@hostingdevi.com>
     * 18.03.2024
     * 20:59
     */
    private string|false $advanced_search_dropdown;

    public function __construct(private array $advanced_search_dropdown_core_array)
    {
        $this->total = count($this->advanced_search_dropdown_core_array);

        // En az 3 sütun olacak şekilde hesaplama
        $calculated_column = (int)ceil($this->total / $this->vertical_count);
        $this->total_column = max(3, $calculated_column); // En az 3 sütun

        $this->max_in_a_column = (int)ceil($this->total / $this->total_column);
        $this->col_md = (int)floor(12 / $this->total_column);
        $this->calculateWidth();
        $this->prepareWidthArray();
    }

    public function getHTML(): string
    {
        $this->output = '<div class="row">';
        $this->count_foreach = 0;
        $this->prepareHTML($this->advanced_search_dropdown_core_array);
        $this->output .= '</div>';

        $admin_smarty = AdminSmarty::getInstance();
        $admin_smarty->assign('dropdown_core', $this->output);
        $admin_smarty->assign('actions', $this->width_array['actions']);
        $admin_smarty->assign('dropdown_toggle', $this->width_array['dropdown_toggle']);
        $admin_smarty->assign('dropdown_menu', $this->width_array['dropdown_menu']);
        $this->advanced_search_dropdown = $admin_smarty->fetch('eval:' . self::DROPDOWN);
        return $this->advanced_search_dropdown;
    }

    private function prepareHTML($labels): void
    {
        foreach ($labels as $label) {
            if ($this->count_foreach % $this->max_in_a_column === 0) {
                $this->output .= '<div class="col-md-' . $this->col_md . '">';
            }
            $this->output .= $label;
            $this->count_foreach++;
            if ($this->count_foreach % $this->max_in_a_column === 0 || $this->count_foreach === $this->total) {
                $this->output .= '</div>';
            }
        }
    }

    private function calculateWidth(): void
    {
        // En az 3 sütun olduğu için width hesaplaması her zaman yapılacak
        $this->total_width = 200 + 125 * $this->total_column;
    }

    private function prepareWidthArray(): void
    {
        if (is_null($this->total_width)) {
            $this->width_array = [
                'dropdown_toggle' => [
                    'attributes' => ''
                ],
                'dropdown_menu' => [
                    'attributes' => 'style="border-radius: 4px !important; box-shadow: 0 -4px 10px 0 rgba(0, 0, 0, 0.5);"'
                ],
                'actions' => [
                    'width' => 'auto',
                    'attributes' => ''
                ]
            ];
        } else {
            $this->width_array = [
                'dropdown_toggle' => [
                    'attributes' => ''
                ],
                'dropdown_menu' => [
                    'attributes' => 'style="width:' . $this->total_width . 'px; border-radius: 4px !important; box-shadow: 0 -4px 10px 0 rgba(0, 0, 0, 0.5);"'
                ],
                'actions' => [
                    'width' => $this->total_width . 'px',
                    'attributes' => ''
                ]
            ];
        }
    }
}