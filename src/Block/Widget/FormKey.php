<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsFormKey\Block\Widget;

use Magento\Framework\View\Element\FormKey as FormKeyBlock;
use Magento\Widget\Block\BlockInterface;

/**
 * Widget for CMS content that outputs the hidden form key field of Magento's own forms.
 */
class FormKey extends FormKeyBlock implements BlockInterface
{
    /**
     * Returns the hidden input field with the form key of the visitor.
     *
     * @return string
     */
    protected function _toHtml(): string
    {
        return sprintf(
            '<input name="form_key" type="hidden" value="%s" />',
            $this->_escaper->escapeHtmlAttr($this->getFormKey())
        );
    }
}
