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

/* Tech/List.twig */
class __TwigTemplate_664bb53815cc8520e557ccf2d4d5a515 extends Template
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
    <button type=\"button\" class=\"standardButton btn-create\" onclick=\"window.location.href='createTech'\">Créer</button>
    <button type=\"button\" class=\"standardButton btn-assign w-150px\" onclick=\"window.location.href='assignFonctions'\">Affectations</button>

    <div class=\"container\" style=\"max-width: 500px;\">
        ";
        // line 8
        if ((($tmp = ($context["ErrorMess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 9
            yield "            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                ";
            // line 10
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["ErrorMess"] ?? null), "html", null, true);
            yield "
            </div>
        ";
        }
        // line 13
        yield "        ";
        if (array_key_exists("NbDelete", $context)) {
            // line 14
            yield "            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - ";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["NbDelete"] ?? null), "html", null, true);
            yield " enregistrement supprimé - </p>
            </div>
        ";
        }
        // line 18
        yield "    </div>
    <br>

    <table class=\"table table-striped table-hover align-middle\">
        <thead>
        <tr>
            <th> Nom </th>
            <th> Prenom </th>
            <th> Email </th>
            <th> Actif </th>
            <th class=\"text-center\"> Actions </th>
        </tr>
        </thead>
        <tbody>
        ";
        // line 32
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TTechTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentTech"]) {
            // line 33
            yield "            <tr onclick=\"window.location.href='readTech?Pk=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pk", [], "method", false, false, false, 33), "html", null, true);
            yield "'\" style=\"cursor: pointer;\">
                <td> ";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Nom", [], "method", false, false, false, 34), "html", null, true);
            yield " </td>
                <td> ";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pren", [], "method", false, false, false, 35), "html", null, true);
            yield " </td>
                <td> ";
            // line 36
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Email", [], "method", false, false, false, 36), "html", null, true);
            yield " </td>
                <td>
                    ";
            // line 38
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Actif", [], "method", false, false, false, 38)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 39
                yield "                        <span class=\"badge text-bg-success\">Oui</span>
                    ";
            } else {
                // line 41
                yield "                        <span class=\"badge text-bg-secondary\">Non</span>
                    ";
            }
            // line 43
            yield "                </td>
                <td class=\"text-center\">
                    <button type=\"button\" class=\"standardButton btn-edit\" onclick=\"event.stopPropagation(); window.location.href='updateTech?Pk=";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pk", [], "method", false, false, false, 45), "html", null, true);
            yield "'\">Modifier</button>
                    <button type=\"button\" class=\"standardButton btn-delete\" onclick=\"event.stopPropagation(); window.location.href='deleteTech?Pk=";
            // line 46
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pk", [], "method", false, false, false, 46), "html", null, true);
            yield "'\">Supprimer</button>
                </td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentTech'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 50
        yield "        </tbody>
    </table>
    <br><br>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Tech/List.twig";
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
        return array (  154 => 50,  144 => 46,  140 => 45,  136 => 43,  132 => 41,  128 => 39,  126 => 38,  121 => 36,  117 => 35,  113 => 34,  108 => 33,  104 => 32,  88 => 18,  82 => 15,  79 => 14,  76 => 13,  70 => 10,  67 => 9,  65 => 8,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br>
    <button type=\"button\" class=\"standardButton btn-create\" onclick=\"window.location.href='createTech'\">Créer</button>
    <button type=\"button\" class=\"standardButton btn-assign w-150px\" onclick=\"window.location.href='assignFonctions'\">Affectations</button>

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
            <th> Nom </th>
            <th> Prenom </th>
            <th> Email </th>
            <th> Actif </th>
            <th class=\"text-center\"> Actions </th>
        </tr>
        </thead>
        <tbody>
        {% for CurrentTech in TTechTwig %}
            <tr onclick=\"window.location.href='readTech?Pk={{ CurrentTech.get_Pk() }}'\" style=\"cursor: pointer;\">
                <td> {{ CurrentTech.get_Nom() }} </td>
                <td> {{ CurrentTech.get_Pren() }} </td>
                <td> {{ CurrentTech.get_Email() }} </td>
                <td>
                    {% if CurrentTech.get_Actif() %}
                        <span class=\"badge text-bg-success\">Oui</span>
                    {% else %}
                        <span class=\"badge text-bg-secondary\">Non</span>
                    {% endif %}
                </td>
                <td class=\"text-center\">
                    <button type=\"button\" class=\"standardButton btn-edit\" onclick=\"event.stopPropagation(); window.location.href='updateTech?Pk={{ CurrentTech.get_Pk() }}'\">Modifier</button>
                    <button type=\"button\" class=\"standardButton btn-delete\" onclick=\"event.stopPropagation(); window.location.href='deleteTech?Pk={{ CurrentTech.get_Pk() }}'\">Supprimer</button>
                </td>
            </tr>
        {% endfor %}
        </tbody>
    </table>
    <br><br>

{% endblock %}", "Tech/List.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Tech\\List.twig");
    }
}
