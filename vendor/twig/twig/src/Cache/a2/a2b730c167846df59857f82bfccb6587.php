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

/* Job/Techs.twig */
class __TwigTemplate_15ffd380c76d8a6b0f1870363d3f0936 extends Template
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
    <h4 class=\"text-center\">";
        // line 4
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Titre", [], "method", false, false, false, 4), "html", null, true);
        yield "</h4>
    <br>
    <div class=\"d-flex justify-content-center\">
        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <thead>
            <tr>
                <th> Nom </th>
                <th> Prénom </th>
            </tr>
            </thead>
            <tbody>
            ";
        // line 15
        $context["FhasAssigned"] = false;
        // line 16
        yield "            ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TTechTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentTech"]) {
            // line 17
            yield "                ";
            if (CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pk", [], "method", false, false, false, 17), ($context["TAssignedTechPks"] ?? null))) {
                // line 18
                yield "                    ";
                $context["FhasAssigned"] = true;
                // line 19
                yield "                    <tr>
                        <td> ";
                // line 20
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Nom", [], "method", false, false, false, 20), "html", null, true);
                yield " </td>
                        <td> ";
                // line 21
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pren", [], "method", false, false, false, 21), "html", null, true);
                yield " </td>
                    </tr>
                ";
            }
            // line 24
            yield "            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentTech'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 25
        yield "            ";
        if ((($tmp =  !($context["FhasAssigned"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 26
            yield "                <tr>
                    <td colspan=\"2\" class=\"text-center text-muted\"> Aucun technicien assigné </td>
                </tr>
            ";
        }
        // line 30
        yield "            </tbody>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='readJob?Pk=";
        // line 35
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Pk", [], "method", false, false, false, 35), "html", null, true);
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
        return "Job/Techs.twig";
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
        return array (  123 => 35,  116 => 30,  110 => 26,  107 => 25,  101 => 24,  95 => 21,  91 => 20,  88 => 19,  85 => 18,  82 => 17,  77 => 16,  75 => 15,  61 => 4,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br><br>
    <h4 class=\"text-center\">{{ pJobTwig.get_Titre() }}</h4>
    <br>
    <div class=\"d-flex justify-content-center\">
        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <thead>
            <tr>
                <th> Nom </th>
                <th> Prénom </th>
            </tr>
            </thead>
            <tbody>
            {% set FhasAssigned = false %}
            {% for CurrentTech in TTechTwig %}
                {% if CurrentTech.get_Pk() in TAssignedTechPks %}
                    {% set FhasAssigned = true %}
                    <tr>
                        <td> {{ CurrentTech.get_Nom() }} </td>
                        <td> {{ CurrentTech.get_Pren() }} </td>
                    </tr>
                {% endif %}
            {% endfor %}
            {% if not FhasAssigned %}
                <tr>
                    <td colspan=\"2\" class=\"text-center text-muted\"> Aucun technicien assigné </td>
                </tr>
            {% endif %}
            </tbody>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='readJob?Pk={{ pJobTwig.get_Pk() }}'\">
    </div>
{% endblock %}", "Job/Techs.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Job\\Techs.twig");
    }
}
