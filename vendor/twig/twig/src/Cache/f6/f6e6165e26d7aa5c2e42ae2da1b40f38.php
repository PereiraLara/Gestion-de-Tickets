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

/* Tech/Update.twig */
class __TwigTemplate_8b6c07210a8bf91c05237cc17859ca9f extends Template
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
            <legend> Modification tech : ";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Nom", [], "method", false, false, false, 15), "html", null, true);
        yield " </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Nom\" class=\"form-label\"> Nom *</label>
                <input type=\"text\" name=\"Nom\" id=\"Nom\" maxlength=\"20\" class=\"form-control\" required
                       value=\"";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Nom", [], "method", false, false, false, 20), "html", null, true);
        yield "\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Pren\" class=\"form-label\"> Prenom *</label>
                <input type=\"text\" name=\"Pren\" id=\"Pren\" maxlength=\"20\" class=\"form-control\" required
                       value=\"";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Pren", [], "method", false, false, false, 26), "html", null, true);
        yield "\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Email\" class=\"form-label\"> Email *</label>
                <input type=\"email\" name=\"Email\" id=\"Email\" class=\"form-control\" required
                       value=\"";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Email", [], "method", false, false, false, 32), "html", null, true);
        yield "\"
                >
            </div>
            <div class=\"mb-3\" ";
        // line 35
        if (( !array_key_exists("pTechTwig", $context) || CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Actif", [], "method", false, false, false, 35))) {
            yield " style=\"display:none\" ";
        }
        yield ">
                <input type=\"checkbox\" name=\"Actif\" id=\"Actif\" class=\"form-check-input\"
                    ";
        // line 37
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Actif", [], "method", false, false, false, 37)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " checked ";
        }
        // line 38
        yield "                >
                <label for=\"Actif\" class=\"form-label\"> Actif ? </label>
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listTech'\">
    </form>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Tech/Update.twig";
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
        return array (  123 => 38,  119 => 37,  112 => 35,  106 => 32,  97 => 26,  88 => 20,  80 => 15,  73 => 10,  67 => 7,  64 => 6,  62 => 5,  58 => 3,  51 => 2,  40 => 1,);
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
            <legend> Modification tech : {{ pTechTwig.get_Nom() }} </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Nom\" class=\"form-label\"> Nom *</label>
                <input type=\"text\" name=\"Nom\" id=\"Nom\" maxlength=\"20\" class=\"form-control\" required
                       value=\"{{ pTechTwig.get_Nom() }}\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Pren\" class=\"form-label\"> Prenom *</label>
                <input type=\"text\" name=\"Pren\" id=\"Pren\" maxlength=\"20\" class=\"form-control\" required
                       value=\"{{ pTechTwig.get_Pren() }}\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Email\" class=\"form-label\"> Email *</label>
                <input type=\"email\" name=\"Email\" id=\"Email\" class=\"form-control\" required
                       value=\"{{ pTechTwig.get_Email() }}\"
                >
            </div>
            <div class=\"mb-3\" {% if pTechTwig is not defined or pTechTwig.get_Actif() %} style=\"display:none\" {% endif %}>
                <input type=\"checkbox\" name=\"Actif\" id=\"Actif\" class=\"form-check-input\"
                    {% if pTechTwig.get_Actif() %} checked {% endif %}
                >
                <label for=\"Actif\" class=\"form-label\"> Actif ? </label>
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listTech'\">
    </form>

{% endblock %}", "Tech/Update.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Tech\\Update.twig");
    }
}
