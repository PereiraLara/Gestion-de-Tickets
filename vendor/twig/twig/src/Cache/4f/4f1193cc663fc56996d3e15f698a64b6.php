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

/* Adr/Update.twig */
class __TwigTemplate_66f54c09cea71245e8b834864e2b6bec extends Template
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
        yield " Mise à jour Adresse ";
        yield from [];
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_th1(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " MODIFICATION DE L'ADRESSE ";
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
        yield "    <br><br>
    <form method=\"post\">
        <fieldset>
            <legend> Adresse </legend>
            <br>
            <label for=\"TBNor\"> No </label>
            <input type=\"text\" name=\"TBNor\" id=\"TBNor\" value=\"";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pAdrTwig"] ?? null), "get_Nor", [], "method", false, false, false, 11), "html", null, true);
        yield "\">
            <br><br>
            <label for=\"TBRue\"> Rue </label>
            <input type=\"text\" name=\"TBRue\" id=\"TBRue\" value=\"";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pAdrTwig"] ?? null), "get_Rue", [], "method", false, false, false, 14), "html", null, true);
        yield "\">
            <br><br>
            <label for=\"TBCp\"> Code postal </label>
            <input type=\"text\" name=\"TBCp\" id=\"TBCp\" value=\"";
        // line 17
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pAdrTwig"] ?? null), "Cp", [], "any", false, false, false, 17), "html", null, true);
        yield "\">
            <br>
        </fieldset>
        <br><br>
        <input type=\"submit\" value=\"Modifier\">
        <!-- input type=\"reset\" value=\"Annuler\" -->
    </form>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Adr/Update.twig";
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
        return array (  102 => 17,  96 => 14,  90 => 11,  82 => 5,  75 => 4,  64 => 3,  53 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block title %} Mise à jour Adresse {% endblock %}
{% block th1 %} MODIFICATION DE L'ADRESSE {% endblock %}
{% block content %}
    <br><br>
    <form method=\"post\">
        <fieldset>
            <legend> Adresse </legend>
            <br>
            <label for=\"TBNor\"> No </label>
            <input type=\"text\" name=\"TBNor\" id=\"TBNor\" value=\"{{ pAdrTwig.get_Nor() }}\">
            <br><br>
            <label for=\"TBRue\"> Rue </label>
            <input type=\"text\" name=\"TBRue\" id=\"TBRue\" value=\"{{ pAdrTwig.get_Rue() }}\">
            <br><br>
            <label for=\"TBCp\"> Code postal </label>
            <input type=\"text\" name=\"TBCp\" id=\"TBCp\" value=\"{{ pAdrTwig.Cp }}\">
            <br>
        </fieldset>
        <br><br>
        <input type=\"submit\" value=\"Modifier\">
        <!-- input type=\"reset\" value=\"Annuler\" -->
    </form>

{% endblock %}", "Adr/Update.twig", "C:\\wamp64\\www\\MVC2526B\\Src\\View\\Adr\\Update.twig");
    }
}
