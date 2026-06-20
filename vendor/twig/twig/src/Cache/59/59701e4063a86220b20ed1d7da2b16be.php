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
class __TwigTemplate_03b808806f316b3852d7009f8a274159 extends Template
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
        yield "    </div>
    <br>

    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
        <fieldset>
            <legend> Identifiants </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Login\" class=\"form-label\"> Login </label>
                <input type=\"text\" name=\"Login\" id=\"Login\" maxlength=\"20\" class=\"form-control\" required autofocus>
            </div>
            <div class=\"mb-3\">
                <label for=\"Pswd\" class=\"form-label\"> Mot de passe </label>
                <input type=\"password\" name=\"Pswd\" id=\"Pswd\" maxlength=\"20\" class=\"form-control\" required>
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
    </form>
";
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
        return array (  73 => 10,  67 => 7,  64 => 6,  62 => 5,  58 => 3,  51 => 2,  40 => 1,);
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
    </div>
    <br>

    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
        <fieldset>
            <legend> Identifiants </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Login\" class=\"form-label\"> Login </label>
                <input type=\"text\" name=\"Login\" id=\"Login\" maxlength=\"20\" class=\"form-control\" required autofocus>
            </div>
            <div class=\"mb-3\">
                <label for=\"Pswd\" class=\"form-label\"> Mot de passe </label>
                <input type=\"password\" name=\"Pswd\" id=\"Pswd\" maxlength=\"20\" class=\"form-control\" required>
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
    </form>
{% endblock %}", "User/Connect.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\User\\Connect.twig");
    }
}
