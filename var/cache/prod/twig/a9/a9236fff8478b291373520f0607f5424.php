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

/* @Supla/Help/ru/aidlisthelp.html.twig */
class __TwigTemplate_6ff902e85c51650f5ddf6514dc3d2ba3 extends Template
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
        yield "<h1>Ключ Доступа</h1>

<p><strong>Ключ Доступа</strong> управляет правами доступа к ситеме для клиентских устпойств (смартфонов/планшетов). <br /><br />Пользователь вошедший с конкретным ключем получает доступ к приписанным ему областям и сответственно ко всем входящим в эти области устройства. Вы можете создать ключи для отдельныхтпользователей или группы пользователей. Используйте подписывание Ключей для более легкого использования, например for example: “Дети”, “Родители”, “Работники”, “Я сам”. . <br /><br /><strong>При смене пароля не забудьте изменитьтеготв настройках клиентских устройств испоьлзующих такой Ключ. </strong><br /><br />Отключенный Ключ Доступа мгновенно отключает и все устройства подключенные через него. Отключенный Ключ можнотзадействовать обрвтнотв любой моментивремени.<br /><br />
Области приписанные или отключенные от Ключа Доступа, как и другие изменения настроек, автоматически изменяют содержание пользовательского интерфейса клиентских программ.<br /><br /><br /><br /></p>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/Help/ru/aidlisthelp.html.twig";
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
        return new Source("", "@Supla/Help/ru/aidlisthelp.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/Help/ru/aidlisthelp.html.twig");
    }
}
