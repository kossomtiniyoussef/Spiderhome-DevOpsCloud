<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @Supla/Help/en/aidlisthelp.html.twig */
class __TwigTemplate_732c5d1f7e59f4734fee87a8fc8f39e4 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<h1>Access Identifier</h1>

<p><strong>Access Identifier</strong> is kind of a key enabling access to the system through client devices (smartphones/tablets). <br /><br />The User working on a particular identifier will have access to all of the assigned locations being active at a given moment and consequently to all the I/O Devices working within this location. You can create identifiers for individual Users or the whole group. Provide a caption for each identifier for easy and clear identification, for example: “Kids”, “Parents”, “Employees”, “Board”, “John Smith”. . <br /><br /><strong>A changed password must be entered in all the client’s devices working on the modified access identifier. </strong><br /><br />Disabled Access Identifier will immediately result in having all the devices connected to the system through this identifier disabled as well. A disabled identifier can be activated back again any time you want.<br /><br />
Location being either assigned to or removed from an Access Identifier, as well as any settings changes, will automatically influence client’s application content and settings installed on their smartphones and tablets.<br /><br /><br /><br /></p>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/en/aidlisthelp.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@Supla/Help/en/aidlisthelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/en/aidlisthelp.html.twig");
    }
}
