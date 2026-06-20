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

/* Projet/List.twig */
class __TwigTemplate_11b33f598637571c99335e1a372e58b7 extends Template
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
    <button type=\"button\" class=\"standardButton btn-create\" onclick=\"window.location.href='createProjet'\">Créer</button>

    <div class=\"container\" style=\"max-width: 500px;\">
        ";
        // line 7
        if ((($tmp = ($context["ErrorMess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 8
            yield "            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                ";
            // line 9
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["ErrorMess"] ?? null), "html", null, true);
            yield "
            </div>
        ";
        }
        // line 12
        yield "        ";
        if (array_key_exists("NbDelete", $context)) {
            // line 13
            yield "            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - ";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["NbDelete"] ?? null), "html", null, true);
            yield " enregistrement supprimé - </p>
            </div>
        ";
        }
        // line 17
        yield "    </div>
    <br>

    <table class=\"table table-striped table-hover align-middle\">
        <thead>
        <tr>
            <th> Identifiant </th>
            <th> Date début </th>
            <th> Date clôture </th>
            <th> Budget </th>
            <th class=\"text-center\"> Actions </th>
        </tr>
        </thead>
        <tbody>
        ";
        // line 31
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TProjetTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentProjet"]) {
            // line 32
            yield "            <tr onclick=\"window.location.href='readProjet?Pk=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Pk", [], "method", false, false, false, 32), "html", null, true);
            yield "'\" style=\"cursor: pointer;\">
                <td> ";
            // line 33
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Ident", [], "method", false, false, false, 33), "html", null, true);
            yield " </td>
                <td> ";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Dstart", [], "method", false, false, false, 34), "html", null, true);
            yield " </td>
                <td> ";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_DClotEst", [], "method", false, false, false, 35), "html", null, true);
            yield " </td>
                <td> ";
            // line 36
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Budget", [], "method", false, false, false, 36), "html", null, true);
            yield " € </td>
                <td class=\"text-center\">
                    <button type=\"button\" class=\"standardButton btn-edit\" onclick=\"event.stopPropagation(); window.location.href='updateProjet?Pk=";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Pk", [], "method", false, false, false, 38), "html", null, true);
            yield "'\">Modifier</button>
                    <button type=\"button\" class=\"standardButton btn-delete\" onclick=\"event.stopPropagation(); window.location.href='deleteProjet?Pk=";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Pk", [], "method", false, false, false, 39), "html", null, true);
            yield "'\">Supprimer</button>
                </td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentProjet'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 43
        yield "        </tbody>
    </table>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Projet/List.twig";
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
        return array (  143 => 43,  133 => 39,  129 => 38,  124 => 36,  120 => 35,  116 => 34,  112 => 33,  107 => 32,  103 => 31,  87 => 17,  81 => 14,  78 => 13,  75 => 12,  69 => 9,  66 => 8,  64 => 7,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br>
    <button type=\"button\" class=\"standardButton btn-create\" onclick=\"window.location.href='createProjet'\">Créer</button>

    <div class=\"container\" style=\"max-width: 500px;\">
        {% if ErrorMess %}
            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                {{ ErrorMess }}
            </div>
        {% endif %}
        {% if  NbDelete is defined %}
            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - {{ NbDelete }} enregistrement supprimé - </p>
            </div>
        {% endif %}
    </div>
    <br>

    <table class=\"table table-striped table-hover align-middle\">
        <thead>
        <tr>
            <th> Identifiant </th>
            <th> Date début </th>
            <th> Date clôture </th>
            <th> Budget </th>
            <th class=\"text-center\"> Actions </th>
        </tr>
        </thead>
        <tbody>
        {% for CurrentProjet in TProjetTwig %}
            <tr onclick=\"window.location.href='readProjet?Pk={{ CurrentProjet.get_Pk() }}'\" style=\"cursor: pointer;\">
                <td> {{ CurrentProjet.get_Ident() }} </td>
                <td> {{ CurrentProjet.get_Dstart() }} </td>
                <td> {{ CurrentProjet.get_DClotEst() }} </td>
                <td> {{ CurrentProjet.get_Budget() }} € </td>
                <td class=\"text-center\">
                    <button type=\"button\" class=\"standardButton btn-edit\" onclick=\"event.stopPropagation(); window.location.href='updateProjet?Pk={{ CurrentProjet.get_Pk() }}'\">Modifier</button>
                    <button type=\"button\" class=\"standardButton btn-delete\" onclick=\"event.stopPropagation(); window.location.href='deleteProjet?Pk={{ CurrentProjet.get_Pk() }}'\">Supprimer</button>
                </td>
            </tr>
        {% endfor %}
        </tbody>
    </table>

{% endblock %}", "Projet/List.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Projet\\List.twig");
    }
}
