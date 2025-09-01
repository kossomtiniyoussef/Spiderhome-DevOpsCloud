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

/* @Supla/Help/ru/loclisthelp.html.twig */
class __TwigTemplate_7a1953ddf81efdd01a775098ad82cd43 extends Template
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
        yield "<h1>Области</h1>


<p>Для подключения устройств к облаку необходимо ввести идентификатор и пароль области. После этого устройство становится частью области заданной пользователем. Число устройств в области зависит трлько от Вашего желания. Каждая область приписывается к любому <strong>Ключу Доступа</strong> который позволяет определить возможность пользователей управлять областями и входящими в них устпойствами.<br /><br />Области могут использоваться либо блокироваться в любой момент, таким образом все устройства входящие в данную область будут видны или скрыты одновременно.<br /><br /><strong>При изменении пароля области его нужно обновлять во всех устройствах входящих в нее.</strong><br /><br />Подпись области задает ее имя в пользовательских устройствах и может менятся в любое время на сайте. Изменения автоматически синхронизируются в клиентских приложениях на смартфонах и планшетах.<br /><br /><strong>В случае необходимости удаления области, все исполнительные устройства присвоенные к таковой должны быть удалены до этого.</strong><br /><br />

Примеры областей:<br />
- Дом, Офис, Дача<br />
- Спальня, Ванная, Кухня<br />
- Приемная, Техотдел, Бухгалтерия <br />
- Гараж 1, Гараж 2<br /><br /><br /><br /><br />
</p>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/ru/loclisthelp.html.twig";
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
        return new Source("", "@Supla/Help/ru/loclisthelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/ru/loclisthelp.html.twig");
    }
}
