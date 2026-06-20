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

/* Adr/Read.twig */
class __TwigTemplate_ff1c483a7c8fce269c0cef215955957c extends Template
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
        yield " Adresse - Détail ";
        yield from [];
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_th1(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " Détails de l'adresse ";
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
        yield "<br>
<table>
    <tr>
        <td> No : </td>
        <td>  ";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pAdrTwig"] ?? null), "get_Nor", [], "method", false, false, false, 9), "html", null, true);
        yield "  </td>
    </tr>
    <tr>
        <td> Rue : </td>
        <td>  ";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pAdrTwig"] ?? null), "get_Rue", [], "method", false, false, false, 13), "html", null, true);
        yield " </td>
    </tr>
    <tr>
        <td> CP : </td>
        <td> ";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pAdrTwig"] ?? null), "Cp", [], "any", false, false, false, 17), "html", null, true);
        yield "   </td>
    </tr>
</table>
<br><br>
    ";
        // line 21
        if (array_key_exists("NbUpdate", $context)) {
            // line 22
            yield "        <p> - ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["NbUpdate"] ?? null), "html", null, true);
            yield " enregistrement mis à jour - </p>
    ";
        }
        // line 24
        yield "

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Adr/Read.twig";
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
        return array (  117 => 24,  111 => 22,  109 => 21,  102 => 17,  95 => 13,  88 => 9,  82 => 5,  75 => 4,  64 => 3,  53 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block title %} Adresse - Détail {% endblock %}
{% block th1 %} Détails de l'adresse {% endblock %}
{% block content %}
<br>
<table>
    <tr>
        <td> No : </td>
        <td>  {{ pAdrTwig.get_Nor() }}  </td>
    </tr>
    <tr>
        <td> Rue : </td>
        <td>  {{ pAdrTwig.get_Rue() }} </td>
    </tr>
    <tr>
        <td> CP : </td>
        <td> {{ pAdrTwig.Cp }}   </td>
    </tr>
</table>
<br><br>
    {% if NbUpdate is defined %}
        <p> - {{ NbUpdate }} enregistrement mis à jour - </p>
    {% endif %}


{% endblock %}", "Adr/Read.twig", "C:\\wamp64\\www\\MVC2526B\\Src\\View\\Adr\\Read.twig");
    }
}
