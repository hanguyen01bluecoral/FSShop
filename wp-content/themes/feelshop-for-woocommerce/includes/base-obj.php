<?php
/**
 * Base object.
 *
 * @package feelshop-for-woocommerce
 */

namespace FeelshopTheme\Includes;

use \FeelshopTheme\Includes\Traits as Traits;

class BaseObject {

    use Traits\Obj;

    /** @var string $domain */
    public $domain;
    /** @var string $template_dir */
    public $template_dir;
    /** @var string $template_uri */
    public $template_uri;

    /**
    * Class Construct
    */
    public function __construct(\FeelshopTheme\Includes\Theme $theme) {
        $this->domain = $theme->domain;
        $this->template_dir = $theme->template_dir;
        $this->template_uri = $theme->template_uri;
        $this->hooks();
    }

    function hooks(): void {

    }

    function get_ajax(): array {
        return [];
    }

}
