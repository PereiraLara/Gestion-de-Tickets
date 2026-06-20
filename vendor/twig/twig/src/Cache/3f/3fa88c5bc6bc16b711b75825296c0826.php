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

/* User/Connect.twig */
class __TwigTemplate_64408a67ce32cb6ed0dc2051fa4f631a extends Template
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
        yield " Page de connexion ";
        yield from [];
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_th1(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " PARAMETRES DE CONNEXION ";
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
            <legend> Identifiants </legend>
            <br>
            <label for=\"Login\"> Login </label>
            <input type=\"text\" name=\"Login\" id=\"Login\">
            <br><br>
            <label for=\"Pswd\"> Mot de passe </label>
            <input type=\"password\" name=\"Pswd\" id=\"Pswd\">
            <br>
        </fieldset>
        <br><br>
        <input type=\"submit\" value=\"Valider\">
        <input type=\"reset\" value=\"Annuler\">
    </form>

    <br>
    ";
        // line 23
        if ((($tmp = ($context["ErrorMess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " <p> ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["ErrorMess"] ?? null), "html", null, true);
            yield " </p> ";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "User/Connect.twig";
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
        return array (  102 => 23,  82 => 5,  75 => 4,  64 => 3,  53 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block title %} Page de connexion {% endblock %}
{% block th1 %} PARAMETRES DE CONNEXION {% endblock %}
{% block content %}
    <br><br>
    <form method=\"post\">
        <fieldset>
            <legend> Identifiants </legend>
            <br>
            <label for=\"Login\"> Login </label>
            <input type=\"text\" name=\"Login\" id=\"Login\">
            <br><br>
            <label for=\"Pswd\"> Mot de passe </label>
            <input type=\"password\" name=\"Pswd\" id=\"Pswd\">
            <br>
        </fieldset>
        <br><br>
        <input type=\"submit\" value=\"Valider\">
        <input type=\"reset\" value=\"Annuler\">
    </form>

    <br>
    {% if ErrorMess %} <p> {{ErrorMess}} </p> {% endif %}
{% endblock %}", "User/Connect.twig", "C:\\wamp64\\www\\MVC2526B\\Src\\View\\User\\Connect.twig");
    }
}
