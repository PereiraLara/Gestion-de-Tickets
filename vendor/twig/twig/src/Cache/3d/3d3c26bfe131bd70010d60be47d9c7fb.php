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

/* Adr/List.twig */
class __TwigTemplate_876415d387270f27518075f9b71234e0 extends Template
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
            'title' => [$this, 'block_title'],
            'th1' => [$this, 'block_th1'],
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
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " Récapitulatif Adresses";
        yield from [];
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_th1(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " LISTING des ADRESSES ";
        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 5
        yield "
<br>
<table class=\"table table-striped\">
<tr>
    <th> No </th>
    <th>   |   </th>
    <th> Rue </th>
    <th>   |   </th>
    <th> CP </th>
</tr>

";
        // line 16
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TAdrTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentAdr"]) {
            // line 17
            yield "    <tr>
        <td> ";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentAdr"], "get_Nor", [], "method", false, false, false, 18), "html", null, true);
            yield " </td>
        <td>   |   </td>
        <td>  ";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentAdr"], "get_Rue", [], "method", false, false, false, 20));
            yield " </td>
        <td>   |   </td>
        <td>  ";
            // line 22
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentAdr"], "Cp", [], "any", false, false, false, 22), "html", null, true);
            yield " </td>
        <td>   |   </td>
        <td> <a href=\"?Ctrl=adr&Act=read&Pk=";
            // line 24
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentAdr"], "get_Pk", [], "method", false, false, false, 24), "html", null, true);
            yield "\"> Détail </a> </td>
        <td> <a href=\"?Ctrl=adr&Act=update&Pk=";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentAdr"], "get_Pk", [], "method", false, false, false, 25), "html", null, true);
            yield "\"> Modifier </a> </td>
        <td> <a href=\"?Ctrl=adr&Act=delete&Pk=";
            // line 26
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentAdr"], "get_Pk", [], "method", false, false, false, 26), "html", null, true);
            yield "\"> Supprimer </a> </td>
    </tr>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentAdr'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 29
        yield "</table>
<br><br>
    ";
        // line 31
        if (array_key_exists("NbDelete", $context)) {
            // line 32
            yield "        <p> - ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["NbDelete"] ?? null), "html", null, true);
            yield " enregistrement supprimé - </p>
    ";
        }
        // line 34
        yield "
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Adr/List.twig";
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
        return array (  146 => 34,  140 => 32,  138 => 31,  134 => 29,  125 => 26,  121 => 25,  117 => 24,  112 => 22,  107 => 20,  102 => 18,  99 => 17,  95 => 16,  82 => 5,  75 => 4,  64 => 3,  53 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block title %} Récapitulatif Adresses{% endblock %}
{% block th1 %} LISTING des ADRESSES {% endblock %}
{% block content %}

<br>
<table class=\"table table-striped\">
<tr>
    <th> No </th>
    <th>   |   </th>
    <th> Rue </th>
    <th>   |   </th>
    <th> CP </th>
</tr>

{% for CurrentAdr in TAdrTwig %}
    <tr>
        <td> {{ CurrentAdr.get_Nor() }} </td>
        <td>   |   </td>
        <td>  {{ CurrentAdr.get_Rue()|e }} </td>
        <td>   |   </td>
        <td>  {{ CurrentAdr.Cp }} </td>
        <td>   |   </td>
        <td> <a href=\"?Ctrl=adr&Act=read&Pk={{ CurrentAdr.get_Pk() }}\"> Détail </a> </td>
        <td> <a href=\"?Ctrl=adr&Act=update&Pk={{ CurrentAdr.get_Pk() }}\"> Modifier </a> </td>
        <td> <a href=\"?Ctrl=adr&Act=delete&Pk={{ CurrentAdr.get_Pk() }}\"> Supprimer </a> </td>
    </tr>
{% endfor %}
</table>
<br><br>
    {% if NbDelete is defined %}
        <p> - {{ NbDelete }} enregistrement supprimé - </p>
    {% endif %}

{% endblock %}", "Adr/List.twig", "C:\\wamp64\\www\\MVC2526B\\Src\\View\\Adr\\List.twig");
    }
}
