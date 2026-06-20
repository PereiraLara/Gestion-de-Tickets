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

/* Projet/Update.twig */
class __TwigTemplate_82d873d3fc24536ad8cb791f4c98066e extends Template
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
            <legend> Modification projet : ";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_Ident", [], "method", false, false, false, 15), "html", null, true);
        yield " </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Ident\" class=\"form-label\"> Identifiant *</label>
                <input type=\"text\" name=\"Ident\" id=\"Ident\" maxlength=\"20\" class=\"form-control\" required
                       value=\"";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_Ident", [], "method", false, false, false, 20), "html", null, true);
        yield "\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Descr\" class=\"form-label\"> Description *</label>
                <input type=\"text\" name=\"Descr\" id=\"Descr\" maxlength=\"20\" class=\"form-control\" required
                       value=\"";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_Descr", [], "method", false, false, false, 26), "html", null, true);
        yield "\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Dstart\" class=\"form-label\"> Date Début *</label>
                <input type=\"date\" name=\"Dstart\" id=\"Dstart\" class=\"form-control\" required
                       value=\"";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_Dstart", [], "method", false, false, false, 32), "html", null, true);
        yield "\"
                       max=\"";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_DClotEst", [], "method", false, false, false, 33), "html", null, true);
        yield "\"
                       onchange=\"document.getElementById('DClotEst').min = this.value\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"DClotEst\" class=\"form-label\"> Date Clôture Estimée *</label>
                <input type=\"date\" name=\"DClotEst\" id=\"DClotEst\" class=\"form-control\" required
                       value=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_DClotEst", [], "method", false, false, false, 40), "html", null, true);
        yield "\"
                       min=\"";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_Dstart", [], "method", false, false, false, 41), "html", null, true);
        yield "\"
                       onchange=\"document.getElementById('Dstart').max = this.value\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Budget\" class=\"form-label\"> Budget *</label>
                <input type=\"number\" min=\"0\" step=\"0.01\" name=\"Budget\" id=\"Budget\" class=\"form-control\" required
                       value=\"";
        // line 48
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pProjetTwig"] ?? null), "get_Budget", [], "method", false, false, false, 48), "html", null, true);
        yield "\"
                >
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listProjet'\">
    </form>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Projet/Update.twig";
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
        return array (  134 => 48,  124 => 41,  120 => 40,  110 => 33,  106 => 32,  97 => 26,  88 => 20,  80 => 15,  73 => 10,  67 => 7,  64 => 6,  62 => 5,  58 => 3,  51 => 2,  40 => 1,);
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
            <legend> Modification projet : {{ pProjetTwig.get_Ident() }} </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Ident\" class=\"form-label\"> Identifiant *</label>
                <input type=\"text\" name=\"Ident\" id=\"Ident\" maxlength=\"20\" class=\"form-control\" required
                       value=\"{{ pProjetTwig.get_Ident() }}\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Descr\" class=\"form-label\"> Description *</label>
                <input type=\"text\" name=\"Descr\" id=\"Descr\" maxlength=\"20\" class=\"form-control\" required
                       value=\"{{ pProjetTwig.get_Descr() }}\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Dstart\" class=\"form-label\"> Date Début *</label>
                <input type=\"date\" name=\"Dstart\" id=\"Dstart\" class=\"form-control\" required
                       value=\"{{ pProjetTwig.get_Dstart() }}\"
                       max=\"{{ pProjetTwig.get_DClotEst() }}\"
                       onchange=\"document.getElementById('DClotEst').min = this.value\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"DClotEst\" class=\"form-label\"> Date Clôture Estimée *</label>
                <input type=\"date\" name=\"DClotEst\" id=\"DClotEst\" class=\"form-control\" required
                       value=\"{{ pProjetTwig.get_DClotEst() }}\"
                       min=\"{{ pProjetTwig.get_Dstart() }}\"
                       onchange=\"document.getElementById('Dstart').max = this.value\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Budget\" class=\"form-label\"> Budget *</label>
                <input type=\"number\" min=\"0\" step=\"0.01\" name=\"Budget\" id=\"Budget\" class=\"form-control\" required
                       value=\"{{ pProjetTwig.get_Budget() }}\"
                >
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listProjet'\">
    </form>

{% endblock %}", "Projet/Update.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Projet\\Update.twig");
    }
}
