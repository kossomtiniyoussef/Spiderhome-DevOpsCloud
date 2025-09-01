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

/* @web/index.php */
class __TwigTemplate_75477463ee6ede7f59699c19838a3ee9 extends Template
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
        yield "<?php

use Symfony\\Component\\HttpFoundation\\Request;

require __DIR__ . '/../app/autoload.php';

defined('APPLICATION_ENV') || define('APPLICATION_ENV', (getenv('APPLICATION_ENV') ?: 'prod'));

ini_set('log_errors', 1);
ini_set('error_log', AppKernel::VAR_PATH . '/logs/php_error.log');

\$kernel = new AppKernel(APPLICATION_ENV, APPLICATION_ENV === 'dev');
if (APPLICATION_ENV === 'dev') {
    Symfony\\Component\\ErrorHandler\\Debug::enable();
    umask(0000);
}

\$trustedProxies = array_filter(array_map('trim', explode(',', getenv('TRUSTED_PROXIES', true) ?: '172.18.0.0/27, 192.168.0.0/16')));
if (\$trustedProxies) {
    Request::setTrustedProxies(array_values(\$trustedProxies), Request::HEADER_FORWARDED | Request::HEADER_X_FORWARDED_FOR);
}

\$request = Request::createFromGlobals();
\$response = \$kernel->handle(\$request);
\$response->send();
\$kernel->terminate(\$request, \$response);
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@web/index.php";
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
        return new Source("", "@web/index.php", "/var/www/cloud/web/index.php");
    }
}
