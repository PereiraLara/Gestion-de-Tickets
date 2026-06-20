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

/* Tech/Read.twig */
class __TwigTemplate_d546cf8e099d9eef57f35f95c7a51a7e extends Template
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
        yield "    <br>
    <div class=\"container\" style=\"max-width: 500px;\">
        ";
        // line 5
        if ((($tmp = ($context["ErrorMess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 6
            yield "            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                ";
            // line 7
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["ErrorMess"] ?? null), "html", null, true);
            yield "
            </div>
        ";
        }
        // line 10
        yield "        ";
        if (array_key_exists("NbUpdate", $context)) {
            // line 11
            yield "            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - Enregistrement mis à jour - </p>
            </div>
        ";
        }
        // line 15
        yield "    </div>
    <br>

    <div class=\"d-flex justify-content-center\">

        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <tr>
                <th> Nom </th>
                <td> ";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Nom", [], "method", false, false, false, 23), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Prenom </th>
                <td> ";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Pren", [], "method", false, false, false, 27), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Email </th>
                <td> ";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Email", [], "method", false, false, false, 31), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Actif </th>
                <td>
                    ";
        // line 36
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Actif", [], "method", false, false, false, 36)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 37
            yield "                        <span class=\"badge text-bg-success\">Oui</span>
                    ";
        } else {
            // line 39
            yield "                        <span class=\"badge text-bg-secondary\">Non</span>
                    ";
        }
        // line 41
        yield "                </td>
            </tr>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listTech'\">
        <input type=\"button\" value=\"Fonctions\" class=\"btn btn-assign-light mb-3 mx-2\" onclick=\"window.location.href='listTechFonctions?Pk=";
        // line 48
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Pk", [], "method", false, false, false, 48), "html", null, true);
        yield "'\">
    </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Tech/Read.twig";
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
        return array (  133 => 48,  124 => 41,  120 => 39,  116 => 37,  114 => 36,  106 => 31,  99 => 27,  92 => 23,  82 => 15,  76 => 11,  73 => 10,  67 => 7,  64 => 6,  62 => 5,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br>
    <div class=\"container\" style=\"max-width: 500px;\">
        {% if ErrorMess %}
            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                {{ ErrorMess }}
            </div>
        {% endif %}
        {% if NbUpdate is defined %}
            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - Enregistrement mis à jour - </p>
            </div>
        {% endif %}
    </div>
    <br>

    <div class=\"d-flex justify-content-center\">

        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <tr>
                <th> Nom </th>
                <td> {{ pTechTwig.get_Nom() }} </td>
            </tr>
            <tr>
                <th> Prenom </th>
                <td> {{ pTechTwig.get_Pren() }} </td>
            </tr>
            <tr>
                <th> Email </th>
                <td> {{ pTechTwig.get_Email() }} </td>
            </tr>
            <tr>
                <th> Actif </th>
                <td>
                    {% if pTechTwig.get_Actif() %}
                        <span class=\"badge text-bg-success\">Oui</span>
                    {% else %}
                        <span class=\"badge text-bg-secondary\">Non</span>
                    {% endif %}
                </td>
            </tr>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listTech'\">
        <input type=\"button\" value=\"Fonctions\" class=\"btn btn-assign-light mb-3 mx-2\" onclick=\"window.location.href='listTechFonctions?Pk={{ pTechTwig.get_Pk() }}'\">
    </div>
{% endblock %}", "Tech/Read.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Tech\\Read.twig");
    }
}
