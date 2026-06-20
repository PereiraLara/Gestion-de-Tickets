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

/* Fonctions/Read.twig */
class __TwigTemplate_dcab636a12045585533c948ae639aeb2 extends Template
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

        $this->blocks = [
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "Base.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("Base.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 2
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 3
        yield "    <br><br>

    ";
        // line 5
        if (array_key_exists("NbUpdate", $context)) {
            // line 6
            yield "        <p class=\"text-center\"> - Enregistrement mis à jour - </p>
    ";
        }
        // line 8
        yield "
    <div class=\"d-flex justify-content-center\">

        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <tr>
                <th> Description </th>
                <td> ";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pFonctionsTwig"] ?? null), "get_Descr", [], "method", false, false, false, 14), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Niveau </th>
                <td> ";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pFonctionsTwig"] ?? null), "get_Niveau", [], "method", false, false, false, 18), "html", null, true);
        yield " </td>
            </tr>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listFonctions'\">
    </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Fonctions/Read.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  83 => 18,  76 => 14,  68 => 8,  64 => 6,  62 => 5,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br><br>

    {% if NbUpdate is defined %}
        <p class=\"text-center\"> - Enregistrement mis à jour - </p>
    {% endif %}

    <div class=\"d-flex justify-content-center\">

        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <tr>
                <th> Description </th>
                <td> {{ pFonctionsTwig.get_Descr() }} </td>
            </tr>
            <tr>
                <th> Niveau </th>
                <td> {{ pFonctionsTwig.get_Niveau() }} </td>
            </tr>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listFonctions'\">
    </div>
{% endblock %}", "Fonctions/Read.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Fonctions\\Read.twig");
    }
}
