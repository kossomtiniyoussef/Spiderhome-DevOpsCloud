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

/* @Supla/default/api_docs_oauth2_redirect.html.twig */
class __TwigTemplate_d9ad0f9e79871947c12a49d01ff73131 extends Template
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
        yield "<!doctype html>
<html lang=\"en-US\">
<body onload=\"run()\">
</body>
</html>
<script>
    'use strict';

    function run() {
        var oauth2 = window.opener.swaggerUIRedirectOauth2;
        var sentState = oauth2.state;
        var redirectUrl = oauth2.redirectUrl;
        var isValid, qp, arr;

        if (/code|token|error/.test(window.location.hash)) {
            qp = window.location.hash.substring(1);
        } else {
            qp = location.search.substring(1);
        }

        arr = qp.split(\"&\");
        arr.forEach(function (v, i, _arr) {
            _arr[i] = '\"' + v.replace('=', '\":\"') + '\"';
        });
        qp = qp ? JSON.parse('{' + arr.join() + '}',
            function (key, value) {
                return key === \"\" ? value : decodeURIComponent(value)
            }
        ) : {};

        isValid = qp.state === sentState;

        if ((
            oauth2.auth.schema.get(\"flow\") === \"accessCode\" ||
            oauth2.auth.schema.get(\"flow\") === \"authorizationCode\"
        ) && !oauth2.auth.code) {
            if (!isValid) {
                oauth2.errCb({
                    authId: oauth2.auth.name,
                    source: \"auth\",
                    level: \"warning\",
                    message: \"Authorization may be unsafe, passed state was changed in server Passed state wasn't returned from auth server\"
                });
            }

            if (qp.code) {
                delete oauth2.state;
                oauth2.auth.code = qp.code;
                oauth2.callback({auth: oauth2.auth, redirectUrl: redirectUrl});
            } else {
                let oauthErrorMsg;
                if (qp.error) {
                    oauthErrorMsg = \"[\" + qp.error + \"]: \" +
                        (qp.error_description ? qp.error_description + \". \" : \"no accessCode received from the server. \") +
                        (qp.error_uri ? \"More info: \" + qp.error_uri : \"\");
                }

                oauth2.errCb({
                    authId: oauth2.auth.name,
                    source: \"auth\",
                    level: \"error\",
                    message: oauthErrorMsg || \"[Authorization failed]: no accessCode received from the server\"
                });
            }
        } else {
            oauth2.callback({auth: oauth2.auth, token: qp, isValid: isValid, redirectUrl: redirectUrl});
        }
        window.close();
    }
</script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Supla/default/api_docs_oauth2_redirect.html.twig";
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
        return new Source("", "@Supla/default/api_docs_oauth2_redirect.html.twig", "/var/www/cloud/src/SuplaBundle/Resources/views/default/api_docs_oauth2_redirect.html.twig");
    }
}
