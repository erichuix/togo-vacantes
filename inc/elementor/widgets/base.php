<?php

namespace Togo_Visa\Elementor;

use Elementor\Widget_Base;

defined('ABSPATH') || exit;

/**
 * Base Widget Class
 *
 * @since 1.0.0
 */
abstract class Base extends Widget_Base
{
    /**
     * Get widget icon.
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
        return 'eicon-plug ' . $this->get_icon_part();
    }

    /**
     * Get widget icon part.
     *
     * @return string Widget icon part.
     */
    public function get_icon_part()
    {
        return 'eicon-plug';
    }

    /**
     * Get widget keywords.
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
        return ['togo', 'visa'];
    }

    /**
     * Get widget categories.
     *
     * @return array Widget categories.
     */
    public function get_categories()
    {
        return ['togo'];
    }
}
