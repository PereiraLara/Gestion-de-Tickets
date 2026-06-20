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

/* User/Create.twig */
class __TwigTemplate_bfa32794218f15607c5ba427f0cf3d23 extends Template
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
        yield "        ";
        if ((($tmp = ($context["FokCreate"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 11
            yield "            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - Utilisateur créé - </p>
            </div>
        ";
        }
        // line 15
        yield "    </div>
    <br>

    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\" onsubmit=\"return F_CheckPswdC(this)\">
        <fieldset>
            <legend> Nouveau Utilisateur </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Login\" class=\"form-label\"> Login </label>
                <input type=\"text\" name=\"Login\" id=\"Login\" maxlength=\"20\" class=\"form-control\" required autofocus
                       autocomplete=\"off\"
                       onmouseover=\"F_Bcol(this, ' ')\" onmouseleave=\"F_Bcol(this, '')\">
            </div>
            <div class=\"mb-3\">
                <label for=\"Pswd\" class=\"form-label\"> Password </label>
                <input type=\"password\" name=\"Pswd\" id=\"Pswd\" maxlength=\"20\" class=\"form-control\" required
                       autocomplete=\"new-password\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"PswdC\" class=\"form-label\"> Password Confirmation </label>
                <input type=\"password\" name=\"PswdC\" id=\"PswdC\" maxlength=\"20\" class=\"form-control\" required>
            </div>
            <div class=\"mb-3\">
                <label for=\"Statut\" class=\"form-label\"> Statut </label>
                <select class=\"form-select\" name=\"Statut\" id=\"Statut\">
                    <option value=\"admin\">Administrateur</option>
                    <option value=\"user\" selected>Utilisateur</option>
                </select>
            </div>
            <div class=\"mb-3 form-check\">
                <input type=\"checkbox\" name=\"Actif\" id=\"Actif\" class=\"form-check-input\" checked>
                <label for=\"Actif\" class=\"form-check-label\"> Actif ? </label>
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listUser'\">
    </form>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "User/Create.twig";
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
        return array (  82 => 15,  76 => 11,  73 => 10,  67 => 7,  64 => 6,  62 => 5,  58 => 3,  51 => 2,  40 => 1,);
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
        {% if FokCreate %}
            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - Utilisateur créé - </p>
            </div>
        {% endif %}
    </div>
    <br>

    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\" onsubmit=\"return F_CheckPswdC(this)\">
        <fieldset>
            <legend> Nouveau Utilisateur </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Login\" class=\"form-label\"> Login </label>
                <input type=\"text\" name=\"Login\" id=\"Login\" maxlength=\"20\" class=\"form-control\" required autofocus
                       autocomplete=\"off\"
                       onmouseover=\"F_Bcol(this, ' ')\" onmouseleave=\"F_Bcol(this, '')\">
            </div>
            <div class=\"mb-3\">
                <label for=\"Pswd\" class=\"form-label\"> Password </label>
                <input type=\"password\" name=\"Pswd\" id=\"Pswd\" maxlength=\"20\" class=\"form-control\" required
                       autocomplete=\"new-password\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"PswdC\" class=\"form-label\"> Password Confirmation </label>
                <input type=\"password\" name=\"PswdC\" id=\"PswdC\" maxlength=\"20\" class=\"form-control\" required>
            </div>
            <div class=\"mb-3\">
                <label for=\"Statut\" class=\"form-label\"> Statut </label>
                <select class=\"form-select\" name=\"Statut\" id=\"Statut\">
                    <option value=\"admin\">Administrateur</option>
                    <option value=\"user\" selected>Utilisateur</option>
                </select>
            </div>
            <div class=\"mb-3 form-check\">
                <input type=\"checkbox\" name=\"Actif\" id=\"Actif\" class=\"form-check-input\" checked>
                <label for=\"Actif\" class=\"form-check-label\"> Actif ? </label>
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listUser'\">
    </form>
{% endblock %}", "User/Create.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\User\\Create.twig");
    }
}
