<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CmsFormKey\Test\Unit\Block\Widget;

use Infrangible\CmsFormKey\Block\Widget\FormKey;
use Magento\Framework\Data\Form\FormKey as FormKeyModel;
use Magento\Framework\Escaper;
use Magento\Framework\View\Element\Context;
use PHPUnit\Framework\TestCase;
use ReflectionException;
use ReflectionMethod;

/**
 * Tests the hidden form key field of the widget.
 */
class FormKeyTest extends TestCase
{
    /**
     * Tests that the widget outputs the form key of the visitor in a hidden field named like Magento's.
     *
     * @return void
     * @throws ReflectionException
     */
    public function testToHtml(): void
    {
        self::assertSame(
            '<input name="form_key" type="hidden" value="AbC123dEf456GhI7" />',
            $this->renderWidget('AbC123dEf456GhI7')
        );
    }

    /**
     * Tests that the form key is escaped for the attribute.
     *
     * @return void
     * @throws ReflectionException
     */
    public function testToHtmlEscapesFormKey(): void
    {
        self::assertSame(
            '<input name="form_key" type="hidden" value="&quot;&gt;&lt;script&gt;" />',
            $this->renderWidget('"><script>')
        );
    }

    /**
     * Returns the HTML of the widget for the form key.
     *
     * @param string $formKey
     *
     * @return string
     * @throws ReflectionException
     */
    private function renderWidget(string $formKey): string
    {
        $escaper = $this->createStub(Escaper::class);
        $escaper->method('escapeHtmlAttr')->willReturnCallback(
            static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES)
        );

        $context = $this->createStub(Context::class);
        $context->method('getEscaper')->willReturn($escaper);

        $formKeyModel = $this->createStub(FormKeyModel::class);
        $formKeyModel->method('getFormKey')->willReturn($formKey);

        $toHtml = new ReflectionMethod(FormKey::class, '_toHtml');

        $html = $toHtml->invoke(new FormKey($context, $formKeyModel));
        self::assertIsString($html);

        return $html;
    }
}
