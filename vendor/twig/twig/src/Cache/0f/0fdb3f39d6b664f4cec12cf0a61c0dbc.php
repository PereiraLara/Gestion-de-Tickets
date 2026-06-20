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

/* Fonctions/List.twig */
class __TwigTemplate_53ac3c2f9778efdc88e973f9f2cafdaa extends Template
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
        <button type=\"button\" class=\"standardButton btn-create\" onclick=\"window.location.href='createFonctions'\">Créer</button>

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
            yield "            <div class=\"alert alert-success py-1 px-2 small text-center\" role=\"alert\">
                - ";
            // line 14
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["NbDelete"] ?? null), "html", null, true);
            yield " enregistrement supprimé -
            </div>
        ";
        }
        // line 17
        yield "    </div>
    <br>

    <table class=\"table table-striped table-hover align-middle\">
        <thead>
        <tr>
            <th> Description </th>
            <th> Niveau </th>
            <th class=\"text-center\"> Actions </th>
        </tr>
        </thead>
        <tbody>
        ";
        // line 29
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TFonctionsTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentFonction"]) {
            // line 30
            yield "            <tr onclick=\"window.location.href='readFonctions?Pk=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentFonction"], "get_Pk", [], "method", false, false, false, 30), "html", null, true);
            yield "'\" style=\"cursor: pointer;\">
                <td> ";
            // line 31
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentFonction"], "get_Descr", [], "method", false, false, false, 31), "html", null, true);
            yield " </td>
                <td> ";
            // line 32
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentFonction"], "get_Niveau", [], "method", false, false, false, 32), "html", null, true);
            yield " </td>
                <td class=\"text-center\">
                    <button type=\"button\" class=\"standardButton btn-edit\" onclick=\"event.stopPropagation(); window.location.href='updateFonctions?Pk=";
            // line 34
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentFonction"], "get_Pk", [], "method", false, false, false, 34), "html", null, true);
            yield "'\">Modifier</button>
                    <button type=\"button\" class=\"standardButton btn-delete\" onclick=\"event.stopPropagation(); window.location.href='deleteFonctions?Pk=";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentFonction"], "get_Pk", [], "method", false, false, false, 35), "html", null, true);
            yield "'\">Supprimer</button>
                </td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentFonction'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 39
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
        return "Fonctions/List.twig";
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
        return array (  133 => 39,  123 => 35,  119 => 34,  114 => 32,  110 => 31,  105 => 30,  101 => 29,  87 => 17,  81 => 14,  78 => 13,  75 => 12,  69 => 9,  66 => 8,  64 => 7,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br>
        <button type=\"button\" class=\"standardButton btn-create\" onclick=\"window.location.href='createFonctions'\">Créer</button>

    <div class=\"container\" style=\"max-width: 500px;\">
        {% if ErrorMess %}
            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                {{ ErrorMess }}
            </div>
        {% endif %}
        {% if NbDelete is defined %}
            <div class=\"alert alert-success py-1 px-2 small text-center\" role=\"alert\">
                - {{ NbDelete }} enregistrement supprimé -
            </div>
        {% endif %}
    </div>
    <br>

    <table class=\"table table-striped table-hover align-middle\">
        <thead>
        <tr>
            <th> Description </th>
            <th> Niveau </th>
            <th class=\"text-center\"> Actions </th>
        </tr>
        </thead>
        <tbody>
        {% for CurrentFonction in TFonctionsTwig %}
            <tr onclick=\"window.location.href='readFonctions?Pk={{ CurrentFonction.get_Pk() }}'\" style=\"cursor: pointer;\">
                <td> {{ CurrentFonction.get_Descr() }} </td>
                <td> {{ CurrentFonction.get_Niveau() }} </td>
                <td class=\"text-center\">
                    <button type=\"button\" class=\"standardButton btn-edit\" onclick=\"event.stopPropagation(); window.location.href='updateFonctions?Pk={{ CurrentFonction.get_Pk() }}'\">Modifier</button>
                    <button type=\"button\" class=\"standardButton btn-delete\" onclick=\"event.stopPropagation(); window.location.href='deleteFonctions?Pk={{ CurrentFonction.get_Pk() }}'\">Supprimer</button>
                </td>
            </tr>
        {% endfor %}
        </tbody>
    </table>
    <br><br>
{% endblock %}", "Fonctions/List.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Fonctions\\List.twig");
    }
}
