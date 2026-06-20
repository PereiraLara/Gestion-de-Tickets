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

/* Adr/Create.twig */
class __TwigTemplate_84472376816ab5ef23bdcedaa28ff3df extends Template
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
        yield " Création Adresse ";
        yield from [];
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_th1(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " FORMULAIRE DE CREATION D'ADRESSE ";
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
            <legend> Nouvelle adresse </legend>
            <br>
            <label for=\"TBNor\"> No </label>
            <input type=\"text\" name=\"TBNor\" id=\"TBNor\">
            <br><br>
            <label for=\"TBRue\"> Rue </label>
            <input type=\"text\" name=\"TBRue\" id=\"TBRue\">
            <br><br>
            <label for=\"TBCp\"> Code postal </label>
            <input type=\"text\" name=\"TBCp\" id=\"TBCp\">
            <br>
        </fieldset>
        <br><br>
        <input type=\"submit\" value=\"Valider\">
        <input type=\"reset\" value=\"Annuler\">
        <input type=\"hidden\" name=\"Token\" id=\"Token\" value=\"";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["Token"] ?? null), "html", null, true);
        yield "\">
    </form>

    <br>
    ";
        // line 27
        if ((($tmp = ($context["FokCreate"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " <p> Adresse sauvegardée </p> ";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Adr/Create.twig";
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
        return array (  109 => 27,  102 => 23,  82 => 5,  75 => 4,  64 => 3,  53 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block title %} Création Adresse {% endblock %}
{% block th1 %} FORMULAIRE DE CREATION D'ADRESSE {% endblock %}
{% block content %}
    <br><br>
    <form method=\"post\">
        <fieldset>
            <legend> Nouvelle adresse </legend>
            <br>
            <label for=\"TBNor\"> No </label>
            <input type=\"text\" name=\"TBNor\" id=\"TBNor\">
            <br><br>
            <label for=\"TBRue\"> Rue </label>
            <input type=\"text\" name=\"TBRue\" id=\"TBRue\">
            <br><br>
            <label for=\"TBCp\"> Code postal </label>
            <input type=\"text\" name=\"TBCp\" id=\"TBCp\">
            <br>
        </fieldset>
        <br><br>
        <input type=\"submit\" value=\"Valider\">
        <input type=\"reset\" value=\"Annuler\">
        <input type=\"hidden\" name=\"Token\" id=\"Token\" value=\"{{ Token }}\">
    </form>

    <br>
    {% if FokCreate %} <p> Adresse sauvegardée </p> {% endif %}
{% endblock %}", "Adr/Create.twig", "C:\\wamp64\\www\\MVC2526B\\Src\\View\\Adr\\Create.twig");
    }
}
