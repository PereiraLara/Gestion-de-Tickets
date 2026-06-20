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

/* User/Update.twig */
class __TwigTemplate_0a4df258ee0a5ee12d03385b7f11731e extends Template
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
    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\" onsubmit=\"return F_CheckPswdC(this)\">
        <fieldset>
            <legend> Modification de l'utilisateur ";
        // line 6
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pUserTwig"] ?? null), "get_Login", [], "method", false, false, false, 6), "html", null, true);
        yield " </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Pswd\" class=\"form-label\"> Nouveau mot de passe </label>
                <input type=\"password\" name=\"Pswd\" id=\"Pswd\" maxlength=\"20\" class=\"form-control\" required>
            </div>
            <div class=\"mb-3\">
                <label for=\"PswdC\" class=\"form-label\"> Confirmation </label>
                <input type=\"password\" name=\"PswdC\" id=\"PswdC\" maxlength=\"20\" class=\"form-control\" required>
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Modifier\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listUser'\">
    </form>

    ";
        // line 22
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
        return "User/Update.twig";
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
        return array (  82 => 22,  63 => 6,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br><br>
    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\" onsubmit=\"return F_CheckPswdC(this)\">
        <fieldset>
            <legend> Modification de l'utilisateur {{ pUserTwig.get_Login() }} </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Pswd\" class=\"form-label\"> Nouveau mot de passe </label>
                <input type=\"password\" name=\"Pswd\" id=\"Pswd\" maxlength=\"20\" class=\"form-control\" required>
            </div>
            <div class=\"mb-3\">
                <label for=\"PswdC\" class=\"form-label\"> Confirmation </label>
                <input type=\"password\" name=\"PswdC\" id=\"PswdC\" maxlength=\"20\" class=\"form-control\" required>
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Modifier\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listUser'\">
    </form>

    {% if ErrorMess %} <p> {{ErrorMess}} </p> {% endif %}
{% endblock %}", "User/Update.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\User\\Update.twig");
    }
}
