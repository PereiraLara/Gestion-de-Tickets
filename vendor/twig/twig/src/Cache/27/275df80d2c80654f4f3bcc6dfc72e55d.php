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

/* Projet/Read.twig */
class __TwigTemplate_3b0f58d16e5d5f592543ce97e9a68a31 extends Template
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

    <div class=\"container\" style=\"max-width: 500px;\">
        ";
        // line 6
        if (array_key_exists("NbUpdate", $context)) {
            // line 7
            yield "            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - Enregistrement mis à jour -  </p>
            </div>
        ";
        }
        // line 11
        yield "    </div>

    <div class=\"d-flex justify-content-center\">

        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <tr>
                <th> Identifiant </th>
                <td> ";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_Ident", [], "method", false, false, false, 18), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Description </th>
                <td> ";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_Descr", [], "method", false, false, false, 22), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Date Début </th>
                <td> ";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_Dstart", [], "method", false, false, false, 26), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Date Clôture Estimée </th>
                <td> ";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_DClotEst", [], "method", false, false, false, 30), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Budget </th>
                <td> ";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_Budget", [], "method", false, false, false, 34), "html", null, true);
        yield " € </td>
            </tr>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listProjet'\">
    </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Projet/Read.twig";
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
        return array (  108 => 34,  101 => 30,  94 => 26,  87 => 22,  80 => 18,  71 => 11,  65 => 7,  63 => 6,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br><br>

    <div class=\"container\" style=\"max-width: 500px;\">
        {% if NbUpdate is defined %}
            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - Enregistrement mis à jour -  </p>
            </div>
        {% endif %}
    </div>

    <div class=\"d-flex justify-content-center\">

        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <tr>
                <th> Identifiant </th>
                <td> {{ pProjetTwig.get_Ident() }} </td>
            </tr>
            <tr>
                <th> Description </th>
                <td> {{ pProjetTwig.get_Descr() }} </td>
            </tr>
            <tr>
                <th> Date Début </th>
                <td> {{ pProjetTwig.get_Dstart() }} </td>
            </tr>
            <tr>
                <th> Date Clôture Estimée </th>
                <td> {{ pProjetTwig.get_DClotEst() }} </td>
            </tr>
            <tr>
                <th> Budget </th>
                <td> {{ pProjetTwig.get_Budget() }} € </td>
            </tr>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listProjet'\">
    </div>
{% endblock %}", "Projet/Read.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Projet\\Read.twig");
    }
}
