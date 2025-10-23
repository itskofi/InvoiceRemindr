<?php

namespace Tests\Unit;

use App\Services\TemplateRendererService;
use Tests\TestCase;

class TemplateRendererServiceTest extends TestCase
{
    protected $templateRenderer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->templateRenderer = new TemplateRendererService();
    }

    protected function tearDown(): void
    {
        \Mockery::close();
        parent::tearDown();
    }

    public function test_render_replaces_single_placeholder()
    {
        $template = 'Hello {{name}}!';
        $data = ['name' => 'John'];

        $result = $this->templateRenderer->render($template, $data);

        $this->assertEquals('Hello John!', $result);
    }

    public function test_render_replaces_multiple_placeholders()
    {
        $template = 'Dear {{client_name}}, your invoice {{invoice_number}} for {{amount}} {{currency}} is due on {{due_date}}.';
        $data = [
            'client_name' => 'John Doe',
            'invoice_number' => 'INV-2024-001',
            'amount' => '1,500.00',
            'currency' => 'EUR',
            'due_date' => '2024-02-15',
        ];

        $result = $this->templateRenderer->render($template, $data);

        $this->assertEquals(
            'Dear John Doe, your invoice INV-2024-001 for 1,500.00 EUR is due on 2024-02-15.',
            $result
        );
    }

    public function test_render_handles_missing_placeholders()
    {
        $template = 'Hello {{name}}! Your invoice {{invoice_number}} is ready.';
        $data = ['name' => 'John'];

        $result = $this->templateRenderer->render($template, $data);

        $this->assertEquals('Hello John! Your invoice {{invoice_number}} is ready.', $result);
    }

    public function test_render_handles_empty_data()
    {
        $template = 'Hello {{name}}!';
        $data = [];

        $result = $this->templateRenderer->render($template, $data);

        $this->assertEquals('Hello {{name}}!', $result);
    }

    public function test_render_handles_empty_template()
    {
        $template = '';
        $data = ['name' => 'John'];

        $result = $this->templateRenderer->render($template, $data);

        $this->assertEquals('', $result);
    }

    public function test_render_handles_special_characters()
    {
        $template = 'Amount: {{amount}} {{currency}}';
        $data = [
            'amount' => '1,500.50',
            'currency' => '€',
        ];

        $result = $this->templateRenderer->render($template, $data);

        $this->assertEquals('Amount: 1,500.50 €', $result);
    }

    public function test_render_handles_multiline_template()
    {
        $template = "Dear {{client_name}},\n\nYour invoice {{invoice_number}} for {{amount}} {{currency}} is due on {{due_date}}.\n\nThank you!";
        $data = [
            'client_name' => 'John Doe',
            'invoice_number' => 'INV-2024-001',
            'amount' => '1,500.00',
            'currency' => 'EUR',
            'due_date' => '2024-02-15',
        ];

        $result = $this->templateRenderer->render($template, $data);

        $expected = "Dear John Doe,\n\nYour invoice INV-2024-001 for 1,500.00 EUR is due on 2024-02-15.\n\nThank you!";
        $this->assertEquals($expected, $result);
    }

    public function test_render_handles_duplicate_placeholders()
    {
        $template = '{{name}} owes {{amount}} {{currency}} for invoice {{invoice_number}}. Total: {{amount}} {{currency}}';
        $data = [
            'name' => 'John',
            'amount' => '1,500.00',
            'currency' => 'EUR',
            'invoice_number' => 'INV-001',
        ];

        $result = $this->templateRenderer->render($template, $data);

        $this->assertEquals(
            'John owes 1,500.00 EUR for invoice INV-001. Total: 1,500.00 EUR',
            $result
        );
    }

    public function test_render_handles_numeric_values()
    {
        $template = 'Invoice {{invoice_number}} amount: {{amount}}';
        $data = [
            'invoice_number' => 12345,
            'amount' => 1500.50,
        ];

        $result = $this->templateRenderer->render($template, $data);

        $this->assertEquals('Invoice 12345 amount: 1500.5', $result);
    }

    public function test_render_handles_null_values()
    {
        $template = 'Hello {{name}}! Your company: {{company}}';
        $data = [
            'name' => 'John',
            'company' => null,
        ];

        $result = $this->templateRenderer->render($template, $data);

        $this->assertEquals('Hello John! Your company: ', $result);
    }
}
